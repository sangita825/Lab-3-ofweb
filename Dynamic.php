
<?php
$students = array("Anisha", "Sangita", "Sanjita", "Sanajana", "Samita");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Content of generation</title>

    <style>
        .box{
            width:50px;
            height:45px;
            background:lightyellow;
            margin:5px;
            text-align:center;
            line-height:45px;
            display:inline-block;
        }

        table{
            border-collapse: collapse;
        }

        th,td{
            border:2px solid lightgreen;
            padding:6px;
        }
    </style>

</head>

<body>

<h2>HTML List using Loop</h2>

<ul>
<?php
foreach($students as $s)
{
    echo "<li>$s</li>";
}
?>
</ul>


<h2>HTML Table using Loop</h2>

<table>

<tr>
<th>ID</th>
<th>Name</th>
</tr>

<?php

$id = 1;

foreach($students as $s)
{
    echo "<tr>";
    echo "<td>$id</td>";
    echo "<td>$s</td>";
    echo "</tr>";
    $id++;
}

?>

</table>


<h2><em>CSS Layout using Loop</em></h2>

<?php

foreach($students as $s)
{
    echo "<div class='box'>$s</div>";
}

?>

</body>
</html>
