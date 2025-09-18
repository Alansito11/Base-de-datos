
function eliminarEmpleado(id, btn) {
    if (confirm("¿Estás seguro de que deseas eliminar este empleado?")) {
        $.ajax({
            url: "empleados_elimina.php",
            type: "POST",
            data: { id: id },
            success: function(response) {
                if (response.trim() === "success") {
                    $(btn).closest("tr").remove();
                    let text = document.getElementById("numUsers");
                    let num = parseInt(text.textContent, 10);
                    console.log(num);
                    text.textContent = num-1; 
                } else {
                    alert("Error al eliminar el empleado.");
                }
            },
            error: function() {
                alert("Error en la comunicación con el servidor.");
            }
        });
    }
}


function eliminarProducto(id, btn) {
    if (confirm("¿Estás seguro de que deseas eliminar este producto?")) {
        $.ajax({
            url: "productos_elimina.php",
            type: "POST",
            data: { id: id },
            success: function(response) {
                if (response.trim() === "success") {
                    $(btn).closest("tr").remove();
                    let text = document.getElementById("numUsers");
                    let num = parseInt(text.textContent, 10);
                    console.log(num);
                    text.textContent = num-1; 
                } else {
                    alert("Error al eliminar el producto.");
                }
            },
            error: function() {
                alert("Error en la comunicación con el servidor.");
            }
        });
    }
}


function eliminarPromocion(id, btn) {
    if (confirm("¿Estás seguro de que deseas eliminar esta promocion?")) {
        $.ajax({
            url: "promociones_elimina.php",
            type: "POST",
            data: { id: id },
            success: function(response) {
                if (response.trim() === "success") {
                    $(btn).closest("tr").remove();
                    let text = document.getElementById("numUsers");
                    let num = parseInt(text.textContent, 10);
                    console.log(num);
                    text.textContent = num-1; 
                } else {
                    alert("Error al eliminar la promocion.");
                }
            },
            error: function() {
                alert("Error en la comunicación con el servidor.");
            }
        });
    }
}