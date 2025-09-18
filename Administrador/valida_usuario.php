<?php
session_start();
require "Funciones/conecta.php";
$con = conecta();

$correo = $_POST['correo'];
$pass   = $_POST['pass'];
$pass_En = md5($pass);

$sql = "SELECT id, nombre FROM empleados 
        WHERE correo = '$correo' AND pass = '$pass_En' 
        AND eliminado = 0";

$res = $con->query($sql);
$row = $res->fetch_assoc();

if ($row) {
    $_SESSION['id_empleado'] = $row['id'];
    $_SESSION['nombre_empleado'] = $row['nombre'];
    
    echo "1";
} else {
    echo "0";
}
?>
