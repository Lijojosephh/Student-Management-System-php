<html>

<head>
    <link rel="stylesheet" href="css/style.css">

    <title> registration </title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #e9eef5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .form-container {
            background: #ffffff;
            width: 420px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.15);
            text-align: left;
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
            font-size: 26px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 6px;
            color: #444;
        }

        input[type="text"],
        input[type="password"],
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 18px;
            border-radius: 6px;
            border: 1px solid #bbb;
            font-size: 15px;
        }

        input[type="checkbox"],
        input[type="radio"] {
            margin-right: 8px;
        }

        .checkbox-group,
        .radio-group {
            margin-bottom: 18px;
        }

        .btn-group {
            text-align: center;
            margin-top: 25px;
        }

        .btn-group input {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            margin: 5px;
            font-size: 15px;
            cursor: pointer;
            color: white;
        }

        .register-btn {
            background-color: #4CAF50;
        }

        .login-btn {
            background-color: #2196F3;
        }

        .cancel-btn {
            background-color: #f44336;
        }

        .btn-group input:hover {
            opacity: 0.85;
        }
    </style>
</head>
</head>

<body align="center">





    <div> <b>registration </b></div>
    <div>
        <label> full name: <br></label>
        <input type="text" name="full name:" id="fname_id" </input>
        < </div>
            <div>
                <label> email:<br></label>
                <input type="text" name="email" id="eml_id" </input> <br> <br>
            </div>
            <div>
                <label> username:<br></label>
                <input type="text" name="username" id="uname_id" </input><br><br>
            </div>
            <label> password:<br></label>
            <input type="password" name="password" id="pass_id" </input><br><br>
    </div>
    <div>
        <label> confirm password:<br></label>
        <input type="password" name="password" id="pass_id" </input> <br> <br>
    </div>
    <div>
        <label>language :</label><br>
        <input type="checkbox" id="check1" name="malayalam" value="malayalam" </input>
        <input type="checkbox" id="check2" name="english" value="english" </input>
        <input type="checkbox" id="check3" name="hindi" value="hindi" </input>
    </div><br>
    <div>
        <label> district :</label><br>
        <select name="disrict" id="select_id">
            <option value="thiruvananthapuram"> thiruvananthapuram </option>
            <option value="pathanamthitta">pathanamthitta </option>
            <option value="thrissur"> thrissur</option>
            <option value="palakkad"> palakkad</option>
            <option value="kannur"> kannur</option>
            <option value="kottayam"> kottayam </option>
            <option value="alappuzha"> alappuzha</option>
            <option value="kozhikode"> kozhikode </option>
            <option value="malappuram"> malappuram</option>
            <option value="idukki">idukki </option>
            <option value="ernakulam"> ernakulam </option>
            <option value="wayanad"> wayanad </option>
            <option value="kollam"> kollam </option>
            <option value="kasargode"> kasargode </option>
        </select>
    </div><br>
    <div>
        <label> gender </label>
        <input type="radio" name="gender" value="male" </input>male
        <input type="radio" name="gender" value="female" </input>female
    </div><br><br><br>
    <div>
        <align="center" colspan="2">
            <input type="register">
            <input type="login">
            <input type="cancel">
    </div>
</body>

</html>