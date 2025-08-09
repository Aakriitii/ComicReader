<?php
require '../dbConfig.php';
@session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    header('Location: ../Login.php');
    exit();
}

if (isset($_GET['id'])) {
    $report_id = $_GET['id'];
    $redirect_url = isset($_GET['redirect']) ? $_GET['redirect'] : '../Admin_Reports.php';

    // Delete the report
    $delete_query = "DELETE FROM reports WHERE id = ?";
    $stmt = $db->prepare($delete_query);
    $stmt->bind_param('i', $report_id);
    if ($stmt->execute()) {
        header("Location: $redirect_url");
        exit();
    } else {
        echo "Error deleting record: " . $stmt->error;
    }
} else {
    echo "No report ID provided.";
}
?>
