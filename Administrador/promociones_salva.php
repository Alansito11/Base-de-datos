<?php
// empleados_salva.php
require "Funciones/conecta.php";
$con = conecta();

$nombre    = $_REQUEST['nombre'];

$nombre_original = $_FILES['archivo']['name'];
$ruta_temporal   = $_FILES['archivo']['tmp_name'];

// Validación de promocion duplicada (refuerzo)
$sqlCheck = "SELECT id FROM promociones WHERE nombre = '$nombre' AND eliminado = 0";
$resCheck = $con->query($sqlCheck);
if ($resCheck->num_rows > 0) {
    echo 'Error: La promocion ya está registrada.';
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
$sql = "INSERT INTO promociones 
        (nombre, archivo_nombre, eliminado) 
        VALUES 
        ('$nombre','$archivo_nombre', 0)";
$con->query($sql);

echo 1;

?>