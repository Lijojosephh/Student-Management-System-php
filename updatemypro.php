<?php
session_start();
include("db_connect.php");

/* Login check */
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['student_id'];

/* Fetch user data */
$sql = "SELECT * FROM register WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
        }
        .container {
            width: 420px;
            margin: auto;
            background: #fff;
            padding: 20px;
            margin-top: 60px;
            border-radius: 6px;
        }
        label {
            display: block;
            margin-top: 10px;
        }
        input[type=text], input[type=email] {
            width: 100%;
            padding: 7px;
        }
        button {
            margin-top: 15px;
            padding: 8px 15px;
        }
        a {
            text-decoration: none;
            margin-left: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Profile</h2>

    <form action="update_profile.php" method="POST">

        <label>Full Name</label>
        <input type="text" name="name"
               value="<?php echo $data['name']; ?>" required>

        <label>Email</label>
        <input type="email" name="email"
               value="<?php echo $data['email']; ?>" required>

        <label>Gender</label>
        <input type="radio" name="gender" value="Male"
            <?php if ($data['gender'] == 'male') echo 'checked'; ?>> Male
        <input type="radio" name="gender" value="Female"
            <?php if ($data['gender'] == 'female') echo 'checked'; ?>> Female
        

        <label>languages</label>
        <input type="text" name="languages"
               value="<?php echo $data['languages']; ?>">

        <label>District</label>
        <input type="text" name="district"
               value="<?php echo $data['District']; ?>">

        

        <button type="submit">Update</button>
        <a href="student_home.php">Cancel</a>

    </form>
</div>

</body>
</html>
