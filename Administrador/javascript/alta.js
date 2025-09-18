// Variables
const $miForm = $("#form1");
const $resultado = $("#resultado");
const $mandarForm = $("#mandarForm");
const $ventana = $("#ventana");

// Funciones
const validar = function () {
    var correo = $("form[name='form1'] input[name='correo']").val();
    var pass = $("form[name='form1'] input[name='pass']").val();
    var rol = $("form[name='form1'] select[name='rol']").val();
    var nombre = $("form[name='form1'] input[name='nombre']").val();
    var apellidos = $("form[name='form1'] input[name='apellidos']").val();
    var archivo = $("form[name='form1'] input[name='archivo']").val();
    const $ven2 = $("#ventana2");

    if (correo === "" || pass === "" || rol === "0" || nombre === "" || apellidos === "" || archivo === "") {
        $ven2.html("<h2>Error: Faltan campos por llenar</h2>");
        setTimeout(() => {
            $ven2.html("");
        }, 5000);
        return false;
    } else {
        return true;
    }
};

// AJAX POST usando jQuery
function ajax_post(doc) {
    let datos = $(".evaluar");
    let file = $("#fileIn")[0].files[0];

    let formData = new FormData();
    formData.append("nombre", datos.eq(0).val());
    formData.append("apellidos", datos.eq(1).val());
    formData.append("correo", datos.eq(2).val());
    formData.append("pass", datos.eq(3).val());
    formData.append("rol", datos.eq(4).val());
    formData.append("archivo", file);

    $.ajax({
        url: doc,
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function (mensaje) {
            const $err = $("#err");
        
            if (mensaje === "Error: El correo ya está registrado.") {
                $err.text(mensaje);
                setTimeout(() => {
                    $err.text("");
                }, 5000);
            } else {
                redirigir();
            }
        }
    });
}

// Redirigir al listado
function redirigir() {
    window.location.href = "./empleados_lista.php";
}

// Eventos
$miForm.on("submit", function (e) {
    e.preventDefault();
});

$mandarForm.on("click", function () {
    let val = validar();
    if (val) {
        ajax_post("empleados_salva.php");
    }
});


$(document).ready(function () {
    const $correo = $("#correo");

    $correo.on("blur", function () {
        $.ajax({
            url: "empleados_valida_correo.php",
            type: "POST",
            data: { correo: $correo.val() },
            success: function (mensaje) {
                const $err = $("#err");
                if (mensaje === "Error: El correo ya está registrado.") {
                    $err.text(`Error: El correo: ${$correo.val()} ya está registrado.`);
                    setTimeout(function () {
                        $err.text("");
                    }, 5000);
                }
            }
        });
    });
});


