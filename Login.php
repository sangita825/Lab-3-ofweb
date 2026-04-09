<?php
session_start();
$conn = mysqli_connect("localhost","root","","web_lab_3");

if(isset($_POST['login']))
{
    $email=$_POST['email'];
    $pass=$_POST['password'];
    $sql="SELECT * FROM registrations WHERE email='$email' AND password='$pass'";
    $result=mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)>0)
    {
        $_SESSION['user']=$email;
        echo "<h3 style='color:#00ff88;text-align:center;'>Login Success</h3>";
    }
    else
    {
        echo "<h3 style='color:#ff5555;text-align:center;'>Invalid Login</h3>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #89f7fe, #fad0c4);
    background-size: 400% 400%;
    animation: gradientBG 12s ease infinite;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

@keyframes gradientBG {
    0% {background-position: 0%;}
    50% {background-position: 100%;}
    100% {background-position: 0%;}
}

.box {
    width: 350px;
    padding: 30px;
    border-radius: 20px;
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(15px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    text-align: center;
    color: #333;
}

h2 {
    margin-bottom: 20px;
}

.input-group {
    margin: 15px 0;
    text-align: left;
}

label {
    font-weight: bold;
    font-size: 14px;
}

input {
    width: 100%;
    padding: 10px;
    border-radius: 10px;
    border: none;
    margin-top: 5px;
    outline: none;
}

input:focus {
    box-shadow: 0 0 5px #66a6ff;
}

button {
    width: 100%;
    padding: 12px;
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
    background: linear-gradient(45deg, #66a6ff, #89f7fe);
    color: black;
}
</style>
</head>

<body>

<div class="box">
<h2> Student Login</h2>

<form method="post">

<div class="input-group">
<label>Email</label>
<input type="text" name="email" placeholder="Enter your email">
</div>

<div class="input-group">
<label>Password</label>
<input type="password" name="password" placeholder="Enter password">
</div>

<button name="login">Login</button>

</form>
</div>

</body>
</html>