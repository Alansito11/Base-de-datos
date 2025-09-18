$("#guardar").click(function () {
    var nombre    = $("input[name='nombre']").val();
    var codigo = $("input[name='codigo']").val();
    var descripcion    = $("input[name='descripcion']").val();
    var stock      = $("input[name='stock']").val();
    var costo       = $("input[name='costo']").val();
    var archivo   = $("input[name='archivo']")[0].files[0];
    var id        = $("input[name='id']").val();
    var msg_error = $("#msg_error");
    var correo_msg = $("#correo_msg");

    if (nombre === "" || codigo === "" || descripcion === "" || costo === "0" || stock === "") {
        msg_error.html("Faltan campos por llenar");
        setTimeout(() => msg_error.html(""), 5000);
        return;
    }

    let formData = new FormData();
    formData.append("id", id);
    formData.append("nombre", nombre);
    formData.append("codigo", codigo);
    formData.append("descripcion", descripcion);
    formData.append("stock", stock);
    formData.append("costo", costo);
    if (archivo) formData.append("archivo", archivo);

    $.ajax({
        url: "productos_actualiza.php",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function (res) {
            if (res.trim() === "OK") {
                window.location.href = "productos_lista.php";
            } else {
                correo_msg.html(res);
                setTimeout(() => correo_msg.html(""), 5000);
            }
        }
    });
});