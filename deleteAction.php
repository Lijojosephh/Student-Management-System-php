<?php
session_start();
include("db_connect.php");

/* Check login */
if (!isset($_SESSION['admin_id']) && !isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

/* Check ID */
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Delete query
    $sql = "DELETE FROM users WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        // Redirect back to view all page
        header("Location: delete.php");
        exit();
    } else {
        echo "Error deleting record";
    }
} else {
    echo "Invalid request";
}
?>
