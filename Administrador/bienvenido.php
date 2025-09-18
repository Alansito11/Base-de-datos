<?php
session_start();

if (!isset($_SESSION['id_empleado'])) {
    header("Location: ../index.php");
    exit;
}

$nombre = $_SESSION['nombre_empleado'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido</title>
    <link rel="stylesheet" href="Estilos/styles_menu.css">
    <link rel="stylesheet" href="Estilos/style_bienvenido.css">
    <link rel="stylesheet" href="Estilos/style_video.css">
    <style>
        .contenido {
            margin-left: 240px; /* espacio para el sidebar */
            padding: 20px;
        }
    </style>
</head>
<body>
    <!-- Video de fondo -->
<video id="video-fondo" autoplay muted loop>
    <source src="./visuales/fondo_page.mp4" type="video/mp4">
</video>
    <?php include 'menu.php'; ?>

    <div class="contenido">
        <h1>Hola, <?php echo htmlspecialchars($nombre); ?>, bienvenido al sistema</h1>
        <br>
        <p>Puedes navegar usando el menú lateral.</p>
    </div>
</body>
</html>