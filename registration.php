<!DOCTYPE html>
<html>

<head>
    <title>Registration</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="auth-body">

    <div class="form-box">
        <form action="regaction.php" method="post">
            <h2>Registration</h2>

            <label>Full Name</label>
            <input type="text" name="name" required>

            <label>Email</label>
            <input type="text" name="email" required>

            <label>Username</label>
            <input type="text" name="username" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <label>Confirm Password</label>
            <input type="password" name="confirmpassword" required>

            <label>Languages</label>
            <div class="checkbox-group">
                <input type="checkbox" name="lang[]" value="malayalam"> Malayalam<br>
                <input type="checkbox" name="lang[]" value="english"> English<br>
                <input type="checkbox" name="lang[]" value="hindi"> Hindi
            </div>

            <label>District</label>
            <select name="district" required>
                <option value="">-- Select District --</option>
                <option>Thiruvananthapuram</option>
                <option>Pathanamthitta</option>
                <option>Thrissur</option>
                <option>Palakkad</option>
                <option>Kannur</option>
                <option>Kottayam</option>
                <option>Alappuzha</option>
                <option>Kozhikode</option>
                <option>Malappuram</option>
                <option>Idukki</option>
                <option>Ernakulam</option>
                <option>Wayanad</option>
                <option>Kollam</option>
                <option>Kasargode</option>
            </select>

            <label>Gender</label>
            <div class="radio-group">
                <input type="radio" name="gender" value="male" required> Male
                <input type="radio" name="gender" value="female"> Female
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-register">Register</button>
                <a href="login.php">
                    <button type="button" class="btn btn-login">Login</button>
                </a>
                <button type="reset" class="btn btn-cancel">Cancel</button>
            </div>
        </form>
    </div>

</body>

</html>