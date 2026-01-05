<?php
session_start();
include("db_connect.php");

if (!isset($_SESSION['admin_id']) && !isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM users";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>View All Students</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <div class="table-container">
        <div class="table-header">
            <h2>View All Students</h2>
            <a href="admin.php" class="home-btn">Home</a>
        </div>

        <div class="table-responsive">
            <table class="styled-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Gender</th>
                        <th>District</th>
                        <th>Languages</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td>
                                <?php echo $row['id']; ?>
                            </td>
                            <td>
                                <?php echo $row['Full_Name']; ?>
                            </td>
                            <td>
                                <?php echo $row['Email']; ?>
                            </td>
                            <td>
                                <?php echo ucfirst($row['gender']); ?>
                            </td>
                            <td>
                                <?php echo $row['district']; ?>
                            </td>
                            <td>
                                <?php echo $row['Languages']; ?>
                            </td>
                            <td>
                                <a class="delete-btn" href="deleteAction.php?id=<?php echo $row['id']; ?>"
                                    onclick="return confirm('Are you sure you want to delete this record?');">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>