<?php
session_start();

if (!isset($_SESSION['id_empleado'])) {
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Empleado</title>

    <link rel="stylesheet" href="./Estilos/styles_alta.css">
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
  
    <div class="form-container">
        <h2>Formulario de Empleado</h2>
        <form name="form1" enctype="multipart/form-data" method="post" id="form1">
            <input type="text" name="nombre" id="nombre" placeholder="Escribe tu nombre" class="evaluar" /><br>
            <input type="text" name="apellidos" id="apellidos" placeholder="Escribe tus apellidos" class="evaluar"/><br>
            <input type="text" name="correo" id="correo" placeholder="Escribe tu correo" class="evaluar"/><br>
            <div class="ventana" id="ventana"><h2 id="err"></h2></div>
            <input type="text" name="pass" id="pass" placeholder="Escribe tu contraseña" class="evaluar"/><br>
            <select name="rol" id="rol" class="evaluar">
                <option value="0">Selecciona</option>
                <option value="1">Gerente</option>
                <option value="2">Ejecutivo</option>
            </select>
            <br>
            <input type="file" id="fileIn" name="archivo" class="evaluar"><br><br>
            <input return false; type="submit" value="Enviar datos" id="mandarForm" />
            <div id="ventana2" class="ventana2"></div>
            <br><br>
            <a class="boton-regresar" href="empleados_lista.php">← Regresar al Listado</a>
        </form>
        </div>
    </div>
    
    <script src="./javascript/alta.js"></script>
</body>

</html>
