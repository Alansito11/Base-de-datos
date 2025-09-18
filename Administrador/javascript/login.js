$(document).ready(function () {
    $("#btnLogin").click(function () {
        let correo = $("#correo").val().trim();
        let pass = $("#pass").val().trim();

        if (correo === "" || pass === "") {
            $("#mensaje").text("Todos los campos son obligatorios.");
            setTimeout(() => $("#mensaje").text(""), 5000);
            return;
        }

        $.ajax({
            url: 'Administrador/valida_usuario.php',
            method: "POST",
            data: { correo: correo, pass: pass },
            success: function (respuesta) {
                if (respuesta == "1") {
                    window.location.href = "./Administrador/bienvenido.php";
                } else {
                    $("#mensaje").text("Usuario o contraseña incorrectos.");
                    setTimeout(() => $("#mensaje").text(""), 5000);
                }
            }
        });
    });
});
