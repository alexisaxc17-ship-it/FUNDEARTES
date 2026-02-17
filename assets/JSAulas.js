//funciones de Aulas

function validarAula() {
    var parametros = {
        usu: $("#usu").val(),
        nombreAula: $("#nombreAula").val(),
        capacidadAula: $("#capacidadAula").val(),
        baccionAula: $("#baccionAula").val(),
        opcion: "registro",
    };

    $.ajax({
        data: parametros,
        url: "../controladores/DAOAulas.php",
        type: "post",
        dataType: "json",
        success: function(response) {
            if (response[0] == "NO") {
                mostrarMensaje("Error!", response[1], "error");
            } else {

                mostrarMensaje("Guardado", response[1], "success", "../view/registroAula.php", 800);


            }
        },
    });
}

function eliminarAula(idAula) {
    var parametros = {
        usu: $("#usu").val(),
        baccionAula: idAula,
        opcion: "eliminarAula",
    };
    $.ajax({
        data: parametros,
        url: "../controladores/DAOAulas.php",
        type: "post",
        dataType: "json",
        success: function(response) {
            console.log(response);

            if (response[0] == "NO") {
                mostrarMensajeEliminar("Error!", response[1], "error");
            } else if (response[0] == "SI") {

                mostrarMensaje("Eliminado", response[1], "success", "../view/registroAula.php", 800);


            }
        }
    });
}


function altaAula(idAula) {
    var parametros = {
        usu: $("#usu").val(),
        baccionAula: idAula,
        opcion: "altaAula",
    };

    $.ajax({
        data: parametros,
        url: "../controladores/DAOAulas.php",
        type: "post",
        dataType: "json",
        success: function(response) {
            if (response[0] == "NO") {
                mostrarMensaje("Error!", response[1], "error");
            } else {

                mostrarMensaje("Guardado", response[1], "success", "../view/registroAula.php", 800);


            }
        },
    });
}

function bajaAula(idAula) {
    var parametros = {
        usu: $("#usu").val(),
        baccionAula: idAula,
        opcion: "bajaAula",
    };

    $.ajax({
        data: parametros,
        url: "../controladores/DAOAulas.php",
        type: "post",
        dataType: "json",
        success: function(response) {
            if (response[0] == "NO") {
                mostrarMensaje("Error!", response[1], "error");
            } else {

                mostrarMensaje("Guardado", response[1], "success", "../view/registroAula.php", 800);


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
        title: 'Estás seguro de eliminar el aula ' + nombre,
        text: "No volverás a ver este registro",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'SI, BÓRRALO',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            eliminarAula(id);
        }
    })

}