<?php
require "Funciones/conecta.php";
$con = conecta();

$nombre = $_POST['nombre'];

$sql = "SELECT id FROM promociones WHERE nombre = '$nombre' AND eliminado = 0";
$res = $con->query($sql);

echo ($res->num_rows > 0) ? "Error: La promocion ya está registrada." : "1";
?>