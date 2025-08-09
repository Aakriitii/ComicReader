<?php
@session_start();
require_once('./dbConfig.php');

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    header("Location: ./Login.php");
    exit();
}

if (isset($_POST['approve'])) {
    $userId = intval($_POST['user_id']);
    $query = "UPDATE userform SET approved=1 WHERE id=$userId";
    mysqli_query($db, $query);
}

if (isset($_POST['reject'])) {
    $userId = intval($_POST['user_id']);
    $query = "DELETE FROM userform WHERE id=$userId";
    mysqli_query($db, $query);
}

$query = "SELECT * FROM userform WHERE approved=0";
$result = mysqli_query($db, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Approve Users</title>
    <link rel="stylesheet" href="./CSS/AdminDashboard.css">
    <!-- <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
        }
        button {
            margin: 5px;
        }
    </style> -->
</head>
<body> 
    <div id="header"><?php include './Components/Header.php'; ?></div>
    <div class="sidenav">
        <a href="./AdminProfilePage.php">Profile</a>
        <a href="#">Users Registration Request</a>
        <a href="./Admin_RecentComics.php">Recent Comics</a>
        <a href="./AdminDashboard.php">User Chart</a>
        <!-- <a href="#user-list">Users</a> -->
        <a href="./Admin_Userslist.php">Users</a>
        <a href="./Admin_Reports.php">Reports</a>
        <a href="./logout.php">Logout</a>
    </div>

    <div class="main">
    <h2>Pending User Approvals</h2>
    <table>
        <thead>
            <tr>
                <th>Username</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td>
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="user_id" value="<?php echo $row['id']; ?>">
                            <button type="submit" name="approve" style="background-color: green; color:white; margin:10px; padding:10px;border-radius: 7px;">Approve</button>
                            <button type="submit" name="reject" style="background-color: red; color:white; margin:10px; padding:10px;border-radius: 7px;">Reject</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    </div>

    <div class="footer"><?php include './Components/Footer.php'?></div>

</body>
</html>
