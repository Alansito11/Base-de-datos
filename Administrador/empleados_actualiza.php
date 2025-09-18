<?php
require "Funciones/conecta.php";
$con = conecta();

$id       = $_POST['id'];
$nombre   = $_POST['nombre'];
$apellidos= $_POST['apellidos'];
$correo   = $_POST['correo'];
$pass     = $_POST['pass'];
$rol      = $_POST['rol'];

$archivo_nombre = "";

// Validar que el correo no pertenezca a otro usuario
$sql = "SELECT id FROM empleados WHERE correo = '$correo' AND id != $id AND eliminado = 0";
$res = $con->query($sql);

if ($res->num_rows > 0) {
    echo "Error: El correo $correo ya está registrado.";
    exit;
}

// Encriptar solo si hay nueva contraseña
$passEnc = "";
if ($pass != "") {
    $passEnc = md5($pass);
}

if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] == 0) {
    // Se seleccionó una nueva imagen
    $nombre_original = $_FILES['archivo']['name'];
    $ruta_temporal = $_FILES['archivo']['tmp_name'];
    $ext = pathinfo($nombre_original, PATHINFO_EXTENSION);
    $cadena_encriptada = md5_file($ruta_temporal);
    $archivo_nombre = "$cadena_encriptada.$ext";
    $ruta_destino = "archivos/" . $archivo_nombre;

    move_uploaded_file($ruta_temporal, $ruta_destino);

    // Actualizar también el campo de archivo
    $sql .= ", archivo_nombre = '$archivo_nombre'";
}

// Armamos SQL dinámico para evitar sobrescribir la contraseña si está vacía
$sql = "UPDATE empleados SET 
        nombre = '$nombre',
        apellidos = '$apellidos',
        correo = '$correo',
        rol = $rol";

if ($passEnc != "") {
    $sql .= ", pass = '$passEnc'";
}
if ($archivo_nombre != "") {
    $sql .= ", archivo_nombre = '$archivo_nombre'";
}

$sql .= " WHERE id = $id";

$con->query($sql);

echo "OK";
?>

