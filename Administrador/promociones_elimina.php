<?php
// empleados_elimina.php
require "Funciones/conecta.php";
$con = conecta();

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;

if ($id > 0) {
    $sql = "UPDATE promociones SET eliminado = 1 WHERE id = $id";
    $res = $con->query($sql);

    if ($res) {
        echo "success";
    } else {
        echo "fail";
    }
} else {
    echo "invalid";
}
?>