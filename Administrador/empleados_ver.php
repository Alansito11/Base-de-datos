<?php
session_start();

if (!isset($_SESSION['id_empleado'])) {
    header("Location: ../index.php");
    exit;
}
// empleados_ver.php
require "Funciones/conecta.php";
$con = conecta();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql = "SELECT * FROM empleados WHERE id = $id AND eliminado = 0 LIMIT 1";
$res = $con->query($sql);
$row = $res->fetch_array();

if (!$row) {
    echo "<p>Empleado no encontrado.</p>";
    echo "<a href='empleados_lista.php'>Regresar al listado</a>";
    exit;
}

$nombre = $row["nombre"] . ' ' . $row["apellidos"];
$correo = $row["correo"];
$rol = ($row["rol"] == 1) ? 'Gerente' : 'Ejecutivo';
$status = ($row["eliminado"] == 0) ? 'Activo' : 'Inactivo';
$foto = $row['archivo_nombre']; // nombre encriptado del archivo
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del empleado</title>
    <link rel="stylesheet" href="Estilos/estilos_empleados.css">
    <link rel="stylesheet" href="Estilos/style_video.css">
    <link rel="stylesheet" href="Estilos/styles_ver.css">
    <link rel="stylesheet" href="Estilos/styles_menu.css">
</head>
<body>
    <?php include 'menu.php'; ?>
    <!-- Video de fondo -->
  <video id="video-fondo" autoplay muted loop>
    <source src="./visuales/fondo_page.mp4" type="video/mp4">
  </video>
<div class="detalle-container">
    <h2>Detalle del Empleado</h2>
    <table>
    <tr>
        <td class="label">Nombre completo:</td>
        <td><?php echo htmlspecialchars($nombre); ?></td>
    </tr>
    <tr>
        <td class="label">Correo:</td>
        <td><?php echo htmlspecialchars($correo); ?></td>
    </tr>
    <tr>
        <td class="label">Rol:</td>
        <td><?php echo $rol; ?></td>
    </tr>
    <tr>
        <td class="label">Status:</td>
        <td><?php echo $status; ?></td>
    </tr>
    <?php if ($foto): ?>
    <tr>
        <td class="label">Foto:</td>
        <td><img src="archivos/<?php echo htmlspecialchars($foto); ?>" alt="Foto del empleado" width="150" style="border-radius: 10px; border: 1px solid #ccc;"></td>
    </tr>
    <?php endif; ?>
</table>
    <a class="boton-regresar" href="empleados_lista.php">← Regresar al listado</a>
</div>

</body>
</html>
