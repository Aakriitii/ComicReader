<?php
@session_start();
require_once('./dbConfig.php');

if (isset($_POST['submit'])) {
    $user_id = $_SESSION['user_id'] ?? null; 
    $title = isset($_POST['title']) ? $db->real_escape_string($_POST['title']) : '';
    $alternative = isset($_POST['alternative']) ? $db->real_escape_string($_POST['alternative']) : '';
    $status = isset($_POST['status']) ? $db->real_escape_string($_POST['status']) : '';
    $author = isset($_POST['author']) ? $db->real_escape_string($_POST['author']) : '';
    $genre = isset($_POST['genre']) ? $db->real_escape_string($_POST['genre']) : '';
    // $chapter = isset($_POST['chapter']) ? $db->real_escape_string($_POST['chapter']) : '';
    // $rate = isset($_POST['rate']) ? $db->real_escape_string($_POST['rate']) : '';
    $summary = isset($_POST['summary']) ? $db->real_escape_string($_POST['summary']) : '';
    $image = isset($_FILES['image']['name']) ? $_FILES['image']['name'] : '';
    
    $target_dir = "./AddedComics/";
    $target_file = $target_dir . basename($image);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $check = isset($_FILES["image"]["tmp_name"]) ? getimagesize($_FILES["image"]["tmp_name"]) : false;

    if ($check !== false) {
        $uploadOk = 1;
    } else {
        echo "File is not an image.";
        $uploadOk = 0;
    }

    if ($_FILES["image"]["size"] > 5000000) {
        echo "Sorry, your file is too large.";
        $uploadOk = 0;
    }

    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" && $imageFileType != "webp") {
        echo "Sorry, only JPG, JPEG, PNG, WEBP, & GIF files are allowed.";
        $uploadOk = 0;
    }

    if ($uploadOk == 0) {
        echo "Sorry, your file was not uploaded.";
    } else {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $query = $db->prepare("INSERT INTO comicdetail (title, alternative, status, author, genre, summary, image, user_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $query->bind_param("sssssssi", $title, $alternative, $status, $author, $genre, $summary, $image, $user_id);

            if ($query->execute()) {
                $success = true;
                echo "The comic has been uploaded.";
                header("Location: ./Index.php");
            } else {
                echo "Error uploading the comic: " . $query->error;
            }

            $query->close();
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }

    $db->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Comic Story Form</title>
    <link rel="stylesheet" href="./CSS/FormNewStory.css">
</head>
<body>
    <div class="header"><?php include './Components/Header.php'; ?></div>
  
    <div class="container">
        <h2>New Comic Story</h2>
        <form id="comicForm" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title">Title:</label>
                <input type="text" id="title" name="title" required>
            </div>
            <div class="form-group">
                <label for="image">Cover Image:</label>
                <input type="file" id="coverimage" name="image" required>
            </div>
            <div class="form-group">
                <label for="alternative">Alternative Title:</label>
                <input type="text" id="alternative" name="alternative" required>
            </div>
            <div class="form-group">
                <label for="status">Status:</label>
                <select id="status" name="status" required>
                    <option value="">Select status</option>
                    <option value="Ongoing">Ongoing</option>
                    <option value="Completed">Completed</option>
                </select>
            </div>
            <div class="form-group">
                <label for="author">Author:</label>
                <input type="text" id="author" name="author" required>
            </div>
            <div class="form-group">
                <label for="genre">Genre:</label>
                <input type="text" id="genre" name="genre" required>
            </div>
            <!-- <div class="form-group">
                <label for="chapter">Chapter:</label>
                <input type="text" id="chapter" name="chapter" required>
            </div> -->
            <!-- <div class="form-group">
                <label for="rate">Rate:</label>
                <input type="text" id="rate" name="rate" required>
            </div> -->
            <div class="form-group">
                <label for="summary">Summary:</label>
                <input type="text" id="summary" name="summary" required>
            </div>
            <button type="submit" name="submit" id="submit">Submit</button>
            <a href="Home.php"><button type="button" id="cancel">Cancel</button></a>
        </form>

        <div class="footer"><?php include './Components/Footer.php'; ?></div>

        <div id="popup" style="display: none; background-color: #f4f4f4; padding: 20px; border: 1px solid #ccc; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 999;">
            <h3>Comic Requested Successfully!</h3>
            <button onclick="closePopup()">Close</button>
        </div>
    </div>

    <script>
        function displayPopup() {
            document.getElementById("popup").style.display = "block";
        }

        function closePopup() {
            document.getElementById("popup").style.display = "none";
        }

        <?php if (isset($success) && $success): ?>
            window.onload = function() {
                displayPopup();
            };
        <?php endif; ?>
    </script>
</body>
</html>
