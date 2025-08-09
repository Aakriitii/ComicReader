<?php
// session_start();
require_once('./dbConfig.php');

$comic_id = $_GET['comic_id'];
$current_chapter_id = $_GET['chapter_id'];

$prevChapterQuery = "SELECT id FROM chapters WHERE comic_id = $comic_id AND id < $current_chapter_id ORDER BY id DESC LIMIT 1";
$prevChapterResult = mysqli_query($db, $prevChapterQuery);
$prevChapter = mysqli_fetch_assoc($prevChapterResult);

$nextChapterQuery = "SELECT id FROM chapters WHERE comic_id = $comic_id AND id > $current_chapter_id ORDER BY id ASC LIMIT 1";
$nextChapterResult = mysqli_query($db, $nextChapterQuery);
$nextChapter = mysqli_fetch_assoc($nextChapterResult);

$chaptersQuery = "SELECT id, chapter_number FROM chapters WHERE comic_id = $comic_id ORDER BY chapter_number ASC";
$chaptersResult = mysqli_query($db, $chaptersQuery);

if (isset($_POST['bookmark'])) {
    $user_id = $_SESSION['user_id'];
    $bookmarkQuery = "INSERT INTO bookmarks (user_id, comic_id, chapter_id) VALUES ($user_id, $comic_id, $current_chapter_id)";
    mysqli_query($db, $bookmarkQuery);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ComicReader</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Icons+Outlined&display=swap" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playwrite+DE+Grund:wght@100..400&display=swap');
        .header {
            font-family: 'Playwrite DE Grund', sans-serif;
            background-color: #f4ecf1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            flex-wrap: wrap;
        }

        .header .logo {
            font-size: 24px;
            font-weight: bold;
            text-decoration: none;
            color: #333;
        }

        .header-right {
            display: flex;
            align-items: center;
            margin-left: auto;
        }

        .navigation-buttons {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navigation-buttons button,
        .navigation-buttons select,
        .navigation-buttons form {
            border: none;
            background: none;
            cursor: pointer;
            font-size: 16px;
            color: #333;
        }

        .navigation-buttons button:hover,
        .navigation-buttons select:hover,
        .navigation-buttons form:hover {
            color: #007bff;
        }

        .bookmark-button i {
            font-size: 18px;
        }

        .bookmark-button:hover i {
            color: #ff4757;
        }

        @media (max-width: 881px) {
            #logo {
                margin-right: 0;
                order: 1;
            }

            .header-right {
                order: 3;
                width: 100%;
                justify-content: space-between;
            }

            .navigation-buttons {
                flex-grow: 1;
                justify-content: space-between;
            }

            .home-icon {
                order: 2;
                margin-left: auto;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="./Index.php" class="logo" id="logo">ComicReader</a>
        <div class="header-right">
            <div class="navigation-buttons">
                <form method="post" style="display: inline;">
                    <button type="submit" name="bookmark" class="bookmark-button">
                        <i class="far fa-bookmark"></i> 
                    </button>
                </form>
                <button onclick="location.href='<?php echo $prevChapter ? 'ViewChapter.php?comic_id=' . $comic_id . '&chapter_id=' . $prevChapter['id'] : 'ComicDetail.php?comic_id=' . $comic_id; ?>'">
                    <i class="fas fa-chevron-left"></i> 
                </button>

                <select onchange="location = this.value;">
                    <?php while ($chapter = mysqli_fetch_assoc($chaptersResult)): ?>
                        <option value="ViewChapter.php?comic_id=<?php echo $comic_id; ?>&chapter_id=<?php echo $chapter['id']; ?>" <?php echo $chapter['id'] == $current_chapter_id ? 'selected' : ''; ?>>
                            Chapter <?php echo $chapter['chapter_number']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>

                <button onclick="location.href='<?php echo $nextChapter ? 'ViewChapter.php?comic_id=' . $comic_id . '&chapter_id=' . $nextChapter['id'] : 'ComicDetail.php?comic_id=' . $comic_id; ?>'">
                    <i class="fas fa-chevron-right"></i> 
                </button>
            </div>
        </div>
    </div>
</body>
</html>
