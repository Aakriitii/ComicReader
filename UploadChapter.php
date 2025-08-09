<?php
@session_start();
require_once('./dbConfig.php');

if (!isset($_SESSION['user_id'])) {
    header('location: ./Login.php');
    exit;
}

if (isset($_GET['comic_id'])) {
    $comic_id = $_GET['comic_id'];
} elseif (isset($_POST['comic_id'])) {
    $comic_id = $_POST['comic_id'];
} else {
    echo "Comic ID not provided.";
    exit;
}

$user_id = $_SESSION['user_id']; 

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_chapter'])) {
    $chapter_title = mysqli_real_escape_string($db, $_POST['chapter_title']);
    $chapter_number = mysqli_real_escape_string($db, $_POST['chapter_number']);
    
    $targetDir = "./Uploaded_Chapters/";
    $uploadedImages = [];
    $uploadErrors = [];

    foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
        $targetFile = $targetDir . uniqid() . '_' . basename($_FILES['images']['name'][$key]);
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $uploadOk = 1;
        
        $check = getimagesize($_FILES['images']['tmp_name'][$key]);
        if ($check === false) {
            $uploadOk = 0;
            $uploadErrors[] = "File " . basename($_FILES['images']['name'][$key]) . " is not an image.";
        }
        
        if (file_exists($targetFile)) {
            $uploadOk = 0;
            $uploadErrors[] = "File " . basename($_FILES['images']['name'][$key]) . " already exists.";
        }
        
        if ($_FILES['images']['size'][$key] > 1000000) {
            $uploadOk = 0;
            $uploadErrors[] = "File " . basename($_FILES['images']['name'][$key]) . " is too large.";
        }
        
        $allowedFormats = array("jpg", "jpeg", "png", "gif");
        if (!in_array($imageFileType, $allowedFormats)) {
            $uploadOk = 0;
            $uploadErrors[] = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        }
        
        if ($uploadOk == 1) {
            if (move_uploaded_file($_FILES['images']['tmp_name'][$key], $targetFile)) {
                $uploadedImages[] = $targetFile;
            } else {
                $uploadErrors[] = "Error uploading file " . basename($_FILES['images']['name'][$key]) . ".";
            }
        }
    }
    
    if (!empty($uploadErrors)) {
        foreach ($uploadErrors as $error) {
            echo $error . "<br>";
        }
    } else {
        if (!empty($uploadedImages)) {
            $imagePaths = implode(',', $uploadedImages);

            $insertQuery = "INSERT INTO chapters (comic_id, user_id, image_paths, chapter_title, chapter_number, upload_date) 
                            VALUES ('$comic_id', '$user_id', '$imagePaths', '$chapter_title', '$chapter_number', NOW())";
            
            if (mysqli_query($db, $insertQuery)) {
                header("Location: ./ComicDetail.php?comic_id=$comic_id");
                exit;
            } else {
                echo "Error: " . mysqli_error($db);
            }
        } else {
            echo "No images uploaded.";
        }
    }
}

mysqli_close($db);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Chapter</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playwrite+DE+Grund:wght@100..400&display=swap');

        body {
            font-family: 'Playwrite DE Grund', sans-serif;
            background-color: #f4debb;
            margin: 0;
            padding: 20px;
        }
        
        .container {
            /* margin-top:120px; */
            max-width: 800px;
            margin: 50px auto;
            background-color: #fefce4;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        
        h2 {
            font-family: 'Playwrite DE Grund', sans-serif;
            text-align: center;
            margin-bottom: 20px;
        }
        
        label {
            font-family: 'Playwrite DE Grund', sans-serif;
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
        }
        
        input[type="text"] {
            width: calc(100% - 20px);
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #e8e9eb;
            font-family: 'Playwrite DE Grund', sans-serif;
        }
        
        input[type="file"] {
            margin-bottom: 20px;
            font-family: 'Playwrite DE Grund', sans-serif;
        }
        
        button[type="submit"] {
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        
        button[type="submit"]:hover {
            background-color: #0056b3;
        }
        
        .error {
            color: red;
            margin-bottom: 10px;
            font-family: 'Playwrite DE Grund', sans-serif;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Upload Chapter</h2>
        <form action="./UploadChapter.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="comic_id" value="<?php echo htmlspecialchars($comic_id); ?>">
            <label for="chapter_title">Chapter Title:</label>
            <input type="text" id="chapter_title" name="chapter_title" required><br><br>
            <label for="chapter_number">Chapter Number:</label>
            <input type="text" id="chapter_number" name="chapter_number" required><br><br>
            <label>Chapter Images:</label></p>
            <input type="file" name="images[]" multiple required>
            <p style="font-size: x-small;color:red;">(After the selection of images in an order, select a blank image at the end)</p><br/>
            <button type="submit" name="upload_chapter">Upload Chapter</button>
        </form>
    </div>
</body>
</html>
