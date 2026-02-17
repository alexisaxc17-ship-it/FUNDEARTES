//funciones de Categoria

function validarCategoria() {




  var parametros = {

    usu: $("#usu").val(),

    nombreCategoria: $("#nombreCategoria").val(),
    baccionCategoria: $("#baccionCategoria").val(),
    opcion: "registro",
  };




  $.ajax({
    data: parametros,
    url: "../controladores/DAOCategoria.php",
    type: "post",
    dataType: "json",
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("ERROR", response[1], "error");
      } else {

        mostrarMensaje("Guardado", response[1], "success", "../view/tablaComplementosInstrumentos.php", 800);


      }
    },
  });
}







function eliminarCategoria(idCategoria) {
  var parametros = {
    baccionCategoria: idCategoria,
    opcion: "eliminarCategoria",
  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAOCategoria.php",
    type: "post",
    dataType: "json",
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("System!", response[1], "error");
      } else {

        mostrarMensaje("Guardado", response[1], "success", "../view/tablaComplementosInstrumentos.php", 800);


      }
    },
  });
}



function confirmacionDelete(idCategoria,nombre) {
  Swal.fire({
    title: 'Estas seguro de eliminar a '+nombre,
    text: "No volveras a ver este registro",
    icon: 'error',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    cancelButtonText: 'Cancelar',
    confirmButtonText: 'SI, BORRALO'
  }).then((result) => {
    if (result.isConfirmed) {
      eliminarCategoria(idCategoria);
    }
  })

};
function altaCategoria(idCategoria) {
  var parametros = {
    
    usu: $("#usu").val(),
    baccionCategoria: idCategoria,
    opcion: "altaCategoria",
  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAOCategoria.php",
    type: "post",
    dataType: "json",
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("System!", response[1], "error");
      } else {

        mostrarMensaje("Guardado", response[1], "success", "../view/tablaComplementosInstrumentos.php", 800);


      }
    },
  });
}
function bajaCategoria(idCategoria) {
  var parametros = {
    
    usu: $("#usu").val(),
    baccionCategoria: idCategoria,
    opcion: "bajaCategoria",
  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAOCategoria.php",
    type: "post",
    dataType: "json",
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("System!", response[1], "error");
      } else {

        mostrarMensaje("Guardado", response[1], "success", "../view/tablaComplementosInstrumentos.php", 800);


      }
    },
  });
}





//funciones de marca
function validar() {
  var parametros = {
    
    usu: $("#usu").val(),
    nombre: $("#nombreMarca").val(),
    baccion: $("#baccion").val(),
    opcion: "registro",
  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAOMarcas.php",
    type: "post",
    dataType: "json",
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("System!", response[1], "error");
      } else {

        mostrarMensaje("Guardado", response[1], "success", "../view/tablaComplementosInstrumentos.php", 800);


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
    url: "../controladores/DAOMarcas.php",
    type: "post",
    dataType: "json",
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("System!", response[1], "error");
      } else {

        mostrarMensaje("Guardado", response[1], "success", "../view/tablaComplementosInstrumentos.php", 800);


      }
    },
  });
}




function confirmacionDelete1(id,nombre) {
  Swal.fire({
    title: 'Estas seguro de eliminar a '+nombre,
    text: "No volveras a ver este registro",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    cancelButtonText: 'Cancelar',
    confirmButtonText: 'SI, BORRALO'
  }).then((result) => {
    if (result.isConfirmed) {
      eliminar(id);
    }
  })

};

function bajaMarca(id) {
  
  var parametros = {
    
    usu: $("#usu").val(),
    baccion: id,
    opcion: "bajaMarca",
  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAOMarcas.php",
    type: "post",
    dataType: "json",
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("System!", response[1], "error");
      } else {

        mostrarMensaje("Guardado", response[1], "success", "../view/tablaComplementosInstrumentos.php", 800);


      }
    },
  });
}
function altaMarca(id) {
  var parametros = {
    
    usu: $("#usu").val(),
    baccion: id,
    opcion: "altaMarca",
  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAOMarcas.php",
    type: "post",
    dataType: "json",
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("System!", response[1], "error");
      } else {

        mostrarMensaje("Guardado", response[1], "success", "../view/tablaComplementosInstrumentos.php", 800);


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