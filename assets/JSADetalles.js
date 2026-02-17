function mantenimiento(id) {
  var parametros = {
    baccionE: id,
    estadoActual: 'ACTIVO',
    opcion: "mantenimiento",

  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAODetalles.php",
    type: "post",
    dataType: "json",
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("System!", response[1], "error");
      } else {
        mostrarMensaje("Guardado", response[1], "success", "../view/inventario.php", 800);
      }
    },
  });
}



