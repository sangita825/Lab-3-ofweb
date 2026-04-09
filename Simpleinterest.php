<?php
$result = "";
$color = "";

if(isset($_POST['simple'])) {
    $p = $_POST['p'];
    $r = $_POST['r'];
    $t = $_POST['t'];

    $si = ($p * $r * $t) / 100;
    $result = "Simple Interest = $si";
    $color = "yellow";
}

if(isset($_POST['compound'])) {
    $p = $_POST['p'];
    $r = $_POST['r'];
    $t = $_POST['t'];

    $ci = $p * pow((1 + $r/100), $t);
    $result = "Compound Interest = $ci";
    $color = "blue";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Interest Calculator</title>

<style>
body {
    background: linear-gradient(to right, #696a64, #1cc9d2);
    font-family: Arial;
}

.box {
    width: 350px;
    margin: 100px auto;
    padding: 20px;
    background: white;
    border-radius: 10px;
    box-shadow: 0px 0px 10px gray;
}

h2 {
    text-align: center;
}

label {
    font-weight: bold;
}

input {
    width: 100%;
    padding: 8px;
    margin: 10px 0;
    border-radius: 5px;
    border: 1px solid gray;
}

button {
    width: 48%;
    padding: 8px;
    border: none;
    border-radius: 5px;
    color: white;
    cursor: pointer;
}

.simple {
    background: green;
}

.compound {
    background: blue;
}

.result {
    text-align: center;
    margin-top: 15px;
    font-size: 18px;
    font-weight: bold;
}
</style>

</head>

<body>

<div class="box">
<h2><u> Simple Interest Calculator </u></h2>

<form method="post">
    <label><em>Principal</em></label>
    <input type="text" name="p" required>

    <label><em>Rate</em></label>
    <input type="text" name="r" required>

    <label><em>Time</em></label>
    <input type="text" name="t" required>

    <div style="display:flex; justify-content: space-between;">
        <button name="simple" class="simple">Simple</button>
        <button name="compound" class="compound">Compound</button>
    </div>
</form>

<div class="result" style="color:<?php echo $color; ?>">
    <?php echo $result; ?>
</div>

</div>

</body>
</html>