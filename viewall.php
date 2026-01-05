<?php
session_start();
include("db_connect.php");

if (!isset($_SESSION['student_id']) && !isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM users";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>View All Students</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="admin-body">

    <div class="table-container">

        <div class="table-header">
            <h2>All Students</h2>
            <a href="admin.php" class="btn-home">Home</a>
        </div>

        <table class="responsive-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Gender</th>
                    <th>Languages</th>
                    <th>District</th>
                </tr>
            </thead>

            <tbody>
                <?php if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td data-label="ID">
                                <?php echo $row['id']; ?>
                            </td>
                            <td data-label="Full Name">
                                <?php echo $row['Full_Name']; ?>
                            </td>
                            <td data-label="Email">
                                <?php echo $row['Email']; ?>
                            </td>
                            <td data-label="Gender">
                                <?php echo ucfirst($row['gender']); ?>
                            </td>
                            <td data-label="Languages">
                                <?php echo $row['Languages']; ?>
                            </td>
                            <td data-label="District">
                                <?php echo $row['district']; ?>
                            </td>
                        </tr>
                    <?php }
                } else { ?>
                    <tr>
                        <td colspan="6">No records found</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

    </div>

</body>

</html>