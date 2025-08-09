<?php
$dbHost = "localhost";
$dbUsername = "root";
$dbPassword = "root";
$dbName = "comicreader";

$db = new mysqli($dbHost, $dbUsername, $dbPassword, $dbName);

if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}
@session_start();

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    // Redirect users to login page if not logged in
    if (!isset($_SESSION['user_id']) && !strpos($_SERVER['PHP_SELF'], './Index.php')) {
        header('Location: ./Login.php');
        exit;
    }

    // if (!isset($user_id)) {
    //     header('Location: Login.php');
    //     exit;
    // }
}
