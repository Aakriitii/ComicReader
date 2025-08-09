<?php
require '../dbConfig.php'; 

if(isset($_GET['chapter_id'])) {
    $chapter_id = intval($_GET['chapter_id']);

    $sql = "DELETE FROM chapters WHERE id = $chapter_id";
    $result = $db->query($sql);

    if($result) {
        header("Location: ../ComicDetail.php?comic_id={$comic_id}&deleted=true");
        exit();
    } else {
        echo "Error deleting chapter: " . $db->error;
    }
} else {
    echo "Chapter ID not provided.";
}
?>
