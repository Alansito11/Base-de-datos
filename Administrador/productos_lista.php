<?php
session_start();

if (!isset($_SESSION['id_empleado'])) {
    header("Location: ../index.php");
    exit;
}
// empleados_lista.php
require "Funciones/conecta.php";
$con = conecta();

$sql = "SELECT * FROM productos WHERE eliminado=0";
$res = $con->query($sql);
$num = $res->num_rows;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de empleados</title>
    <link rel="stylesheet" href="Estilos/estilos_empleados.css">
    <link rel="stylesheet" href="Estilos/style_video.css">
    <link rel="stylesheet" href="Estilos/styles_menu.css">
    <script src="./javascript/jquery-3.3.1.min.js"></script>
</head>
<body>

<?php include 'menu.php'; ?>

<!-- Video de fondo -->
<video id="video-fondo" autoplay muted loop>
    <source src="./visuales/fondo_page.mp4" type="video/mp4">
</video>

<div class="contenedor">
    <h3>Listado de productos (<span id="numUsers"><?php echo $num; ?></span>) </h3>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Codigo</th>
                <th>Descripcion</th>
                <th>Costo</th>
                <th>Ver detalle</th>
                <th>Editar</th>
                <th>Eliminar</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $res->fetch_array()) {
            $id = $row["id"];
            $nombre = $row["nombre"];
            $codigo = $row["codigo"];
            $descripcion = $row["descripcion"];
            $costo = $row["costo"];
        ?>
            <tr id="producto_<?= $id ?>">
                <td><?= $id ?></td>
                <td><?= htmlspecialchars($nombre) ?></td>
                <td><?= htmlspecialchars($codigo) ?></td>
                <td><?= htmlspecialchars($descripcion) ?></td>
                <td><?= htmlspecialchars($costo) ?></td>
                <td><button onclick="location.href='productos_ver.php?id=<?= $id ?>'">Ver detalle</button></td>
                <td><button onclick="location.href='productos_edita.php?id=<?= $id ?>'">Editar</button></td>
                <td><button onclick="eliminarProducto(<?= $id ?>, this)">Eliminar</button></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <br>
    <a href="productos_alta.php" class="boton">Crear nuevo registro</a>
</div>

<script src="./javascript/elimina.js"></script>

</body>
</html>