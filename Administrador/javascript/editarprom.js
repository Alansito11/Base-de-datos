$("#guardar").click(function () {
    var nombre    = $("input[name='nombre']").val();
    var archivo   = $("input[name='archivo']")[0].files[0];
    var id        = $("input[name='id']").val();
    var msg_error = $("#msg_error");
    var correo_msg = $("#correo_msg");

    if (nombre === "") {
        msg_error.html("Faltan campos por llenar");
        setTimeout(() => msg_error.html(""), 5000);
        return;
    }

    let formData = new FormData();
    formData.append("id", id);
    formData.append("nombre", nombre);
    if (archivo) formData.append("archivo", archivo);

    $.ajax({
        url: "promociones_actualiza.php",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function (res) {
            if (res.trim() === "OK") {
                window.location.href = "promociones_lista.php";
            } else {
                correo_msg.html(res);
                setTimeout(() => correo_msg.html(""), 5000);
            }
        }
    });
});
