function validarRol() {
    var parametros = {

        usu: $("#usu").val(),
        NombreRol: $("#NombreRol").val(),
        Nivel: $("#Nivel").val(),
        baccionRol: $("#baccionRol").val(),
        opcion: "registro",
    };

    $.ajax({
        data: parametros,
        url: "../controladores/DAORoles.php",
        type: "post",
        dataType: "json",
        success: function(response) {
            if (response[0] == "NO") {
                mostrarMensaje("Error!", response[1], "error");
            } else {

              mostrarMensaje("Guardado", response[1], "success", "../view/registroRol.php", 800);


            }
        },
    });
}

function eliminarRol(idRol) {
    var parametros = {
        usu: $("#usu").val(),
        baccionRol: idRol,
        opcion: "eliminarRol",
    };

    Swal.fire({
        title: 'Eliminar?',
        text: "Estas seguro que deseas eliminar el registro? ",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Si, Eliminar',
        cancelButtontext: 'No,S!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                data: parametros,
                url: "../controladores/DAORoles.php",
                type: "post",
                dataType: "json",
                success: function(response) {
                    console.log(response);

                    if (response[0] == "NO") {
                        mostrarMensajeEliminar("Error!", response[1], "error");
                    } else if (response[0] == "SI") {

                        mostrarMensaje("Eliminado", response[1], "success", "../view/registroRol.php", 800);


                    }
                },
            });
        }
    })



}


function altaRol(idRol) {
    var parametros = {
        usu: $("#usu").val(),
        baccionRol: idRol,
        opcion: "altaRol",
    };

    $.ajax({
        data: parametros,
        url: "../controladores/DAORoles.php",
        type: "post",
        dataType: "json",
        success: function(response) {
            if (response[0] == "NO") {
                mostrarMensaje("Error!", response[1], "error");
            } else {

                mostrarMensaje("Guardado", response[1], "success", "../view/registroRol.php", 800);


            }
        },
    });
}

function bajaRol(idRol) {
    var parametros = {
        usu: $("#usu").val(),

        baccionRol: idRol,
        opcion: "bajaRol",
    };

    $.ajax({
        data: parametros,
        url: "../controladores/DAORoles.php",
        type: "post",
        dataType: "json",
        success: function(response) {
            if (response[0] == "NO") {
                mostrarMensaje("Error!", response[1], "error");
            } else {

                mostrarMensaje("Guardado", response[1], "success", "../view/registroRol.php", 800);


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

function mostrarMensajeEliminar() {
    Swal.fire({
        title: 'Estas seguro Eliminar?',
        text: " ",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Si!, No!'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire(
                'Deleted!',
                'Your file has been deleted.',
                'success'
            )
  }
})
}