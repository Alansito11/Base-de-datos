<?php
require "Funciones/conecta.php";
$con = conecta();

$correo = $_POST['correo'];

$sql = "SELECT id FROM empleados WHERE correo = '$correo' AND eliminado = 0";
$res = $con->query($sql);

echo ($res->num_rows > 0) ? "Error: El correo ya está registrado." : "1";
?>