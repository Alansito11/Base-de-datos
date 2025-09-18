<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="./Administrador/Estilos/style_video.css">
    <link rel="stylesheet" href="./Administrador/Estilos/styles_login.css">
    <script src="./Administrador/javascript/jquery-3.3.1.min.js"></script>
    
</head>
<body>
<!-- Video de fondo -->
  <video id="video-fondo" autoplay muted loop>
    <source src="./Administrador/visuales/fondo_page.mp4" type="video/mp4">
  </video>

<div class="form-login">
    <h2>Iniciar sesión</h2>
    <form id="formLogin">
        <input type="text" id="correo" placeholder="Correo electrónico" name="correo" />
        <input type="password" id="pass" placeholder="Contraseña" name="pass" />
        <button type="button" class="boton-login" id="btnLogin">Entrar</button>
        <div id="mensaje"></div>
    </form>
</div>

<script src="./Administrador/javascript/login.js"></script>

</body>
</html>
