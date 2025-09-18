<?php
session_start();

if (!isset($_SESSION['id_empleado'])) {
    header("Location: ../index.php");
    exit;
}
$id = $_GET['id'];
require "Funciones/conecta.php";
$con = conecta();

$id = $_REQUEST['id'];
$sql = "SELECT * FROM empleados WHERE id = $id";
$res = $con->query($sql);
$row = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Edición de empleados</title>
    <script src="./javascript/jquery-3.3.1.min.js"></script>
    <link rel="stylesheet" href="Estilos/styles_edita.css">
    <link rel="stylesheet" href="Estilos/style_video.css">
    <link rel="stylesheet" href="Estilos/styles_menu.css">
</head>
<body>
    <?php include 'menu.php'; ?>
    <!-- Video de fondo -->
  <video id="video-fondo" autoplay muted loop>
    <source src="./visuales/fondo_page.mp4" type="video/mp4">
  </video>

  <div class="form-container">
    <h2>Edición de empleados</h2>
    <form id="formEdit" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $id ?>">

        <input type="text" name="nombre" placeholder="Nombre" class="input" value="<?= $row['nombre'] ?>"><br>
        <input type="text" name="apellidos" placeholder="Apellidos" class="input" value="<?= $row['apellidos'] ?>"><br>

        <input type="email" name="correo" id="correo" placeholder="Correo" class="input" value="<?= $row['correo'] ?>">
        <div id="correo_msg"></div><br>

        <input type="password" name="pass" placeholder="Contraseña (opcional)"><br>

        <select name="rol">
            <option value="0">Selecciona un rol</option>
            <option value="1" <?= $row['rol'] == 1 ? 'selected' : '' ?>>Administrador</option>
            <option value="2" <?= $row['rol'] == 2 ? 'selected' : '' ?>>Empleado</option>
        </select><br>

        <input type="file" name="archivo"><br><br>

        <button type="button" id="guardar">Guardar</button>
        <div id="msg_error"></div><br>

        <a class="boton-regresar" href="empleados_lista.php">← Regresar al Listado</a>
    </form>
</div>
    <script src="./javascript/editar.js"></script>
</body>
</html>
