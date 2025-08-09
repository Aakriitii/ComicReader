<?php
session_start();
require_once('../dbConfig.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $comic_id = $_POST['comic_id'];
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];
    
    $query = "INSERT INTO feedback (user_id, comic_id, rating, comment) VALUES ('$user_id', '$comic_id', '$rating', '$comment')";
    if (mysqli_query($db, $query)) {
        header('Location: Feedback.php?comic_id='.$comic_id);
        exit;
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($db);
    }
} else {
    header('Location: ../Index.php');
    exit;
}
?>
