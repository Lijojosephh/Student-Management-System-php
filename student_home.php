<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="css/style.css">

    <charset="UTF-8">
        <name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Student Home</title>

            <style>
                body {
                    font-family: Arial, Helvetica, sans-serif;
                    background: #17a9d6ff;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100vh;
                    margin: 0;
                }

                .box {
                    width: 350px;
                    padding: 30px;
                    background: soild #0d00ffff;
                    border: 10px solid #000000ff;
                    border-radius: 8px;
                    text-align: center;
                }

                .title {
                    font-size: 32px;
                    margin-bottom: 30px;
                }

                .menu {
                    display: flex;
                    flex-direction: column;
                    gap: 20px;
                    margin-bottom: 40px;
                }

                .link {
                    font-size: 22px;
                    text-decoration: none;
                    color: soild #00ff4cff;
                }

                .link:hover {
                    text-decoration: underline;
                }

                .logout {
                    padding: 10px 25px;
                    font-size: 20px;
                    border: 2px solid black;
                    background: red;
                    cursor: pointer;
                    border-radius: 5px;
                }

                .logout:hover {
                    background: #e0e0e0;
                }
            </style>

</head>

<body>

    <div class="box">

        <h1 class="title">Home</h1>

        <div class="menu">
            <a href="viewMyProfile.php">View My Profile</a>
            <a href="update.php">Edit My Profile</a>
        </div>

        <button class="logout"><a href="logout.php">Logout</a></button>

    </div>

</body>

</html>