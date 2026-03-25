<?php
//conneccion
$coneccion = mysqli_connect("localhost","root","","utesa") or die("manito matate");

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$email = $_POST['email'];
$telefono = $_POST['telefono'];
$matricula = $_POST['matricula'];
mysqli_query($coneccion, "INSERT INTO estudiante VALUES( NULL,'$nombre','$apellido','$email','$telefono','$matricula')") or die("error" .mysqli_error($coneccion));
mysqli_close($coneccion);
header("localhost index.php")
?>
