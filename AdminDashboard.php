<?php
require './dbConfig.php';
@session_start();
  
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    header('Location: ./Login.php');
    exit();
}

if (isset($_GET['delete_user'])) {
    $user_id = (int)$_GET['delete_user'];
    $delete_user_query = "DELETE FROM userform WHERE id = $user_id";
    mysqli_query($db, $delete_user_query);
    header('Location: ./AdminDashboard.php');
    exit();
}
$user_count_query = "SELECT COUNT(*) as user_count FROM userform";
$user_count_result = mysqli_query($db, $user_count_query);
$user_count = mysqli_fetch_assoc($user_count_result)['user_count'];

$report_count_query = "SELECT COUNT(*) as report_count FROM reports";
$report_count_result = mysqli_query($db, $report_count_query);
$report_count = mysqli_fetch_assoc($report_count_result)['report_count'];

$comic_count_query = "SELECT COUNT(*) as comic_count FROM comicdetail";
$comic_count_result = mysqli_query($db, $comic_count_query);
$comic_count = mysqli_fetch_assoc($comic_count_result)['comic_count'];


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
                    form.action = 'AdminDashboard.php';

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
<div id="header"><?php include './Components/Header.php'; ?></div>

    <div class="sidenav">
        <a href="./AdminProfilePage.php">Profile</a>
        <a href="./AdminApproveUsers.php">Users Registration Request</a>
        <a href="./Admin_RecentComics.php">Recent Comics</a>
        <a href="#user-chart">User Chart</a>
        <!-- <a href="#user-list">Users</a> -->
        <a href="./Admin_Userslist.php">Users</a>
        <a href="./Admin_Reports.php">Reports</a>
        <a href="./logout.php">Logout</a>
    </div>
 
    <div class="main">
        <h1>Admin Dashboard</h1>
        <div class="stats">
            <div class="stat-card">
                <h3>Total Users</h3>
                <p><?php echo $user_count; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Reports</h3>
                <p><?php echo $report_count; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Comics</h3>
                <p><?php echo $comic_count; ?></p>
            </div>
        </div>

        <div id="user-chart">
            <h2>User Chart</h2>
            <canvas id="userChart"></canvas>
        </div>
    </div>

    <div class="footer"><?php include './Components/Footer.php'?></div>

    <script>
        var ctx = document.getElementById('userChart').getContext('2d');
        var chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Total Users', 'Total Reports', 'Total Comics'],
                datasets: [{
                    label: 'Site Data',
                    data: [<?php echo $user_count; ?>, <?php echo $report_count; ?>, <?php echo $comic_count; ?>],
                    backgroundColor: ['#6593F5', '#eec0c6', '#74B72E']
                }]
            }
        });
    </script>
</body>
</html>
