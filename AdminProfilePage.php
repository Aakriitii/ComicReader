<?php
@session_start();
require_once('./dbConfig.php');

$admin_id = $_SESSION['user_id'];

if (!isset($admin_id)) {
    header('location: ./Login.php');
    exit;
}

if (isset($_GET['delete_bookmark_id'])) {
    $bookmark_id = (int)$_GET['delete_bookmark_id'];
    $deleteQuery = "DELETE FROM bookmarks WHERE id = $bookmark_id AND user_id = $admin_id";
    mysqli_query($db, $deleteQuery);
    header("Location: ./AdminProfilePage.php");
    exit;
}

$bookmarkQuery = "SELECT b.id AS bookmark_id, c.id AS comic_id, c.title AS comic_title, ch.id AS chapter_id, ch.chapter_title, b.bookmark_date 
                  FROM bookmarks b 
                  JOIN chapters ch ON b.chapter_id = ch.id 
                  JOIN comicdetail c ON b.comic_id = c.id 
                  WHERE b.user_id = $admin_id 
                  ORDER BY b.bookmark_date DESC";
$bookmarkResult = mysqli_query($db, $bookmarkQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile</title>
    <link rel="stylesheet" href="./CSS/UserProfile.css">
</head>
<body>
<div id="header"><?php include './Components/Header.php'; ?></div>
    <div class="container">
        <div class="container-left"> 
            <div class="profile">
                <?php 
                    $select = mysqli_query($db, "SELECT * FROM userform WHERE id = '$admin_id'") or die('query failed');
                    if (mysqli_num_rows($select) > 0) {
                        $fetch = mysqli_fetch_assoc($select);
                    } else {
                        echo "<p>Admin not found.</p>";
                        exit;
                    }
                    $image_path = empty($fetch['image']) ? './UserImages/User1.webp' : './Uploaded_UserImage/'.$fetch['image'];
                    echo '<img src="'.$image_path.'" alt="Admin Image">';
                ?>
                <h3><?php echo $fetch['name']; ?></h3>
                <a href="./AdminDashboard.php" class="btn">Dashboard</a><br/>
                <a href="./Admin_UpdateProfile.php" class="btn">Update Profile</a><br/>
                <a href="./Logout.php" class="btn">Logout</a>
                <!-- <p>new <a href="./Index.php">login</a> or <a href="./Register.php">register</a></p> -->
            </div>
        </div>
        <div class="container-right">
            <div class="user-activities">
                <div class="user-warnings">
                    <h2>Warnings</h2>
                    <?php
                        $warning_query = "SELECT warnings FROM userform WHERE id = '$admin_id'";
                        $warning_result = mysqli_query($db, $warning_query);
                        if ($warning_result) {
                            $warnings = mysqli_fetch_assoc($warning_result)['warnings'];
                            echo "<p>You have received $warnings warning(s).</p>";

                            $warning_details_query = "SELECT warning_message FROM warnings WHERE user_id = '$admin_id'";
                            $warning_details_result = mysqli_query($db, $warning_details_query);

                            if (mysqli_num_rows($warning_details_result) > 0) {
                                while ($warning_row = mysqli_fetch_assoc($warning_details_result)) {
                                    echo '<div class="warning-item">';
                                    echo '<p>' . htmlspecialchars($warning_row['warning_message']) . '</p>';
                                    echo '</div>';
                                }
                            } else {
                                echo '<p>No specific warning messages found.</p>';
                            }
                        } else {
                            echo '<p>Failed to retrieve warnings.</p>';
                        }
                    ?>
                </div>

                <h2>My Comics</h2>
                <div class="comics-list">
                    <?php
                        $query = "SELECT id, title, image FROM comicdetail WHERE user_id = '$admin_id'";
                        $result = mysqli_query($db, $query);

                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo '<div class="comic-item">';
                                echo '<a href="./ComicDetail.php?comic_id='.$row['id'].'"><img src="./AddedComics/'.$row['image'].'" alt="'.$row['title'].'"></a>';
                                echo '<h4>'.$row['title'].'</h4>';
                                echo '</div>';
                            }
                        } else {
                            echo '<p>No comics found.</p>';
                        }
                    ?>
                </div>

                <div class="bookmark-table">
                    <h2>My Bookmarks</h2>
                    <?php if (mysqli_num_rows($bookmarkResult) > 0): ?>
                        <table>
                            <tr>
                                <th>Comic Name</th>
                                <th>Chapter</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                            <?php while ($bookmark = mysqli_fetch_assoc($bookmarkResult)): ?>
                                <tr>
                                    <td><a href="./ComicDetail.php?comic_id=<?php echo $bookmark['comic_id']; ?>"><?php echo htmlspecialchars($bookmark['comic_title']); ?></a></td>
                                    <td><a href="./ViewChapter.php?comic_id=<?php echo $bookmark['comic_id']; ?>&chapter_id=<?php echo $bookmark['chapter_id']; ?>"><?php echo htmlspecialchars($bookmark['chapter_title']); ?></a></td>
                                    <td><?php echo htmlspecialchars($bookmark['bookmark_date']); ?></td>
                                    <td>
                                        <a href="./AdminProfilePage.php?delete_bookmark_id=<?php echo $bookmark['bookmark_id']; ?>" class="delete-btn">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </table>
                    <?php else: ?>
                        <p>No bookmarks found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <div class="footer"><?php include './Components/Footer.php'; ?></div>
</body>
</html>
