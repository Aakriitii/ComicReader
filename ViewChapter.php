<?php
@session_start();

require_once('./dbConfig.php');

$user_id = $_SESSION['user_id'];
$comic_id = isset($_GET['comic_id']) ? (int)$_GET['comic_id'] : 0;
$chapter_id = isset($_GET['chapter_id']) ? (int)$_GET['chapter_id'] : 0;

if (!$user_id || !$comic_id || !$chapter_id) {
    echo "Invalid chapter or comic ID.";
    exit;
}

$comicCheckQuery = "SELECT * FROM comicdetail WHERE id = $comic_id";
$chapterCheckQuery = "SELECT * FROM chapters WHERE id = $chapter_id AND comic_id = $comic_id";

$comicCheckResult = mysqli_query($db, $comicCheckQuery);
$chapterCheckResult = mysqli_query($db, $chapterCheckQuery);

if (mysqli_num_rows($comicCheckResult) === 0 || mysqli_num_rows($chapterCheckResult) === 0) {
    echo "Invalid chapter or comic ID.";
    exit;
}

$imageQuery = "SELECT image_paths FROM chapters WHERE id = $chapter_id AND comic_id = $comic_id";
$imageResult = mysqli_query($db, $imageQuery);

$prevChapterQuery = "SELECT id FROM chapters WHERE comic_id = $comic_id AND chapter_number < (SELECT chapter_number FROM chapters WHERE id = $chapter_id) ORDER BY chapter_number DESC LIMIT 1";
$nextChapterQuery = "SELECT id FROM chapters WHERE comic_id = $comic_id AND chapter_number > (SELECT chapter_number FROM chapters WHERE id = $chapter_id) ORDER BY chapter_number ASC LIMIT 1";

$prevChapterResult = mysqli_query($db, $prevChapterQuery);
$nextChapterResult = mysqli_query($db, $nextChapterQuery);

$prevChapter = mysqli_fetch_assoc($prevChapterResult);
$nextChapter = mysqli_fetch_assoc($nextChapterResult);

$chaptersQuery = "SELECT id, chapter_number FROM chapters WHERE comic_id = $comic_id ORDER BY chapter_number ASC";
$chaptersResult = mysqli_query($db, $chaptersQuery);

if (!$chaptersResult) {
    die("Query failed: " . mysqli_error($db));
}

$current_chapter_id = $chapter_id; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chapter Images</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Icons+Outlined&display=swap" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playwrite+DE+Grund:wght@100..400&display=swap');
        .chapter-images {
            text-align: center;
            margin-top: 20px;
        }
        .chapter-images img {
            max-width: 100%;
            margin-bottom: 10px;
        }
        .navigation-buttons {
            margin-top: 20px;
            text-align: center;
            justify-content: right;
            background-color: #f4ecf1;
        }
        .navigation-buttons button {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #333;
            margin: 0 10px;
        }
        .bookmark-button {
            font-size: 18px;
            margin-left: 20px;
            padding: 8px 12px;
            background-color: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }
        .bookmark-button:hover {
            background-color: #0056b3;
        }
        .bookmark-button i {
            transition: color 0.3s ease;
        }
        .bookmark-button:hover i {
            color: #f39c12;
        }
        .footer {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background-color: #eed9c4;
            border-top: 2px solid #ccc;
            text-align: center;
            font-family: 'Playwrite DE Grund', sans-serif;
        }
        .footer p {
            margin: 10px 0;
        }
        .footer a {
            color: #007bff;
            text-decoration: none;
        }
        .footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div id="header"><?php include './Components/ViewPage_Header.php'; ?></div>
    <?php include './Components/TopButton.php'; ?>

    <div class="chapter-images">
        <?php if (mysqli_num_rows($imageResult) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($imageResult)): ?>
                <?php
                $imagePaths = explode(',', $row['image_paths']);
                foreach ($imagePaths as $imagePath) {
                    // echo '<img src="./Uploaded_Chapters' . htmlspecialchars($imagePath) . '" alt="Chapter Image">';
                    echo '<img src="' . htmlspecialchars($imagePath) . '" alt="Chapter Image">';
                }
                ?>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No images found for this chapter.</p>
        <?php endif; ?> 
    </div>

    <div class="navigation-buttons">
        <button onclick="location.href='<?php echo $prevChapter ? 'ViewChapter.php?comic_id=' . $comic_id . '&chapter_id=' . $prevChapter['id'] : 'ComicDetail.php?comic_id=' . $comic_id; ?>'">
            <i class="fas fa-chevron-left"></i>
        </button>

        <!-- <select onchange="location = this.value;"> -->
          <!-- /*  <?php while ($chapter = mysqli_fetch_assoc($chaptersResult)): ?> */
                
                <option value="ViewChapter.php?comic_id=<?php echo $comic_id; ?>&chapter_id=<?php echo $chapter['id']; ?>" <?php echo $chapter['id'] == $current_chapter_id ? 'selected' : ''; ?>>
                    Chapter <?php echo $chapter['chapter_number']; ?>
                </option>
            <?php endwhile; ?> -->
        <!-- </select> -->

        <button onclick="location.href='<?php echo $nextChapter ? 'ViewChapter.php?comic_id=' . $comic_id . '&chapter_id=' . $nextChapter['id'] : 'ComicDetail.php?comic_id=' . $comic_id; ?>'">
            <i class="fas fa-chevron-right"></i>
        </button>

        <form method="post" style="display: inline;">
            <button type="submit" name="bookmark" class="bookmark-button">
                <i class="far fa-bookmark"></i>
            </button>
        </form>
    </div>    
    <?php include './Components/Footer.php';?>
    <!-- <div class="footer">
        <p><strong>Why You Should Read Comics Online at ComicReader.com?</strong></p>
        <p>There are many reasons you should read comics online. One significant advantage is the cost-saving aspect. While physical books are great, they can be expensive. By embracing the digital age and reading comics online, you can save money. Additionally, online platforms offer a vast selection without space limitations.</p>
        <p>&copy; <script>document.write(new Date().getFullYear())</script> ComicReader.com. All rights reserved. Enjoy high-speed access, completely free.</p>
        <p>If you have any questions or advertising inquiries, please <a href="mailto:comicreaders@gmail.com">contact us</a>.</p>
    </div>
 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/js/all.min.js" integrity="sha512-Ifs10kVMTjbYQg3+8vIN6PLyCN6rcFrVX6tp7oDR7bNk7U/5I+dp0I/qf8Yudj4HkVSMkz5+91GkZK4u9vUvkg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</body>
</html>
