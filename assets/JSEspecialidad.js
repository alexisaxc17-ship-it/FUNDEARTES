


// funciones para empleado
function validar() {

  let usu = $("#usu").val()
  let nombre = $("#nombreEspecialidad").val()
  let baccion= $("#baccion").val()
  let opcion = "registro"

  let datos = new FormData();

  datos.append('usu', usu);
  datos.append('nombre', nombre);
  datos.append('baccion', baccion);

  datos.append('opcion', opcion);


  // nombre no permitan numeros
  if (nombre == "") {
    mostrarMensaje("Campos Vacios", "Nombres", "error", "", 400);
    document.getElementById("nombreEspecialidad").focus();
    document.getElementById("nombreEspecialidad").style.border = "1px solid red";

  } else if (testText($("#nombreEspecialidad").val()) == false) {
    mostrarMensaje("Nombre", "Campo Incorrecto", "error", "", 800);
    document.getElementById("nombreEspecialidad").style.border = "1px solid red";
  } else  {
    $.ajax({
      data: datos,
      url: "../controladores/DAOEspecialidad.php",
      method: "POST",
      dataType: "JSON",
      processData: false,
      contentType: false,
      success: function (response) {
        console.log(response)
        if (response[0] == "NO") {
          mostrarMensaje("System!", response[1], "error");
        } else {
          mostrarMensaje("Guardado", response[1], "success", "../view/registroEspecialidad.php", 800);
        }
      }

    });

  }
}

function testText(txtString) {
    var stringText = new RegExp(/^[a-zA-ZÑñÁáÉéÍíÓóÚúÜü\s]+$/);
    if (stringText.test(txtString)) {
      return true;
    } else {
      return false;
    }
  }


function bajaEstado(id) {
  var parametros = {
    usu: $("#usu").val(),
    baccionE: id,
    estadoActual: 'ACTIVO',
    opcion: "estado",
  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAOEspecialidad.php",
    type: "post",
    dataType: "json",
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("System!", response[1], "error");
      } else {
        mostrarMensaje("Guardado", response[1], "success", "../view/registroEspecialidad.php", 800);
      }
    },
  });
}

function altaEstado(id) {
  var parametros = {
    usu: $("#usu").val(),
    baccionE: id,
    estadoActual: 'INACTIVO',
    opcion: "estado",

  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAOEspecialidad.php",
    type: "post",
    dataType: "json",
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("System!", response[1], "error");
      } else {
        mostrarMensaje("Guardado", response[1], "success", "../view/registroEspecialidad.php", 800);
      }
    },
  });
}

function eliminar(id) {
  var parametros = {
    baccion: id,
    opcion: "eliminar",
  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAOEspecialidad.php",
    type: "post",
    dataType: "json",
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("System!", response[1], "error");
      } else {
        mostrarMensaje("Eliminado", response[1], "success", "", 800);
      }
    },
  });
}



function confirmacionDelete(id, nombre) {
  Swal.fire({
    title: 'Estas seguro de eliminar ' + nombre,
    text: "No volveras a ver este registro",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'SI, BORRALO',
    cancelButtonText: 'Cancelar'
  }).then((result) => {
    if (result.isConfirmed) {
      eliminar(id);
    }
  })

};
///alerta
function mostrarMensaje(titulo, texto, tipo, pagina, tiempo) {
  Swal.fire(titulo, texto, tipo);
  if (tipo != "error") //success, error, info
    setTimeout("location.href='" + pagina + "'", tiempo);
}


