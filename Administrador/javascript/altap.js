// Variables
const $miForm = $("#form1");
const $resultado = $("#resultado");
const $mandarForm = $("#mandarForm");
const $ventana = $("#ventana");

// Funciones
const validar = function () {
    var codigo = $("form[name='form1'] input[name='codigo']").val();
    var descripcion = $("form[name='form1'] input[name='descripcion']").val();
    var costo = $("form[name='form1'] input[name='costo']").val();
    var nombre = $("form[name='form1'] input[name='nombre']").val();
    var stock = $("form[name='form1'] input[name='stock']").val();
    var archivo = $("form[name='form1'] input[name='archivo']").val();
    const $ven2 = $("#ventana2");

    if (costo === "" || codigo === "" || stock === "" || nombre === "" || descripcion === "" || archivo === "") {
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
    formData.append("codigo", datos.eq(1).val());
    formData.append("descripcion", datos.eq(2).val());
    formData.append("costo", datos.eq(3).val());
    formData.append("stock", datos.eq(4).val());
    formData.append("archivo", file);

    $.ajax({
        url: doc,
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function (mensaje) {
            const $err = $("#err");
        
            if (mensaje === "Error: El codigo ya está registrado.") {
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
    window.location.href = "./productos_lista.php";
}

// Eventos
$miForm.on("submit", function (e) {
    e.preventDefault();
});

$mandarForm.on("click", function () {
    var val = validar();
    if (val) {
        ajax_post("productos_salva.php");
    }
});


$(document).ready(function () {
    const $codigo = $("#codigo");
    $codigo.on("blur", function () {
        $.ajax({
            url: "productos_valida_codigo.php",
            type: "POST",
            data: { codigo: $codigo.val() },
            success: function (mensaje) {
                const $err = $("#err");
                if (mensaje === "Error: El codigo ya está registrado.") {
                    $err.text(`Error: El codigo: ${$codigo.val()} ya está registrado.`);
                    setTimeout(function () {
                        $err.text("");
                    }, 5000);
                }
            }
        });
    });
});