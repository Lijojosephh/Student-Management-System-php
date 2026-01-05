<?php
session_start();
include("db_connect.php");

/* Validate access */
if (!isset($_POST['username']) || !isset($_POST['password'])) {
    header("Location: login.php");
    exit();
}

/* Sanitize input */
$user = mysqli_real_escape_string($conn, $_POST['username']);
$pass = mysqli_real_escape_string($conn, $_POST['password']);

/* ADMIN LOGIN */
if ($user === "admin" && $pass === "1234") {
    $_SESSION['admin_id'] = "admin";
    header("Location: admin.php");
    exit();
}

/* STUDENT LOGIN */
$sql = "SELECT id FROM users WHERE username='$user' AND password='$pass'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) === 1) {
    $row = mysqli_fetch_assoc($result);
    $_SESSION['student_id'] = $row['id'];
    header("Location: student_home.php");
    exit();
} else {
    header("Location: login.php?error=1");
    exit();
}
?>