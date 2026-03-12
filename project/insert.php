<?php

include "connect.php";

$name = $_POST['name'];
$age = $_POST['age'];
$disease = $_POST['disease'];
$doctor = $_POST['doctor'];

$sql = "INSERT INTO patients(name,age,disease,doctor)
VALUES('$name','$age','$disease','$doctor')";

mysqli_query($conn,$sql);

header("Location:index.html");

?>