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
$sql = "SELECT * FROM productos WHERE id = $id";
$res = $con->query($sql);
$row = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Edición de productos</title>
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
    <h2>Edición de productos</h2>
    <form id="formEdit" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $id ?>">

        <input type="text" name="nombre" placeholder="Nombre" class="input" value="<?= $row['nombre'] ?>"><br>

        <input type="text" name="codigo" id="codigo" placeholder="Codigo" class="input" value="<?= $row['codigo'] ?>"><br>
        <div id="correo_msg"></div>
        
        <input type="text" name="descripcion" placeholder="Descripcion" class="input" value="<?= $row['descripcion'] ?>">

        <input type="text" name="costo" placeholder="Costo" class="input" value="<?= $row['costo'] ?>"><br>

        <input type="text" name="stock" placeholder="Stock" class="input" value="<?= $row['stock'] ?>"><br>

        <input type="file" name="archivo"><br><br>

        <button type="button" id="guardar">Guardar</button>
        <div id="msg_error"></div><br>

        <a class="boton-regresar" href="productos_lista.php">← Regresar al Listado</a>
    </form>
</div>
    <script src="./javascript/editarp.js"></script>
</body>
</html>