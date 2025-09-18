<div class="sidebar">
    <h2>Menú</h2>
    <a href="bienvenido.php">Inicio</a>
    <a href="empleados_lista.php">Empleados</a>
    <a href="productos_lista.php">Productos</a>
    <a href="promociones_lista.php">Promociones</a>
    <a href="#">Pedidos</a>
    <div class="usuario">
        Bienvenido <?php echo $_SESSION['nombre_empleado']; ?>
    </div>
    <a href="logout.php" class="cerrar-sesion">Cerrar Sesión</a>
</div>
