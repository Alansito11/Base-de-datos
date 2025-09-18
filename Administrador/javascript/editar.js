$("#guardar").click(function () {
    let nombre    = $("input[name='nombre']").val();
    let apellidos = $("input[name='apellidos']").val();
    let correo    = $("input[name='correo']").val();
    let pass      = $("input[name='pass']").val();
    let rol       = $("select[name='rol']").val();
    let archivo   = $("input[name='archivo']")[0].files[0];
    let id        = $("input[name='id']").val();
    let msg_error = $("#msg_error");
    let correo_msg = $("#correo_msg");

    if (nombre === "" || apellidos === "" || correo === "" || rol === "0") {
        msg_error.html("Faltan campos por llenar");
        setTimeout(() => msg_error.html(""), 5000);
        return;
    }

    let formData = new FormData();
    formData.append("id", id);
    formData.append("nombre", nombre);
    formData.append("apellidos", apellidos);
    formData.append("correo", correo);
    formData.append("pass", pass);
    formData.append("rol", rol);
    if (archivo) formData.append("archivo", archivo);

    $.ajax({
        url: "empleados_actualiza.php",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function (res) {
            if (res.trim() === "OK") {
                window.location.href = "empleados_lista.php";
            } else {
                correo_msg.html(res);
                setTimeout(() => correo_msg.html(""), 5000);
            }
        }
    });
});
