<?php
require './dbConfig.php';
@session_start();
 
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    header('Location: ./Login.php');
    exit();
}

$recent_comics_query = "SELECT id, title, image FROM comicdetail ORDER BY created_at DESC LIMIT 5";
$recent_comics_result = mysqli_query($db, $recent_comics_query);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="./CSS/AdminDashboard.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div id="header"><?php include './Components/Header.php'; ?></div>

    <div class="sidenav">
        <a href="./AdminProfilePage.php">Profile</a>
        <a href="./AdminApproveUsers.php">Users Registration Request</a>
        <a href="./Admin_RecentComics.php">Recent Comics</a>
        <a href="./AdminDashboard.php">User Chart</a>
        <!-- <a href="#user-list">Users</a> -->
        <a href="./Admin_Userslist.php">Users</a>
        <a href="./Admin_Reports.php">Reports</a>
        <a href="./logout.php">Logout</a>
    </div>

    <div class="main">
        <div id="recent-comics">
            <h2>Recent Comics</h2>
            <div class="card-container">
                <?php while ($row = mysqli_fetch_assoc($recent_comics_result)): ?>
                    <div class="card">
                        <a href="./ComicDetail.php?comic_id=<?php echo $row['id']; ?>">
                            <img src="./Comics_CoverPages/<?php echo $row['image']; ?>" alt="<?php echo $row['title']; ?>" class="card-img">
                            <div class="card-body">
                                <h3 class="card-title"><?php echo $row['title']; ?></h3>
                            </div>
                        </a>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>

    </div>

    <div class="footer"><?php include './Components/Footer.php'?></div>
</body>
</html>
