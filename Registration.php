<?php
// Database connection
$conn = mysqli_connect("localhost","root","","web_lab_3");

// Check connection
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

if(isset($_POST['submit']))
{
    // Get values safely
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $phone = $_POST['phone'];

    // Avoid undefined error
    $gender = isset($_POST['gender']) ? $_POST['gender'] : "";
    $faculty = isset($_POST['faculty']) ? $_POST['faculty'] : "";

    // Validate all fields
    if($name=="" || $email=="" || $pass=="" || $phone=="" || $gender=="" || $faculty=="")
    {
        echo "<h3 style='color:red;text-align:center'>Fill all fields</h3>";
    }
    else
    {
        // Encrypt password
        $pass = password_hash($pass, PASSWORD_DEFAULT);

        // Use prepared statement (secure)
        $stmt = mysqli_prepare($conn, "INSERT INTO registrations (name,email,password,phone,gender,faculty) VALUES (?,?,?,?,?,?)");

        mysqli_stmt_bind_param($stmt, "ssssss", $name, $email, $pass, $phone, $gender, $faculty);

        if(mysqli_stmt_execute($stmt))
        {
            echo "<h3 style='color:green;text-align:center'>Registered Successfully!</h3>";
        }
        else
        {
            echo "<h3 style='color:red;text-align:center'>Error occurred!</h3>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;

            /* Cool + Warm Gradient */
            background: linear-gradient(135deg, #667eea);
            animation: gradientBG 12s ease infinite;
        }

        @keyframes gradientBG {
            0% {background-position: 0% 50%;}
            50% {background-position: 100% 50%;}
            100% {background-position: 0% 50%;}
        }

        .box {
            width: 380px;
            padding: 30px;
            border-radius: 20px;
            backdrop-filter: blur(15px);
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 8px 30px rgba(0,0,0,0.2);
            color: #fff;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            letter-spacing: 1px;
        }

        label {
            display: block;
            margin-top: 10px;
            font-size: 14px;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: none;
            border-radius: 10px;
            outline: none;
            background: rgba(255,255,255,0.8);
        }

        input:focus, select:focus {
            box-shadow: 0 0 5px #ff9a9e;
        }

        .radio-group {
            margin-top: 5px;
        }

        .radio-group input {
            width: auto;
            margin-right: 5px;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(45deg, #ff9a9e, #fad0c4);
            color: #333;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            transform: scale(1.05);
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
        }
    </style>
</head>

<body>

<div class="box">
    <h2>Student Registration</h2>

    <form method="post">

        <label>Name</label>
        <input type="text" name="name" placeholder="Enter your name">

        <label>Email</label>
        <input type="email" name="email" placeholder="Enter your email">

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter password">

        <label>Phone</label>
        <input type="text" name="phone" placeholder="Enter phone number">

        <label>Gender</label>
        <div class="radio-group">
            <input type="radio" name="gender" value="Male"> Male
            <input type="radio" name="gender" value="Female"> Female
        </div>

        <label>Faculty</label>
        <select name="faculty">
            <option value="">Select Faculty</option>
            <option>BCA</option>
            <option>BBS</option>
            <option>BIM</option>
        </select>

        <button type="submit" name="submit">Register</button>

    </form>
</div>

</body>
</html>