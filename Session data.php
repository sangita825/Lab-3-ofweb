<?php
session_start();

// Set session
if (isset($_POST['set'])) {
    $_SESSION['username'] = $_POST['username'];
}

// Destroy session
if (isset($_POST['destroy'])) {
    session_destroy();
    echo "<p style='color:red; text-align:center; font-weight:bold;'>Session destroyed!</p>";
}

// Display session
if(isset($_SESSION['username'])){
    echo "<p style='color:red; text-align:center; font-weight:bold;'>Session Username: " . $_SESSION['username'] . "</p>";
}
?>
<!DOCTYPE html>
<html>
<head>
<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;

    /* cool + warm gradient */
    background: linear-gradient(135deg, #fad0c4, #89f7fe);
    background-size: 400% 400%;
    animation: bg 12s ease infinite;
}

@keyframes bg {
    0% {background-position: 0%;}
    50% {background-position: 100%;}
    100% {background-position: 0%;}
}

.container {
    width: 320px;
    padding: 25px;
    border-radius: 20px;
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(15px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    text-align: center;
}

h2 {
    margin-bottom: 15px;
    color: #333;
}

label {
    display: block;
    text-align: left;
    font-weight: bold;
    margin-top: 10px;
    font-size: 14px;
}

input[type="text"] {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border-radius: 10px;
    border: none;
    outline: none;
}

input[type="text"]:focus {
    box-shadow: 0 0 5px #ff9a9e;
}

/* buttons */
.btn {
    width: 100%;
    padding: 10px;
    margin-top: 12px;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

/* set button */
.set-btn {
    background: linear-gradient(45deg, #66a6ff, #89f7fe);
    color: #333;
}

/* destroy button */
.destroy-btn {
    background: linear-gradient(45deg, #ff758c, #ff7eb3);
    color: white;
}

.btn:hover {
    transform: scale(1.05);
}
</style>
</head>

<body>

<div class="container">
    <h2>⚡ Session Demo</h2>

    <form method="post">
        <label>Enter Username</label>
        <input type="text" name="username" placeholder="Type username">

        <input type="submit" name="set" value="Set Session" class="btn set-btn">
        <input type="submit" name="destroy" value="Destroy Session" class="btn destroy-btn">
    </form>
</div>

</body>
</html>