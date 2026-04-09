<?php
// Set Cookie
if (isset($_POST['set'])) {
    setcookie("user", $_POST['user'], time()+3600); // 1 hour
}

// Delete Cookie
if (isset($_POST['delete'])) {
    setcookie("user", "", time()-3600);
}

// Display Cookie
if(isset($_COOKIE['user'])){
    echo "<p style='text-align:center; font-weight:bold; color:#6a0dad;'>Cookie Value: " . $_COOKIE['user'] . "</p>";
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

    /* smooth cool + warm gradient */
    background: linear-gradient(135deg, #9ddc16);
    background-size: 400% 400%;
    animation: gradient 12s ease infinite;
}

@keyframes gradient {
    0% {background-position: 0%;}
    50% {background-position: 100%;}
    100% {background-position: 0%;}
}

.container {
    width: 330px;
    padding: 25px;
    border-radius: 20px;
    background: rgba(255,255,255,0.25);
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
    box-shadow: 0 0 5px #66a6ff;
}

/* buttons */
.btn {
    width: 100%;
    padding: 12px;
    margin-top: 12px;
    border: none;
    border-radius: 12px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

/* set button */
.set-btn {
    background: linear-gradient(45deg, #66a6ff, #89f7fe);
    color: #333;
}

/* delete button */
.delete-btn {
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
    <h2>🍪 Cookie Demo</h2>

    <form method="post">
        <label>Enter Cookie Value</label>
        <input type="text" name="user" placeholder="Type something...">

        <input type="submit" name="set" value="Set Cookie" class="btn set-btn">
        <input type="submit" name="delete" value="Delete Cookie" class="btn delete-btn">
    </form>
</div>

</body>
</html>