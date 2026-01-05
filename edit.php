<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="css/style.css">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit My Profile</title>

    <style>
        body {
            font-family: "Segoe UI", sans-serif;
            background: #fff;
            padding: 40px;
        }

        .container {
            width: 500px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h2 {
            font-size: 30px;
            font-weight: 600;
        }

        .home-btn {
            padding: 6px 14px;
            border: 1px solid #000;
            text-decoration: none;
            color: #000;
            font-weight: 500;
            border-radius: 4px;
        }

        .form-section {
            margin-top: 25px;
        }

        .row {
            display: flex;
            align-items: center;
            margin: 20px 0;
        }

        label {
            width: 140px;
            font-size: 20px;
        }

        .line {
            flex: 1;
            border-bottom: 2px solid #000;
            height: 0;
        }

        .gender-options {
            display: flex;
            align-items: center;
            gap: 18px;
            font-size: 20px;
        }

        .gender-options input {
            width: 18px;
            height: 18px;
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="header">
            <h2>Edit My Profile</h2>
            <a href="sudent_home.php">Home</a>
        </div>

        <div class="form-section">

            <div class="row">
                <label>ID :</label>
                <input type="text" id="id">
            </div>

            <div class="row">
                <label>Full Name :</label>
                <input type="text" id="fname">
            </div>

            <div class="row">
                <label>Gender :</label>

                <div class="gender-options">
                    <label><input type="radio" name="gender"> Male</label>
                    <label><input type="radio" name="gender"> Female</label>
                </div>
            </div>

            <div class="row">
                <label>Email :</label>
                <input type="text" id "eml">
            </div>

            <div class="row">
                <label>Language :</label>
                <input type="text" id="lang">
            </div>

            <div class="row">
                <label>City :</label>
                <input type="text" id="city">
            </div>

            <div class="row">
                <label>Phone :</label>
                <input type="text" id="phone">
            </div>

        </div>

    </div>

</body>

</html>