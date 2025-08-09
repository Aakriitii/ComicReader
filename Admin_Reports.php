<?php
require './dbConfig.php';
@session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    header('Location: ./Login.php');
    exit();
}

$reports_query = "SELECT r.id, r.user_id, r.comment_id, r.report_type, r.report_details, r.created_at, 
                        u1.name AS reporter_name, 
                        u2.name AS comment_user_name, 
                        c.comment, 
                        cd.id AS comic_id, 
                        cd.title AS comic_name 
                 FROM reports r 
                 JOIN userform u1 ON r.user_id = u1.id 
                 LEFT JOIN comments c ON r.comment_id = c.id 
                 LEFT JOIN userform u2 ON c.user_id = u2.id 
                 LEFT JOIN comicdetail cd ON r.reported_item_id = cd.id 
                 ORDER BY r.created_at DESC";

$reports_result = mysqli_query($db, $reports_query);
if (!$reports_result) {
    die("Query failed: " . mysqli_error($db));
}

$warning_message = isset($_GET['warning_message']) ? $_GET['warning_message'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Reports</title>
    <link rel="stylesheet" href="./CSS/AdminDashboard.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <?php include './Components/Header.php'; ?>

    <div class="sidenav">
        <a href="./AdminProfilePage.php">Profile</a>
        <a href="./AdminApproveUsers.php">Users Registration Request</a>
        <a href="./Admin_RecentComics.php">Recent Comics</a>
        <a href="#user-chart">User Chart</a>
        <a href="./Admin_Userslist.php">Users</a>
        <a href="#reports">Reports</a>
        <a href="./logout.php">Logout</a>
    </div>

    <div id="reports">
        <h2>Reports</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Reporter</th>
                    <th>Comment User</th>
                    <th>Comment</th>
                    <th>Report Type</th>
                    <th>Report Details</th>
                    <th>Comic ID</th>
                    <th>Comic Name</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($report = mysqli_fetch_assoc($reports_result)) {
                    $delete_link = "./Components/DeleteReport.php?id=" . $report['id'] . "&redirect=" . urlencode($_SERVER['REQUEST_URI']);
                    echo "<tr>";
                    echo "<td>{$report['id']}</td>";
                    echo "<td>{$report['reporter_name']}</td>";
                    echo "<td>{$report['comment_user_name']}</td>";
                    echo "<td>{$report['comment']}</td>";
                    echo "<td>{$report['report_type']}</td>";
                    echo "<td>{$report['report_details']}</td>";
                    echo "<td>{$report['comic_id']}</td>";
                    echo "<td>{$report['comic_name']}</td>";
                    echo "<td>{$report['created_at']}</td>";

                    if (!empty($report['comment_id'])) {
                        $view_link = "./ComicDetail.php?comic_id=" . $report['comic_id']. "&comment_id=" . ($report['comment_id']);
                        echo "<td><a href='{$view_link}'>View Comment</a> | <a href='{$delete_link}'>Delete Report</a></td>";
                    } elseif (!empty($report['comic_id'])) {
                        $view_link = "./ComicDetail.php?comic_id=" . $report['comic_id'];
                        echo "<td><a href='{$view_link}'>View Comic</a> | <a href='{$delete_link}'>Delete Report</a></td>";
                    } else {
                        echo "<td><a href='{$delete_link}'>Delete</a></td>";
                    }

                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <div class="footer"><?php include './Components/Footer.php'; ?></div>

</body>
</html>
