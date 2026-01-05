<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body class="auth-body">

    <div class="auth-box">
        <h2>Login</h2>

        <form action="loginaction.php" method="POST">

            <label>Username</label>
            <input type="text" name="username" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit" class="btn-login">Login</button>

            <p class="register">
                Don't have an account?
                <a href="registration.php">Register Now</a>
            </p>

        </form>
    </div>

</body>

</html>