<?php
require_once 'dbConfig.php';

if(isset($_POST['username'])) {
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $query = "SELECT * FROM `userform` WHERE name='$username'";
    $result = mysqli_query($db, $query) or die('query failed');

    if(mysqli_num_rows($result) > 0) {
        echo '<span style="color: red;">Username is already taken</span>';
    } else {
        echo '<span style="color: green;">Username is available</span>';
    }
}
?>
