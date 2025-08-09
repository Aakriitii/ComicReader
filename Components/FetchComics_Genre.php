<?php
ini_set('display_errors', 1); 
ini_set('display_startup_errors', 1); 
error_reporting(E_ALL); 
 
session_start(); 
require_once('dbConfig.php');
$selectedGenre = isset($_POST['genre']) ? $_POST['genre'] : '';

$query = "SELECT * FROM comicdetail";

if (!empty($selectedGenre)) {
    $query .= " WHERE genre = '$selectedGenre'";
}

$query .= " ORDER BY RAND() LIMIT 10";

$result = mysqli_query($db, $query);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<div class="comic-card">';
        echo '<a href="comic_detail.php?id=' . $row['id'] . '">';
        echo '<img src="AddedComics/' . $row['image'] . '" class="comic-image" alt="' . $row['title'] . '">';
        echo '<h3 class="comic-title">' . $row['title'] . '</h3>';
        echo '</a>';
        echo '</div>';
    }
} else {
    echo '<p>No comics found.</p>';
}

mysqli_close($db);
?>
