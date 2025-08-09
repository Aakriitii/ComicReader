<?php
require('./dbConfig.php'); 

if (isset($_GET['chapter_id'])) {
    $chapter_id = $_GET['chapter_id'];
    
    $query = "SELECT * FROM chapters WHERE id = $chapter_id";
    $result = mysqli_query($db, $query);
    $chapter = mysqli_fetch_assoc($result);

    if (!$chapter) {
        echo "Chapter not found.";
        exit;
    }
} else {
    echo "Invalid chapter ID.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $chapter_number = mysqli_real_escape_string($db, $_POST['chapter_number']);
    $chapter_title = mysqli_real_escape_string($db, $_POST['chapter_title']);
    
    $uploaded_files = [];
    $upload_dir = './Uploaded_Chapters/'; // Making sure that this directory exists and is writable

    if (!empty($_FILES['chapter_images']['tmp_name'][0])) {
        foreach ($_FILES['chapter_images']['tmp_name'] as $key => $tmp_name) {
            $file_name = basename($_FILES['chapter_images']['name'][$key]);
            $target_file = $upload_dir . $file_name;
            
            if (move_uploaded_file($tmp_name, $target_file)) {
                $uploaded_files[] = $target_file;
            }
        }
        $image_paths = implode(',', $uploaded_files);
    } else {
        $image_paths = $chapter['image_paths'];
    }
    
    // Updating chapter details in the database
    $update_query = "UPDATE chapters SET chapter_number = '$chapter_number', chapter_title = '$chapter_title', image_paths = '$image_paths' WHERE id = $chapter_id";
    
    if (mysqli_query($db, $update_query)) {
        echo "Chapter updated successfully.";
        header("Location: ./ViewChapter.php?comic_id=" . $chapter['comic_id'] . "&chapter_id=" . $chapter_id);
        exit;
    } else {
        echo "Error updating chapter.";
    }
} 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Chapter</title>
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Playwrite+DE+Grund:wght@100..400&display=swap');

    body {
        font-family: 'Playwrite DE Grund', sans-serif;
        background-color: #cfb095;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .container {
        font-family: 'Playwrite DE Grund', sans-serif;
        background-color: #eed9c4;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        width: 400px;
    }

    h2 {
        text-align: center;
        color: #333333;
    }

    form {
        display: flex;
        flex-direction: column;
    }

    label {
        margin-bottom: 8px;
        color: #555555;
    }

    input[type="text"],
    textarea {
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #cccccc;
        border-radius: 4px;
        background-color: #e8e9eb;
    }

    textarea {
        resize: vertical;
    }

    input[type="submit"] {
        padding: 10px;
        color: #ffffff;
        background-color: #5cb85c;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 16px;
    }

    input[type="submit"]:hover {
        background-color: #4cae4c;
    }
    </style>
</head>
<body>
<div class="container">
    <h2>Edit Chapter</h2>
    <form method="POST" enctype="multipart/form-data">
        <label for="chapter_number">Chapter Number:</label>
        <input type="text" id="chapter_number" name="chapter_number" value="<?php echo htmlspecialchars($chapter['chapter_number']); ?>" required>
        <br>
        <label for="chapter_title">Chapter Title:</label>
        <input type="text" id="chapter_title" name="chapter_title" value="<?php echo htmlspecialchars($chapter['chapter_title']); ?>" required>
        <br>
        <label for="chapter_images">Select Chapter Images:</label>
        <input type="file" id="chapter_images" name="chapter_images[]" multiple>
        <br>
        <input type="submit" value="Update Chapter">
    </form> 
</div>
</body>
</html>
