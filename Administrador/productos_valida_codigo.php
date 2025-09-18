<?php
require "Funciones/conecta.php";
$con = conecta();

$codigo = $_POST['codigo'];

$sql = "SELECT id FROM productos WHERE codigo = '$codigo' AND eliminado = 0";
$res = $con->query($sql);

echo ($res->num_rows > 0) ? "Error: El codigo ya está registrado." : "1";
?>