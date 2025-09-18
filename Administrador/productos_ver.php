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

$sql = "SELECT * FROM productos WHERE id = $id AND eliminado = 0 LIMIT 1";
$res = $con->query($sql);
$row = $res->fetch_array();

if (!$row) {
    echo "<p>Producto no encontrado.</p>";
    echo "<a href='producto_lista.php'>Regresar al listado</a>";
    exit;
}

$nombre = $row["nombre"];
$codigo = $row["codigo"];
$descripcion = $row["descripcion"];
$costo = $row["costo"];
$stock = $row["stock"];
$status = ($row["status"] == 1) ? 'Activo' : 'Inactivo';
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
    <h2>Detalle del Producto</h2>
    <table>
    <tr>
        <td class="label">Nombre:</td>
        <td><?php echo htmlspecialchars($nombre); ?></td>
    </tr>
    <tr>
        <td class="label">Codigo:</td>
        <td><?php echo htmlspecialchars($codigo); ?></td>
    </tr>
    <tr>
        <td class="label">Descripcion:</td>
        <td><?php echo htmlspecialchars($descripcion); ?></td>
    </tr>
    <tr>
        <td class="label">Costo:</td>
        <td><?php echo htmlspecialchars($costo); ?></td>
    </tr>
    <tr>
        <td class="label">Stock:</td>
        <td><?php echo htmlspecialchars($stock); ?></td>
    </tr>
    <tr>
        <td class="label">Status:</td>
        <td><?php echo $status; ?></td>
    </tr>
    <?php if ($foto): ?>
    <tr>
        <td class="label">Foto:</td>
        <td><img src="archivos/<?php echo htmlspecialchars($foto); ?>" alt="Foto del producto" width="150" style="border-radius: 10px; border: 1px solid #ccc;"></td>
    </tr>
    <?php endif; ?>
</table>
    <a class="boton-regresar" href="productos_lista.php">← Regresar al listado</a>
</div>

</body>
</html>