<?php
include "connect.php";

$result = mysqli_query($conn,"SELECT * FROM patients");
?>

<!DOCTYPE html>
<html>
<head>
<title>Patient List</title>

<style>

body{
    font-family: Arial;
    background-color: #f4f4f4;
    text-align: center;
}

h2{
    color: #333;
}

table{
    width: 70%;
    margin: auto;
    border-collapse: collapse;
    background-color: white;
}

th{
    background-color: #4CAF50;
    color: white;
    padding: 10px;
}

td{
    padding: 10px;
    text-align: center;
}

table, th, td{
    border: 1px solid #ddd;
}

tr:nth-child(even){
    background-color: #f2f2f2;
}

tr:hover{
    background-color: #ddd;
}

</style>

</head>

<body>

<h2>Patient List</h2>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Age</th>
<th>Disease</th>
<th>Doctor</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result))
{
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['age']; ?></td>
<td><?php echo $row['disease']; ?></td>
<td><?php echo $row['doctor']; ?></td>
</tr>

<?php
}
?>

</table>

</body>
</html>