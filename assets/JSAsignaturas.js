//funciones de Asignaturas

function validarAsignatura() {
    var parametros = {
        usu: $("#usu").val(),
        nombreAsignatura: $("#nombreAsignatura").val(),
        baccionAsignatura: $("#baccionAsignatura").val(),
        opcion: "registro",
    };

    $.ajax({
        data: parametros,
        url: "../controladores/DAOAsignaturas.php",
        type: "post",
        dataType: "json",
        success: function(response) {
            if (response[0] == "NO") {
                mostrarMensaje("Error!", response[1], "error");
            } else {

                mostrarMensaje("Guardado", response[1], "success", "../view/registroAsignatura.php", 800);


            }
        },
    });
}

function eliminarAsignatura(idAsignatura) {
    var parametros = {

        baccionAsignatura: idAsignatura,
        opcion: "eliminarAsignatura",
    };
    $.ajax({
        data: parametros,
        url: "../controladores/DAOAsignaturas.php",
        type: "post",
        dataType: "json",
        success: function(response) {
            console.log(response);

            if (response[0] == "NO") {
                mostrarMensajeEliminar("Error!", response[1], "error");
            } else if (response[0] == "SI") {

                mostrarMensaje("Eliminado", response[1], "success", "../view/registroAsignatura.php", 800);


            }
        }
    });
}


function altaAsignatura(idAsignatura) {
    var parametros = {
        usu: $("#usu").val(),
        baccionAsignatura: idAsignatura,
        opcion: "altaAsignatura",
    };

    $.ajax({
        data: parametros,
        url: "../controladores/DAOAsignaturas.php",
        type: "post",
        dataType: "json",
        success: function(response) {
            if (response[0] == "NO") {
                mostrarMensaje("Error!", response[1], "error");
            } else {

                mostrarMensaje("Guardado", response[1], "success", "../view/registroAsignatura.php", 800);


            }
        },
    });
}

function bajaAsignatura(idAsignatura) {
    var parametros = {
        usu: $("#usu").val(),
        baccionAsignatura: idAsignatura,
        opcion: "bajaAsignatura",
    };

    $.ajax({
        data: parametros,
        url: "../controladores/DAOAsignaturas.php",
        type: "post",
        dataType: "json",
        success: function(response) {
            if (response[0] == "NO") {
                mostrarMensaje("Error!", response[1], "error");
            } else {

                mostrarMensaje("Guardado", response[1], "success", "../view/registroAsignatura.php", 800);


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
        title: 'Estás seguro de eliminar la asignatura ' + nombre,
        text: "No volverás a ver este registro",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'SI, BÓRRALO',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            eliminarAsignatura(id);
        }
    })

}