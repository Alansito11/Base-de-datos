<?php
require "Funciones/conecta.php";
$con = conecta();

$id       = $_POST['id'];
$nombre   = $_POST['nombre'];
$codigo   = $_POST['codigo'];
$stock    = $_POST['stock'];
$descripcion = $_POST['descripcion'];
$costo    = $_POST['costo'];

$archivo_nombre = "";

// Validar que el correo no pertenezca a otro usuario
$sql = "SELECT id FROM productos WHERE codigo = '$codigo' AND id != $id AND eliminado = 0";
$res = $con->query($sql);

if ($res->num_rows > 0) {
    echo "Error: El codigo $codigo ya está registrado.";
    exit;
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


$sql = "UPDATE productos SET 
        nombre = '$nombre',
        codigo = '$codigo',
        descripcion = '$descripcion',
        stock = $stock,
        costo = '$costo'";


if ($archivo_nombre != "") {
    $sql .= ", archivo_nombre = '$archivo_nombre'";
}

$sql .= " WHERE id = $id";

$con->query($sql);

echo "OK";
?>