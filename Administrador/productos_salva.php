<?php
// empleados_salva.php
require "Funciones/conecta.php";
$con = conecta();

$nombre    = $_REQUEST['nombre'];
$codigo    = $_REQUEST['codigo'];
$descripcion    = $_REQUEST['descripcion'];
$costo      = $_REQUEST['costo'];
$stock       = $_REQUEST['stock'];

$nombre_original = $_FILES['archivo']['name'];
$ruta_temporal   = $_FILES['archivo']['tmp_name'];

// Validación de codigo duplicado (refuerzo)
$sqlCheck = "SELECT id FROM productos WHERE codigo = '$codigo' AND eliminado = 0";
$resCheck = $con->query($sqlCheck);
if ($resCheck->num_rows > 0) {
    echo 'Error: El codigo ya está registrado.';
    exit;    
} 


// Procesar archivo solo si se subió uno
$archivo_nombre = "";
if ($nombre_original != "") {
    $ext = pathinfo($nombre_original, PATHINFO_EXTENSION);
    $cadena_encriptada = md5_file($ruta_temporal);
    $archivo_nombre = "$cadena_encriptada.$ext";
    $dir = "archivos/";

    // Guardar archivo
    move_uploaded_file($ruta_temporal, $dir . $archivo_nombre);
}

// Insertar en la base de datos
$sql = "INSERT INTO productos
        (nombre, codigo, descripcion, costo, stock, archivo_nombre, eliminado) 
        VALUES 
        ('$nombre', '$codigo', '$descripcion', '$costo', '$stock', '$archivo_nombre', 0)";
$con->query($sql);

echo 1;

?>