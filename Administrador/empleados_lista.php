<?php
session_start();

if (!isset($_SESSION['id_empleado'])) {
    header("Location: ../index.php");
    exit;
}
// empleados_lista.php
require "Funciones/conecta.php";
$con = conecta();

$sql = "SELECT * FROM empleados WHERE eliminado=0";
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
    <h3>Listado de empleados (<span id="numUsers"><?php echo $num; ?></span>) </h3>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre completo</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Ver detalle</th>
                <th>Editar</th>
                <th>Eliminar</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $res->fetch_array()) {
            $id = $row["id"];
            $nombre = $row["nombre"] . ' ' . $row["apellidos"];
            $correo = $row["correo"];
            $rol = ($row["rol"] == 1) ? 'Gerente' : 'Ejecutivo';
        ?>
            <tr id="empleado_<?= $id ?>">
                <td><?= $id ?></td>
                <td><?= htmlspecialchars($nombre) ?></td>
                <td><?= htmlspecialchars($correo) ?></td>
                <td><?= $rol ?></td>
                <td><button onclick="location.href='empleados_ver.php?id=<?= $id ?>'">Ver detalle</button></td>
                <td><button onclick="location.href='empleados_edita.php?id=<?= $id ?>'">Editar</button></td>
                <td><button onclick="eliminarEmpleado(<?= $id ?>, this)">Eliminar</button></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <br>
    <a href="empleados_alta.php" class="boton">Crear nuevo registro</a>
</div>

<script src="./javascript/elimina.js"></script>

</body>
</html>

