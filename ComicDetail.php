<?php 
@session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once('./dbConfig.php');

$user_id = $_SESSION['user_id'];

if (!isset($_SESSION['user_id'])) {
    header('location: ./Login.php');
    exit;
}

// Handling Bookmark Deletion
if(isSet($_GET['delete_bookmark_id'])){
    $bookmark_id = $_GET['delete_bookmark_id'];
    if (isset($_SESSION['user_id'])) {
        $deleteQuery = "DELETE FROM bookmarks WHERE id = $bookmark_id AND user_id = {$_SESSION['user_id']}";

        if (mysqli_query($db, $deleteQuery)) {
            echo '<script>alert("bookmark deleted successfully.");</script>';
            header("Location: ./ComicDetail.php?comic_id=" . $_GET['parent_id']);
            exit;
        } else {
            echo '<script>alert("Error deleting bookmark. Please try again later.");</script>';
        }
    } else {
        echo '<script>alert("User session not found. Please log in again.");</script>';
    }
}

if (isset($_GET['comic_id'])) {
    $comic_id = $_GET['comic_id'];}
    // Handling chapters submission
    if (isset($_POST['post_chapter'])) {
        if (!empty($_POST['chapter'])) {
            $user_id = $_SESSION['user_id'];
            $comic_id = $_GET['comic_id'];
            $comment = mysqli_real_escape_string($db, $_POST['comment']);
            $insertQuery = "INSERT INTO comments (user_id, comic_id, comment, created_at) VALUES ($user_id, $comic_id, '$comment', NOW())";

            if (mysqli_query($db, $insertQuery)) {
                echo '<script>alert("Comment posted successfully.");</script>';
            } else {
                echo '<script>alert("Error posting comment. Please try again later.");</script>';
            }
        } else {
            echo '<script>alert("Please enter a comment.");</script>';
        }
}

    // Handling chapter deletion
    if (isset($_GET['delete_chapter_id'])) {
        $user_id = $_SESSION['user_id'];
        $chapter_id = $_GET['delete_chapter_id'];
        $parent_id = $_GET['parent_id'];

        if (isset($_SESSION['user_id'])) {
            $user_id = intval($_SESSION['user_id']);

            $deleteQuery = "DELETE FROM chapters WHERE id = $chapter_id AND user_id = {$_SESSION['user_id']}";
            if (mysqli_query($db, $deleteQuery)) {
                echo '<script>alert("Chapter deleted successfully.");</script>';
                header("Location: ./ComicDetail.php?comic_id=" . $parent_id);
                exit;
            } else {
                echo '<script>alert("Error deleting chapter. Please try again later.");</script>';
            }
        } else {
            echo '<script>alert("User session not found. Please log in again.");</script>';
        }
    }

// Handling comment submission
if (isset($_POST['post_comment'])) 
{
    if (!empty($_POST['comment'])) {
        $user_id = $_SESSION['user_id'];
        $comic_id = $_GET['comic_id'];
        $comment = mysqli_real_escape_string($db, $_POST['comment']);
        $insertQuery = "INSERT INTO comments (user_id, comic_id, comment, created_at) VALUES ($user_id, $comic_id, '$comment', NOW())";

        if (mysqli_query($db, $insertQuery)) {
            echo '<script>alert("Comment posted successfully.");</script>';
        } else {
            echo '<script>alert("Error posting comment. Please try again later.");</script>';
        }
    } else {
        echo '<script>alert("Please enter a comment.");</script>';
    }
}
// Handling comment deletion
if (isset($_GET['delete_comment_id'])) 
{
    $comment_id = $_GET['delete_comment_id'];
    if (isset($_SESSION['user_id'])) {
        $deleteQuery = "DELETE FROM comments WHERE id = $comment_id AND user_id = {$_SESSION['user_id']}";

        if (mysqli_query($db, $deleteQuery)) {
            echo '<script>alert("Comment deleted successfully.");</script>';
            header("Location: ./ComicDetail.php?comic_id=" . $_GET['parent_id']);
            exit;
        } else {
            echo '<script>alert("Error deleting comment. Please try again later.");</script>';
        }
    } else {
        echo '<script>alert("User session not found. Please log in again.");</script>';
    }
}

// Handling report submission
if (isset($_POST['submit_report'])) 
{
    $user_id = $_SESSION['user_id'];
    $report_type = mysqli_real_escape_string($db, $_POST['report_type']);
    $report_details = mysqli_real_escape_string($db, $_POST['report_details']);
    $reported_item_id = $comic_id; 

    $comment_id = null;

    if ($report_type === 'comic') {
        $reported_item_id = mysqli_real_escape_string($db, $_POST['reported_comic_id']);
    } elseif ($report_type === 'comment') {
        $comment_id = mysqli_real_escape_string($db, $_POST['reported_comment_id']);
    }

$sql = "INSERT INTO reports (user_id, report_type, reported_item_id, comment_id, report_details, created_at, comic_id)
        VALUES ('$user_id', '$report_type', '$reported_item_id', ";

if ($comment_id === null) {
    $sql .= "NULL"; 
} else {
    $sql .= "'$comment_id'"; 
}

$sql .= ", '$report_details', NOW(), '$comic_id')";

if (mysqli_query($db, $sql)) {
    echo "Report submitted successfully.";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($db);
}
}
    $user_id = $_SESSION['user_id'];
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
        <title>Comic Detail</title>
        <link rel="stylesheet" href="./CSS/style.css">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Playwrite+DE+Grund:wght@100..400&display=swap" rel="stylesheet">

        <script>
            function openReportModal(reportType, reportedItemId) {
                if (reportType === 'comic') {
                    document.getElementById('reportType').value = reportType;
                    document.getElementById('reportedComicId').value = reportedItemId;
                    document.getElementById('reportedCommentId').value = null;
                } else {
                    document.getElementById('reportType').value = reportType;
                    document.getElementById('reportedCommentId').value = reportedItemId;
                    document.getElementById('reportedComicId').value = null;
                }
                document.getElementById('reportModal').style.display = 'block';
            }

            function closeReportModal() {
                document.getElementById('reportModal').style.display = 'none';
            }
        </script>
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Playwrite+DE+Grund:wght@100..400&display=swap');
            body {
                font-family: 'Playwrite DE Grund', sans-serif;
                background-color: #fefce4;
                margin: 0;
                padding: 0;
            }

            p, h2, b {
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .container {
                width: 100%;
                margin: 20px auto;
                background-color: #fefce4;
                border-radius: 10px;
                padding: 20px;
                font-family: 'Playwrite DE Grund', sans-serif;
            }
            .delete a:hover {
                color: red;
            }

            .edit a:hover {
                color: green;
            }

            .comic-title {
                font-family: 'Playwrite DE Grund', sans-serif;
                font-size: 24px;
                font-weight: bold;
                margin-bottom: 10px;
            }

            #submit_report {
                background-color: #45a049;
                color: black;
            }

            .comic-details-container {
                font-family: 'Playwrite DE Grund', sans-serif;
                display: flex;
                align-items: flex-start;
                margin-bottom: 20px;
            }

            .left-side {
                font-family: 'Playwrite DE Grund', sans-serif;
                width: 20%;
                margin-right: 20px;
            }

            .comic-image {
                width: 220px;
                margin-left: 30px;
                height: 270px;
                border-radius: 10px;
                box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
            }

            .comic-actions-container {
                display: flex;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .start-reading-button {
                font-family: 'Playwrite DE Grund', sans-serif;
                display: block;
                width: 80%;
                margin-left: 30px;
                padding: 10px;
                background-color: #007bff;
                color: #fff;
                border: none;
                border-radius: 5px;
                text-align: center;
                text-decoration: none;
                margin-top: 10px;
                transition: background-color 0.3s ease;
            }

            .start-reading-button:hover {
                background-color: #0056b3;
            }

            .upload-button {
                width: auto;
                margin-left: 30px;
                padding: 10px;
                background-color: #007bff;
                color: #fff;
                border: none;
                border-radius: 5px;
                text-align: center;
                text-decoration: none;
                margin-top: 10px;
                transition: background-color 0.3s ease;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .upload-button:hover {
                background-color: #0056b3;
            }

            .comic-details {
                width: 70%;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .comic-details p {
                font-size: 16px;
                line-height: 1.6;
                margin-bottom: 10px;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .bookmarks {
                margin-bottom: 20px;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .bookmarks table {
                width: 100%;
                border-collapse: collapse;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .bookmarks th,
            .bookmarks td {
                padding: 8px;
                border-bottom: 1px solid #ddd;
                text-align: left;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .bookmarks .delete {
                color: red;
            }

            .bookmarks th {
                background-color: #f2f2f2;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .delete-btn {
                color: black;
                cursor: pointer;
                width: auto;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .chapter-section {
                margin-top: 20px;
                margin-bottom: 35px;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .chapter-table {
                width: 100%;
                border-collapse: collapse;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .chapter-table th,
            .chapter-table td {
                padding: 8px;
                border-bottom: 1px solid #ddd;
                text-align: left;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .chapter-table th {
                background-color: #f2f2f2;
            }

            .chapter-table td a {
                color: #007bff;
                text-decoration: none;
            }

            .chapter-table .delete {
                color: red;
                text-decoration: none;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .chapter-table .edit {
                color: #007bff;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .chapter-table td a:hover {
                text-decoration: none;
            }

            #first {
                border-right: 1px solid #ddd;
            }

            #second {
                border-right: 1px solid #ddd;
            }

            #third {
                border-right: 1px solid #ddd;
            }

            #fourth {
                border-right: 1px solid #ddd;
            }

            .comment-section {
                margin-top: 30px;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .comment {
                display: flex;
                border-radius: 5px;
                box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
                padding: 10px;
                margin: 20px 0;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .comment .user-image {
                width: 50px;
                height: 50px;
                border-radius: 50%;
                margin-right: 10px;
            }

            .comment .comment-details {
                flex: 1;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .comment .username {
                font-weight: bold;
                margin-bottom: 5px;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .comment .comment-text {
                margin-bottom: 5px;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .comment .comment-date {
                font-size: 12px;
                color: #888;
                margin: 30px 8px 0 0;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .comment .delete {
                color: red;
                cursor: pointer;
                margin: 30px 10px 30px 30px;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .comment div {
                margin-top: 3px;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .comment .delete-comment:hover {
                text-decoration: underline;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .comment-form {
                margin-top: 30px;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .comment-content {
                padding: 30px;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .comment-form textarea {
                width: 100%;
                padding: 10px;
                border: 1px solid #ddd;
                border-radius: 10px;
                resize: vertical;
                background-color: #e8e9eb;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .comment-form button {
                display: block;
                width: auto;
                padding: 10px;
                background-color: #007bff;
                color: #fff;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                margin-top: 10px;
                transition: background-color 0.3s ease;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .comment-form button:hover {
                background-color: #0056b3;
            }

            .modal {
                display: none;
                position: fixed;
                z-index: 1000;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                overflow: auto;
                background-color: rgba(0, 0, 0, 0.4);
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .modal-content {
                background-color: #fefefe;
                margin: 15% auto;
                padding: 20px;
                border: 1px solid #888;
                width: 80%;
                max-width: 600px;
                border-radius: 10px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .close {
                color: #aaa;
                float: right;
                font-size: 28px;
                font-weight: bold;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .close:hover,
            .close:focus {
                color: black;
                text-decoration: none;
                cursor: pointer;
                }

            #report_details {
                width: 100%;
                height: 150px;
                resize: vertical;
                overflow-y: auto;
                border: 1px solid #ccc;
                padding: 5px;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .report-form,
            button {
                padding: 10px 20px;
                border: none;
                border-radius: 5px;
                color: white;
                font-size: 16px;
                cursor: pointer;
                margin-top: 10px;
                font-family: 'Playwrite DE Grund', sans-serif;
            }

            .report-button {
                padding: 10px 20px;
                border: none;
                border-radius: 5px;
                background-color: tomato;
                color: black;
                font-size: 16px;
                cursor: pointer;
                margin: 10px;
            }

            .report-form button:hover {
                background-color: #45a049;
            }

            .report-form select,
            .report-form input[type="hidden"] {
                padding: 10px;
                margin-bottom: 15px;
                border-radius: 5px;
                border: 1px solid #ccc;
            }

            @media screen and (max-width: 768px) {
                .comic-details-container {
                    flex-direction: column;
                    font-family: 'Playwrite DE Grund', sans-serif;
                }

                .comic-details {
                    padding-left: 0;
                    font-family: 'Playwrite DE Grund', sans-serif;
                }

                .chapter-table th,
                .chapter-table td {
                    padding: 6px;
                    font-family: 'Playwrite DE Grund', sans-serif;
                }

                .comment-form .submit-button {
                    width: 100%;
                    font-family: 'Playwrite DE Grund', sans-serif;
                }
            }
        </style>
    </head>

    <body>
        <?php include './Components/Header.php'; ?>
        <div class="container">
        <?php
        if (isset($_GET['comic_id'])) {
            $comic_id = $_GET['comic_id'];

        $query = "SELECT * FROM comicdetail WHERE id = $comic_id";
        $result = $db->query($query);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $title = $row['title'];
            $alternative = $row['alternative'];
            $status = $row['status'];
            $author = $row['author'];
            $genre = $row['genre'];
            $summary = $row['summary'];
            $image = $row['image'];

            $chapter_query = "SELECT id FROM chapters WHERE comic_id = $comic_id ORDER BY upload_date ASC LIMIT 1";
            $chapter_result = mysqli_query($db, $chapter_query);
            $first_chapter = mysqli_fetch_assoc($chapter_result);
            $first_chapter_id = $first_chapter ? $first_chapter['id'] : null;

            echo '<div class="comic-title">' . htmlspecialchars($title) . '</div>';

            echo '<div class="comic-details-container">';
            echo '<div class="left-side">';
            echo '<img class="comic-image" src="./AddedComics/' . htmlspecialchars($image) . '" alt="' . htmlspecialchars($title) . '">';
            echo '<div class="comic-actions-container">';
            if ($first_chapter_id) {
                echo '<a href="./ViewChapter.php?comic_id=' . $comic_id . '&chapter_id=' . $first_chapter_id . '"><button class="start-reading-button">Start Reading</button></a>';
            } else {
                echo '<button class="start-reading-button" disabled>No Chapters Available</button>';
            }

            echo '</div>';
            echo '</div>';

            echo '<div class="comic-details">';
            echo '<p><b>Alternative Title:</b> ' . htmlspecialchars($alternative) . '</p>';
            echo '<p><b>Status:</b> ' . htmlspecialchars($status) . '</p>';
            echo '<p><b>Author:</b> ' . htmlspecialchars($author) . '</p>';
            echo '<p><b>Genre:</b> ' . htmlspecialchars($genre) . '</p>';
            echo '<p><b>Summary:</b> ' . htmlspecialchars($summary) . '</p>';
            $comic_query = "SELECT user_id FROM comicdetail WHERE id = $comic_id";
            $comic_result = mysqli_query($db, $comic_query);
            $comic = mysqli_fetch_assoc($comic_result);
            $comic_author_id = $comic['user_id'];
            
            if (isset($_SESSION['user_id']) && $_SESSION['user_id'] != $comic_author_id) {
            echo '<button class="report-button" onclick="openReportModal(\'comic\', ' . $comic_id . ')">Report Comic</button>';
            }

            echo '</div>';
            echo '</div>';

            $user_id = $_SESSION['user_id'];
            $bookmarkQuery = "SELECT b.id AS bookmark_id, c.id AS comic_id, c.title AS comic_title, ch.id AS chapter_id, ch.chapter_title, b.bookmark_date 
                          FROM bookmarks b 
                          JOIN chapters ch ON b.chapter_id = ch.id 
                          JOIN comicdetail c ON b.comic_id = c.id 
                          WHERE b.user_id = $user_id AND b.comic_id = $comic_id
                          ORDER BY b.bookmark_date DESC";
            $bookmarkResult = mysqli_query($db, $bookmarkQuery);

            echo '<div class="bookmarks">';
            echo '<b>Bookmarks</b>';
            if (mysqli_num_rows($bookmarkResult) > 0) {
                echo '<table>';
                echo '<tr>';
                echo '<th>Comic Name</th>';
                echo '<th>Chapter</th>';
                echo '<th>Date</th>';
                echo '<th>Action</th>';
                echo '</tr>';
                while ($bookmark = mysqli_fetch_assoc($bookmarkResult)) {
                    echo '<tr>';
                    echo '<td><a href="./ComicDetail.php?comic_id=' . $bookmark['comic_id'] . '">' . htmlspecialchars($bookmark['comic_title']) . '</a></td>';
                    echo '<td><a href="ViewChapter.php?comic_id=' . $bookmark['comic_id'] . '&chapter_id=' . $bookmark['chapter_id'] . '">' . htmlspecialchars($bookmark['chapter_title']) . '</a></td>';
                    echo '<td>' . htmlspecialchars($bookmark['bookmark_date']) . '</td>';
                    echo '<td><a href="./ComicDetail.php?delete_bookmark_id=' . $bookmark['bookmark_id'] . '" class="delete">Delete</a></td>';
                    echo '</tr>';
                }
                echo '</table>';
            } else {
                echo '<p>No bookmarks found.</p>';
            }
            echo '</div>';

            echo '<div class="chapter-section">';
            echo '<b>Chapters</b>';
            
            $comic_query = "SELECT user_id FROM comicdetail WHERE id = $comic_id";
            $comic_result = mysqli_query($db, $comic_query);
            $comic = mysqli_fetch_assoc($comic_result);
            $comic_author_id = $comic['user_id'];
            
            if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $comic_author_id) {
                echo '<a href="./UploadChapter.php?comic_id=' . htmlspecialchars($comic_id) . '&user_id=' . $_SESSION['user_id'] . '"><button type="submit" class="upload-button">Upload Chapter</button></a>';
            }
            
            echo '<table class="chapter-table">';
            echo '<tr>';
            echo '<th>Chapter Title</th>';
            echo '<th>Upload Date</th>';
            echo '<th>Action</th>';
            echo '</tr>';
            
            $chapter_query = "SELECT * FROM chapters WHERE comic_id = $comic_id ORDER BY chapter_number DESC";
            $chapter_result = mysqli_query($db, $chapter_query);
            
            while ($chapter = mysqli_fetch_assoc($chapter_result)) {
                echo '<tr>';
                echo '<td><a href="./ViewChapter.php?comic_id=' . $comic_id . '&chapter_id=' . $chapter['id'] . '">' . htmlspecialchars($chapter['chapter_title']) . '</a></td>';
                echo '<td>' . htmlspecialchars($chapter['upload_date']) . '</td>';
            
                if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $comic_author_id) {
                    echo '<td><a href="./EditChapter.php?chapter_id=' . $chapter['id'] . '" class="edit">Edit</a> | <a href="./ComicDetail.php?delete_chapter_id=' . $chapter['id'] . '&parent_id=' . $comic_id . '" class="delete">Delete</a></td>';
                } else {
                    echo '<td>Cannot Perform any action</td>';
                }
                echo '</tr>';
            }
            
            echo '</table>';
            echo '</div>';

            echo '<div class="comments">';
            echo '<b>Comments</b>';
            echo '<form method="post" class="comment-form">';
            echo '<textarea name="comment" rows="4" cols="50" placeholder="Write your comment here..." required></textarea><br>';
            echo '<button type="submit" name="post_comment">Post Comment</button>';
            echo '</form>';

            $commentsQuery = "SELECT u.name, u.image, c.comment, c.created_at, c.user_id, c.id AS comment_id
                                  FROM comments c
                                  JOIN userform u ON c.user_id = u.id
                                  WHERE c.comic_id = $comic_id
                                  ORDER BY c.created_at DESC";
            $commentsResult = mysqli_query($db, $commentsQuery);

            $comic_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            $highlight_comment_id = isset($_GET['comment_id']) ? (int)$_GET['comment_id'] : 0;

            if (mysqli_num_rows($commentsResult) > 0) {
                while ($comment = mysqli_fetch_assoc($commentsResult)) {
                    $highlight_class = ($comment['comment_id'] == $highlight_comment_id) ? 'highlight' : '';
                    echo '<div class="comment" . $highlight_class . >';
                    echo '<div>';
                    echo '<span class="comment-author">' . '<b>' . htmlspecialchars($comment['name']) . '</b>' . '</span>' . '<br/>';
                    echo '<img src="./Uploaded_UserImage/' . htmlspecialchars($comment['image']) . '" alt="User Image" class="user-image">';
                    echo '</div>';

                    echo '<p class="comment-content">' . htmlspecialchars($comment['comment']) . '</p>';
                    if ($_SESSION['user_id'] == $comment['user_id']) {
                        echo '<a href="./ComicDetail.php?delete_comment_id=' . $comment['comment_id'] . '&parent_id=' . $comic_id . '" class="delete">Delete</a>';
                    }
                    
                    if ($_SESSION['user_id'] != $comment['user_id']) {
                    echo '<button class="report-button" onclick="openReportModal(\'comment\', ' . $comment['comment_id'] . ')">Report Comment</button>';}
                    echo '</div>';
                }
            } else {
                echo '<p>No comments yet. Be the first to comment!</p>';
            }
            echo '</div>';
        } else {
            echo '<p>Comic not found.</p>';
        }
    } else {
        echo '<p>Comic ID not specified.</p>';
    }
        ?>


        <div id="reportModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeReportModal()">&times;</span>
                <h2>Enter Report Details</h2>
                <form method="post" class="report-form">
                    <input type="hidden" id="reportType" name="report_type">
                    <input type="hidden" id="reportedComicId" name="reported_comic_id" value="">
                    <input type="hidden" id="reportedCommentId" name="reported_comment_id" value="">
                    <textarea id="report_details" name="report_details" placeholder="Write your report here..." required></textarea><br>
                    <button type="submit" name="submit_report" id="submit_report">Submit</button>
                </form>
            </div>
        </div>

        </div>
        <div class="footer"><?php include './Components/Footer.php'; ?></div>
    </body>

    </html>