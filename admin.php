<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body class="admin-body">

    <div class="admin-header">
        <h1>Admin Dashboard</h1>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="admin-menu">

        <a href="viewall.php" style="text-decoration:none">
            <div class="admin-card card-view">
                View All Students
            </div>
        </a>

        <a href="viewone.php" style="text-decoration:none">
            <div class="admin-card card-one">
                View One Student
            </div>
        </a>

        <a href="delete.php" style="text-decoration:none">
            <div class="admin-card card-delete">
                Delete Student
            </div>
        </a>

    </div>

</body>

</html>