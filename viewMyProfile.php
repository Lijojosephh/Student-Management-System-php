<?php
session_start();
include("db_connect.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['student_id'];
$sql = "SELECT * FROM users WHERE id = '$user_id'";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>

<head>
    <title>View My Profile</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="auth-body">

    <div class="profile-box">

        <div class="profile-header">
            <h2>My Profile</h2>
            <a href="student_home.php" class="btn btn-home">Home</a>
        </div>

        <div class="profile-form">

            <div class="row">
                <label>Username</label>
                <input type="text" value="<?php echo $data['Username']; ?>" readonly>
            </div>

            <div class="row">
                <label>Full Name</label>
                <input type="text" value="<?php echo $data['Full_Name']; ?>" readonly>
            </div>

            <div class="row">
                <label>Gender</label>
                <input type="text" value="<?php echo ucfirst($data['gender']); ?>" readonly>
            </div>

            <div class="row">
                <label>Email</label>
                <input type="text" value="<?php echo $data['Email']; ?>" readonly>
            </div>

            <div class="row">
                <label>Languages</label>
                <input type="text" value="<?php echo $data['Languages']; ?>" readonly>
            </div>

            <div class="row">
                <label>District</label>
                <input type="text" value="<?php echo $data['district']; ?>" readonly>
            </div>

        </div>

    </div>

</body>

</html>