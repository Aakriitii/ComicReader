<?php 
ini_set('display_errors', 1); 
ini_set('display_startup_errors', 1); 
error_reporting(E_ALL); 
 
session_start(); 
require_once('dbConfig.php');    $query = $db->query("SELECT * FROM comicdetail");

    if ($query->num_rows > 0) {
        while ($row = $query->fetch_assoc()) {
            $title = $row['title'];
            $genre = $row['genre'];
            $image_prev = base64_encode($row['image']); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comic Component</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:ital,wght@0,300;1,300&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="ComicComponent.css">
    
</head>
<body>
    <div class="card">
        <a href="Comic1.php">
            <img class="images" src="data:image/jpeg;base64,<?php echo $image_prev; ?>" alt="<?php echo $title; ?>">
            <h4 class="heading"><?php echo $title; ?></h4>
            <p><?php echo $genre; ?></p>
        </a>
    </div>
</body>
</html>
<?php 
        } 
    } else {
        echo "No comics found.";
    }
?>
