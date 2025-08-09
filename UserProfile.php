<?php
require_once('./dbConfig.php'); 

@session_start();
$user_id = $_SESSION['user_id'];

if (!isset($user_id)) { 
    header('Location: ./Login.php');
    exit;
} 

if (isset($_GET['delete_bookmark_id'])) {
    $bookmark_id = (int)$_GET['delete_bookmark_id'];
    $deleteQuery = "DELETE FROM bookmarks WHERE id = $bookmark_id AND user_id = $user_id";
    mysqli_query($db, $deleteQuery);
    header("Location: UserProfile.php");
    exit;
}

$bookmarkQuery = "SELECT b.id AS bookmark_id, c.id AS comic_id, c.title AS comic_title, ch.id AS chapter_id, ch.chapter_title, b.bookmark_date 
                  FROM bookmarks b 
                  JOIN chapters ch ON b.chapter_id = ch.id 
                  JOIN comicdetail c ON b.comic_id = c.id 
                  WHERE b.user_id = $user_id 
                  ORDER BY b.bookmark_date DESC";
$bookmarkResult = mysqli_query($db, $bookmarkQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" href="./CSS/UserProfile.css">
    <style>
        body {
            background-color: #cfb095;
        }
    </style>
</head>
<body>
<?php include './Components/Header.php'; ?>
    <div class="container">
        <div class="container-left">
            <div class="profile">
                <?php 
                $select = mysqli_query($db, "SELECT * FROM userform WHERE id = '$user_id'") or die('Query failed');
                if (mysqli_num_rows($select) > 0) {
                    $fetch = mysqli_fetch_assoc($select);
                    $image_path = empty($fetch['image']) ? './UserImages/User1.webp' : './Uploaded_UserImage/'.$fetch['image'];
                    echo '<img src="'.$image_path.'" alt="User Image">';
                } else {
                    echo "<p>User not found.</p>";
                    exit;
                }
                ?>
                <h3><?php echo htmlspecialchars($fetch['name']); ?></h3>
                <a href="UpdateProfile.php" class="btn">Update Profile</a><br/>
                <a href="Logout.php">Logout</a>
                <!-- <p>Already a member? <a href="Index.php">Login now!</a></p> -->
            </div>
        </div>
        <div class="container-right">
            <div class="user-activities">
                <div class="user-warnings">
                    <h2>Warnings</h2>
                    <?php
                    $warning_query = "SELECT warnings FROM userform WHERE id = '$user_id'";
                    $warning_result = mysqli_query($db, $warning_query);
                    if ($warning_result) {
                        $warnings = mysqli_fetch_assoc($warning_result)['warnings'];
                        echo "<p>You have received $warnings warning(s).</p>";

                        $warning_details_query = "SELECT warning_message FROM warnings WHERE user_id = '$user_id'";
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
                    $query = "SELECT id, title, image FROM comicdetail WHERE user_id = '$user_id'";
                    $result = mysqli_query($db, $query);

                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<div class="comic-item">';
                            echo '<a href="ComicDetail.php?comic_id='.$row['id'].'"><img src="./AddedComics/'.$row['image'].'" alt="'.htmlspecialchars($row['title']).'"></a>';
                            echo '<a href="ComicDetail.php?comic_id='.$row['id'].'"><h4>'.htmlspecialchars($row['title']).'</h4></a>';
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
                                    <td><a href="ComicDetail.php?comic_id=<?php echo $bookmark['comic_id']; ?>"><?php echo htmlspecialchars($bookmark['comic_title']); ?></a></td>
                                    <td><a href="ViewChapter.php?comic_id=<?php echo $bookmark['comic_id']; ?>&chapter_id=<?php echo $bookmark['chapter_id']; ?>"><?php echo htmlspecialchars($bookmark['chapter_title']); ?></a></td>
                                    <td><?php echo htmlspecialchars($bookmark['bookmark_date']); ?></td>
                                    <td>
                                        <a href="UserProfile.php?delete_bookmark_id=<?php echo $bookmark['bookmark_id']; ?>" class="delete-btn"><button>Delete</button></a>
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
