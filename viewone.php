<?php
session_start();
include("db_connect.php");

if (!isset($_SESSION['student_id']) && !isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$selected_id = "";
$data = "";

if (isset($_POST['student_id'])) {
    $selected_id = $_POST['student_id'];

    $sql = "SELECT * FROM users WHERE id='$selected_id'";
    $result = mysqli_query($conn, $sql);
    $data = mysqli_fetch_assoc($result);

    if (!$data) {
        echo "Record not found";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>View Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <div class="profile-box">
        <h2>View Profile</h2>

        <!-- Student Selector -->
        <form method="POST">
            <div class="row">
                <label>Select Student</label>
                <select name="student_id" onchange="this.form.submit()" required>
                    <option value="">-- Select Student --</option>
                    <?php
                    $sql = "SELECT id, Full_Name FROM users";
                    $result = mysqli_query($conn, $sql);
                    while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                        <option value="<?php echo $row['id']; ?>" <?php if ($selected_id == $row['id'])
                               echo "selected"; ?>>
                            <?php echo $row['id'] . " - " . $row['Full_Name']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
        </form>

        <?php if (!empty($data)) { ?>

            <div class="row">
                <label>ID</label>
                <input type="text" value="<?php echo $data['id']; ?>" readonly>
            </div>

            <div class="row">
                <label>Full Name</label>
                <input type="text" value="<?php echo $data['Full_Name']; ?>" readonly>
            </div>

            <div class="row">
                <label>Email</label>
                <input type="text" value="<?php echo $data['Email']; ?>" readonly>
            </div>

            <div class="row">
                <label>Gender</label>
                <input type="text" value="<?php echo $data['gender']; ?>" readonly>
            </div>

            <div class="row">
                <label>Languages</label>
                <input type="text" value="<?php echo $data['Languages']; ?>" readonly>
            </div>

            <div class="row">
                <label>District</label>
                <input type="text" value="<?php echo $data['district']; ?>" readonly>
            </div>

        <?php } ?>

        <a href="admin.php" class="home-link">← Back to Home</a>
    </div>

</body>

</html>