
//cargar foto

const $seleccionArchivos = document.querySelector("#inputImage"),
  $imagenPrevisualizacion = document.querySelector("#imagenPrevisualizacion");

// Escuchar cuando cambie
$seleccionArchivos.addEventListener("change", () => {
  // Los archivos seleccionados, pueden ser muchos o uno
  const archivos = $seleccionArchivos.files;
  // Si no hay archivos salimos de la función y quitamos la imagen
  if (!archivos || !archivos.length) {
    $imagenPrevisualizacion.src = "";
    return;
  }
  // Ahora tomamos el primer archivo, el cual vamos a previsualizar
  const primerArchivo = archivos[0];
  // Lo convertimos a un objeto de tipo objectURL
  const objectURL = URL.createObjectURL(primerArchivo);
  // Y a la fuente de la imagen le ponemos el objectURL
  $imagenPrevisualizacion.src = objectURL;
});



function validar() {
  let usu = $("#usu").val()
  let nombreInstruemento = $("#nombreInstruemento").val()
  let idMarca = $("#idMarca").val()
  let idCategoria = $("#idCategoria").val()
  let foto = $('#inputImage')[0].files[0];
  let urlFoto = $("#urlFoto").val();
  let baccion = $("#baccion").val()
  let opcion = "registro"

  let datos = new FormData();
  datos.append('usu', usu);
  datos.append('nombreInstruemento', nombreInstruemento);
  datos.append('idMarca', idMarca);
  datos.append('idCategoria', idCategoria);
  datos.append('baccion', baccion);
  datos.append('foto', foto);
  datos.append('urlFoto', urlFoto);
  datos.append('opcion', opcion);

  $.ajax({
    data: datos,
    url: "../controladores/DAOInstrumento.php",
    method: "POST",
    dataType: "JSON",
    processData: false,
    contentType: false,
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("ERROR", response[1], "error");
      } else {
        mostrarMensaje("Guardado", response[1], "success", "../view/tablaInstrumento.php", 800);
      }
    }

  });
}
function bajaEstado(idInstrumento) {
  var parametros = {
    usu: $("#usu").val(),
    baccion: idInstrumento,
    estadoActual: 'ACTIVO',
    opcion: "estado",
  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAOInstrumento.php",
    type: "post",
    dataType: "json",
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("System!", response[1], "error");
      } else {
        mostrarMensaje("Guardado", response[1], "success", "../view/tablaInstrumento.php", 800);
      }
    },
  });
}
function altaEstado(idInstrumento) {
  var parametros = {
    usu: $("#usu").val(),
    baccion: idInstrumento,
    estadoActual: 'INACTIVO',
    opcion: "estado",

  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAOInstrumento.php",
    type: "post",
    dataType: "json",
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("System!", response[1], "error");
      } else {
        mostrarMensaje("Guardado", response[1], "success", "../view/tablaInstrumento.php", 800);
      }
    },
  });
}
function eliminar(idInstrumento) {
  var parametros = {
    baccion:idInstrumento,
    opcion: "eliminar",
  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAOInstrumento.php",
    type: "post",
    dataType: "json",
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("System!", response[1], "error");
      } else {
        
        mostrarMensaje("Guardado", response[1], "success","../view/tablaInstrumento.php",800);
          
        
      }
    },
  });
}




function confirmacionDelete(idInstrumento,nombre) {
  Swal.fire({
    title: 'Estas seguro de eliminar a '+nombre,
    text: "¡No volveras a ver este instrumento!",
    icon: 'error',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    cancelButtonText: 'Cancelar',
    confirmButtonText: 'Si, borralo'
  }).then((result) => {
    if (result.isConfirmed) {
      eliminar(idInstrumento);
    }
  })

};





///alerta
function mostrarMensaje(titulo, texto, tipo, pagina, tiempo) {
  Swal.fire(titulo, texto, tipo);
  if (tipo != "error") //success, error, info
      setTimeout("location.href='" + pagina + "'", tiempo);
}

