<?php
require './dbConfig.php';
@session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    header('Location: ./Login.php');
    exit();
}

if (isset($_GET['delete_user'])) {
    $user_id = (int)$_GET['delete_user'];

    $delete_chapters_query = "DELETE FROM chapters WHERE comic_id IN (SELECT id FROM comicdetail WHERE user_id = $user_id)";
    mysqli_query($db, $delete_chapters_query);

    $delete_user_query = "DELETE FROM userform WHERE id = $user_id";
    mysqli_query($db, $delete_user_query);

    header('Location: ./Admin_Userslist.php');
    exit();
}

if (isset($_POST['user_id']) && isset($_POST['warning_message'])) {
    $user_id = (int)$_POST['user_id'];
    $warning_message = $_POST['warning_message'];

    $get_warnings_query = "SELECT warnings FROM userform WHERE id = $user_id";
    $result = mysqli_query($db, $get_warnings_query);
    $current_warnings = mysqli_fetch_assoc($result)['warnings'];

    $new_warnings = $current_warnings + 1;
    $update_warning_query = "UPDATE userform SET warnings = $new_warnings WHERE id = $user_id";
    mysqli_query($db, $update_warning_query);

    $insert_warning_query = "INSERT INTO warnings (user_id, warning_message) VALUES ('$user_id', '$warning_message')";
    mysqli_query($db, $insert_warning_query);

    if ($new_warnings >= 4) {
        $delete_user_query = "DELETE FROM userform WHERE id = $user_id";
        mysqli_query($db, $delete_user_query);
        $warning_message = "User has been removed due to reaching 3 warnings.";
    } else {
        $warning_message = "User has been given a warning ({$new_warnings}/3).";
    }

    header('Location: ./Admin_Userslist.php?warning_message=' . urlencode($warning_message));
    exit();
}

$warning_message = isset($_GET['warning_message']) ? $_GET['warning_message'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="./CSS/AdminDashboard.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function giveWarning(userId, userName) {
            var warningMessage = prompt("Please enter the warning message for " + userName + ":");
            if (warningMessage != null && warningMessage.trim() !== '') {
                if (confirm("Are you sure you want to give a warning to " + userName + " with the following message?\n\n" + warningMessage)) {
                    var form = document.createElement('form');
                    form.method = 'post';
                    form.action = 'Admin_Userslist.php';

                    var userIdField = document.createElement('input');
                    userIdField.type = 'hidden';
                    userIdField.name = 'user_id';
                    userIdField.value = userId;
                    form.appendChild(userIdField);

                    var warningMessageField = document.createElement('input');
                    warningMessageField.type = 'hidden';
                    warningMessageField.name = 'warning_message';
                    warningMessageField.value = warningMessage;
                    form.appendChild(warningMessageField);

                    document.body.appendChild(form);
                    form.submit();
                }
            } else {
                alert("Please enter a valid warning message.");
            }
        }
    </script>
</head>
<body>
<?php include './Components/Header.php'; ?>

    <div class="sidenav">
        <a href="./AdminProfilePage.php">Profile</a>
        <a href="./AdminApproveUsers.php">Users Registration Request</a>
        <a href="./Admin_RecentComics.php">Recent Comics</a>
        <a href="./AdminDashboard.php">User Chart</a>
        <a href="./Admin_Userslist.php">Users</a>
        <a href="./Admin_Reports.php">Reports</a>
        <a href="./logout.php">Logout</a>
    </div>

    <div id="user-list">
        <h2>Total Users List</h2>
        <?php if (!empty($warning_message)): ?>
            <div class='warning-message'><?php echo $warning_message; ?></div>
        <?php endif; ?>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Warnings</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $users_query = "SELECT id, name, email, warnings FROM userform WHERE approved = 1";
                $users_result = mysqli_query($db, $users_query);
                while ($user = mysqli_fetch_assoc($users_result)) {
                    echo "<tr>";
                    echo "<td>{$user['name']}</td>";
                    echo "<td>{$user['email']}</td>";
                    echo "<td>{$user['warnings']}</td>";
                    echo "<td>";
                    echo "<a href='./Admin_Userslist.php?delete_user={$user['id']}' onclick='return confirm(\"Are you sure you want to delete this user?\")' class='delete'>Delete</a>";
                    echo " | ";
                    echo "<a href='#' onclick='giveWarning({$user['id']}, \"{$user['name']}\")'>Give Warning</a>";
                    echo "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <div class="footer"><?php include './Components/Footer.php'?></div>
</body>
</html>
