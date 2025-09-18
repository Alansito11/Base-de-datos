// Variables
const $miForm = $("#form1");
const $resultado = $("#resultado");
const $mandarForm = $("#mandarForm");
const $ventana = $("#ventana");

// Funciones
const validar = function () {
    var nombre = $("form[name='form1'] input[name='nombre']").val();
    var archivo = $("form[name='form1'] input[name='archivo']").val();
    const $ven2 = $("#ventana2");

    if (nombre === "" || archivo === "") {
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
    var datos = $(".evaluar");
    var file = $("#fileIn")[0].files[0];

    var formData = new FormData();
    formData.append("nombre", datos.eq(0).val());
    formData.append("archivo", file);

    $.ajax({
        url: doc,
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function (mensaje) {
            const $err = $("#err");
        
            if (mensaje === "Error: La promocion ya está registrada.") {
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
    window.location.href = "./promociones_lista.php";
}

// Eventos
$miForm.on("submit", function (e) {
    e.preventDefault();
});

$mandarForm.on("click", function () {
    var val = validar();
    if (val) {
        ajax_post("promociones_salva.php");
    }
});


$(document).ready(function () {
    const $nombre = $("#nombre");
    $nombre.on("blur", function () {
        $.ajax({
            url: "promociones_valida_nombre.php",
            type: "POST",
            data: { codigo: $nombre.val() },
            success: function (mensaje) {
                const $err = $("#err");
                if (mensaje === "Error: La promocion ya está registrada.") {
                    $err.text(`Error: La promocion ${$nombre.val()} ya está registrada.`);
                    setTimeout(function () {
                        $err.text("");
                    }, 5000);
                }
            }
        });
    });
});