//funciones de Cargo
window.addEventListener('beforeunload', function (event) {
    // Envía una solicitud al servidor para registrar la salida del usuario
    // Puedes utilizar AJAX para enviar datos al servidor.
    // Aquí asumo que hay una función llamada registrarSalida en tu servidor PHP.
    // Ajusta el código según tu estructura y necesidades.
    var xhr = new XMLHttpRequest();
    xhr.open('GET', '../controladores/salir.php', false);
    xhr.send();
  });
function validarCargo() {
    var parametros = {
        usu: $("#usu").val(),
        nombreCargo: $("#nombreCargo").val(),
        baccionCargo: $("#baccionCargo").val(),
        opcion: "registro",
    };

    $.ajax({
        data: parametros,
        url: "../controladores/DAOCargos.php",
        type: "post",
        dataType: "json",
        success: function(response) {
            if (response[0] == "NO") {
                mostrarMensaje("Error!", response[1], "error");
            } else {

                mostrarMensaje("Guardado", response[1], "success", "../view/registroCargo.php", 800);


            }
        },
    });
}

function eliminarCargo(idCargo) {
    var parametros = {

        baccionCargo: idCargo,
        opcion: "eliminarCargo",
    };
    $.ajax({
        data: parametros,
        url: "../controladores/DAOCargos.php",
        type: "post",
        dataType: "json",
        success: function(response) {
            console.log(response);

            if (response[0] == "NO") {
                mostrarMensajeEliminar("Error!", response[1], "error");
            } else if (response[0] == "SI") {

                mostrarMensaje("Eliminado", response[1], "success", "../view/registroCargo.php", 800);


            }
        }
    });
}


function altaCargo(idCargo) {
    var parametros = {
        usu: $("#usu").val(),
        baccionCargo: idCargo,
        opcion: "altaCargo",
    };

    $.ajax({
        data: parametros,
        url: "../controladores/DAOCargos.php",
        type: "post",
        dataType: "json",
        success: function(response) {
            if (response[0] == "NO") {
                mostrarMensaje("Error!", response[1], "error");
            } else {

                mostrarMensaje("Guardado", response[1], "success", "../view/registroCargo.php", 800);


            }
        },
    });
}

function bajaCargo(idCargo) {
    var parametros = {
        usu: $("#usu").val(),

        baccionCargo: idCargo,
        opcion: "bajaCargo",
    };

    $.ajax({
        data: parametros,
        url: "../controladores/DAOCargos.php",
        type: "post",
        dataType: "json",
        success: function(response) {
            if (response[0] == "NO") {
                mostrarMensaje("Error!", response[1], "error");
            } else {

                mostrarMensaje("Guardado", response[1], "success", "../view/registroCargo.php", 800);


            }
        },
    });
}


///alerta
function mostrarMensaje(titulo, texto, tipo, pagina, tiempo) {
    Swal.fire(titulo, texto, tipo);
    if (tipo != "error") //success, error, info
        setTimeout("location.href='" + pagina + "'", tiempo);
}

function confirmacionDelete(id, nombre) {
    Swal.fire({
        title: 'Estás seguro de eliminar al cargo ' + nombre,
        text: "No volverás a ver este registro",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'SI, BÓRRALO',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            eliminarCargo(id);
   }
})

}