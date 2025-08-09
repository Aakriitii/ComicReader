<?php
require_once './dbConfig.php'; 

$query = "SELECT * FROM comicdetail WHERE status = 'Completed'";

$result = mysqli_query($db, $query);

if ($result) {
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<div class="comic-card">';
            echo '<a href="./ComicDetail.php?comic_id=' . $row['id'] . '">';
            echo '<img src="./AddedComics/' . $row['image'] . '" class="comic-image" alt="' . $row['title'] . '">';
            echo '<h3 class="comic-title">' . $row['title'] . '</h3>';
            echo '</a>';
            echo '</div>';
        }
    } else {
        echo '<p>No completed comics found.</p>';
    }
} else {
    echo '<p>Error executing query: ' . mysqli_error($db) . '</p>';
}

mysqli_close($db);
?>
