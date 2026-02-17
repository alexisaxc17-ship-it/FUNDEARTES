function validarHorarios() {
    var parametros = {
        usu: $("#usu").val(),
        baccion: $("#baccion").val(),
        diaHorario: $("#diaHorario").val(),
        horaInicio: $("#horaInicio").val(),
        horaFin: $("#horaFin").val(),
        idAsignatura: $("#idAsignatura").val(),
        idAula: $("#idAula").val(),
        idEmpleado: $("#idEmpleado").val(),
        opcion: "registro",
    };

    $.ajax({
        data: parametros,
        url: "../controladores/DAOHorarios.php",
        type: "post",
        dataType: "json",
        success: function(response) {
            if (response[0] == "NO") {
                mostrarMensaje("Error!", response[1], "error");
            } else {
                mostrarMensaje("Guardado", response[1], "success", "../view/registroHorario.php", 800);


            }
        },
    });
}


function bajaHorario(idHorario) {
    var parametros = {
        usu: $("#usu").val(),
        baccion: idHorario,
        estadoActual: 'ACTIVO',
        opcion: "bajaHorario",
    };

    $.ajax({
        data: parametros,
        url: "../controladores/DAOHorarios.php",
        type: "post",
        dataType: "json",
        success: function(response) {
            if (response[0] == "NO") {
                mostrarMensaje("System!", response[1], "error");
            } else {
                mostrarMensaje("Guardado", response[1], "success", "../view/registroHorario.php", 800);
            }
        },
    });
}

function altaHorario(idHorario) {
    var parametros = {        
        usu: $("#usu").val(),
        baccion: idHorario,
        estadoActual: 'INACTIVO',
        opcion: "altaHorario",

    };

    $.ajax({
        data: parametros,
        url: "../controladores/DAOHorarios.php",
        type: "post",
        dataType: "json",
        success: function(response) {
            if (response[0] == "NO") {
                mostrarMensaje("System!", response[1], "error");
            } else {
                mostrarMensaje("Guardado", response[1], "success", "../view/registroHorario.php", 800);
            }
        },
    });
}

function eliminar(idHorario) {
    var parametros = {
        baccion: idHorario,
        opcion: "eliminarHorario",
    };

    $.ajax({
        data: parametros,
        url: "../controladores/DAOHorarios.php",
        type: "post",
        dataType: "json",
        success: function(response) {
            if (response[0] == "NO") {
                mostrarMensaje("System!", response[1], "error");
            } else {

                mostrarMensaje("Guardado", response[1], "success", "../view/registroHorario.php", 800);


            }
        },
    });
}




function confirmacionDelete(idHorario, nombre) {
    Swal.fire({
        title: 'Estas seguro de eliminar a ' + nombre,
        text: "¡No volveras a ver este horario!",
        icon: 'error',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        cancelButtonText: 'Cancelar',
        confirmButtonText: 'Si, borralo'
    }).then((result) => {
        if (result.isConfirmed) {
            eliminar(idHorario);
        }
    })

};





///alerta
function mostrarMensaje(titulo, texto, tipo, pagina, tiempo) {
    Swal.fire(titulo, texto, tipo);
    if (tipo != "error") //success, error, info
        setTimeout("location.href='" + pagina + "'", tiempo);
}