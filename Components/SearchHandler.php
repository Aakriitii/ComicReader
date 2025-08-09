<?php
require './dbConfig.php';

if (isset($_GET['q'])) {
    $searchQuery = $db->real_escape_string($_GET['q']);

    $sql = "SELECT * FROM comicdetail WHERE title LIKE '%$searchQuery%' OR alternative LIKE '%$searchQuery%' OR author LIKE '%$searchQuery%'";
    $result = $db->query($sql);
 
    if ($result->num_rows > 0) {
        $comics = array();
        while ($row = $result->fetch_assoc()) {
            $comics[] = $row;
        }
        echo json_encode($comics);
    } else {
        echo json_encode(array());
    } 
} else {
    echo json_encode(array());
}
?>
