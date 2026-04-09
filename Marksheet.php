<?php
$result = "";

if(isset($_POST['show'])) {

    $name = $_POST['name'];
    $m1 = (int)$_POST['m1'];
    $m2 = (int)$_POST['m2'];
    $m3 = (int)$_POST['m3'];
    $m4 = (int)$_POST['m4'];
    $m5 = (int)$_POST['m5'];

    $total = $m1 + $m2 + $m3 + $m4 + $m5;
    $per = $total / 5;

    if($per >= 80) $div = "Distinction";
    elseif($per >= 60) $div = "First";
    elseif($per >= 50) $div = "Second";
    elseif($per >= 40) $div = "Third";
    else $div = "Fail";

    $result = "
    <table>
    <tr><th>Name</th><td>$name</td></tr>
    <tr><th>Total</th><td>$total</td></tr>
    <tr><th>Percentage</th><td>$per%</td></tr>
    <tr><th>Division</th><td>$div</td></tr>
    </table>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Marksheet</title>

<style>
body{
    background: linear-gradient(to right, #1e3c72, #2a5298);
    font-family: 'Segoe UI', sans-serif;
    color:#ecf0f1;
}

.container{
    width:380px;
    margin:auto;
    margin-top:50px;
}

form{
    background:#2c3e50;
    padding:25px;
    border-radius:15px;
    box-shadow:0 0 20px rgba(0,0,0,0.5);
}

h2{
    text-align:center;
    color:#00c9ff;
}

label{
    display:block;
    margin-top:10px;
    font-weight:bold;
    color:#a8edea;
}

input{
    width:100%;
    padding:8px;
    margin-top:5px;
    border-radius:6px;
    border:none;
    background:#34495e;
    color:white;
}

button{
    width:100%;
    padding:10px;
    margin-top:15px;
    border:none;
    border-radius:8px;
    font-weight:bold;
    cursor:pointer;
    background: linear-gradient(to right, #00c9ff, #92fe9d);
    color:#2c3e50;
}

button:hover{
    opacity:0.85;
}

table{
    width:100%;
    margin-top:20px;
    border-collapse:collapse;
    background:#2c3e50;
}

th, td{
    border:1px solid #1abc9c;
    padding:10px;
    text-align:center;
}

th{
    color:#1abc9c;
}
</style>

</head>

<body>

<div class="container">
<h2><b>Student Marksheet</b></h2>

<form method="post">
    <label>Name</label>
    <input type="text" name="name" required>

    <label>Math</label>
    <input type="number" name="m1" required>

    <label>Science</label>
    <input type="number" name="m2" required>

    <label>English</label>
    <input type="number" name="m3" required>

    <label>Nepali</label>
    <input type="number" name="m4" required>

    <label>Computer</label>
    <input type="number" name="m5" required>

    <button name="show">Show Marksheet</button>
</form>

<?php echo $result; ?>

</div>

</body>
</html>