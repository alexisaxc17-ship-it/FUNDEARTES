$(document).ready(function () {
  // Contador para correlativo en el detalle
  var correlativoDetalle = 1;

  // Ocultar el panel de detalle al inicio
  $("#detalle").hide();

  // Agregar un manejador de eventos para el botón "AGREGAR" en la tabla de instrumentos
  $(".agregarInstrumento").on("click", function () {
    // Obtén los detalles del instrumento desde los atributos de datos
    var idInventario = $(this).data("id");
    var nombreInstrumento = $(this).data("nombre");
    var categoriaInstrumento = $(this).data("categoria");
    var marcaInstrumento = $(this).data("marca");

    // Crear una nueva fila con celdas para los detalles del instrumento
    var nuevaFila =
      '<tr data-id="' +
      idInventario +
      '" data-correlativo="' +
      correlativoDetalle + // Aquí almacenamos el correlativo como un atributo de datos
      '">' +
      "<td>" +
      idInventario +
      "</td>" +
      "<td>" +
      nombreInstrumento +
      "</td>" +
      "<td>" +
      categoriaInstrumento +
      "</td>" +
      "<td>" +
      marcaInstrumento +
      "</td>" +
   
      correlativoDetalle +
      '" placeholder="Detalle"></textarea></td>' +
      '<td><button type="button" class="btn btn-danger quitarInstrumento">Quitar</button></td>' +
      "</tr>";

    // Incrementar el correlativo en el detalle
    correlativoDetalle++;

    // Agregar la nueva fila a la tabla de detalles
    $("#tablaDetalle").append(nuevaFila);

    // Mostrar el panel de detalle
    $("#detalle").show();
    var detallesAdquisicion = obtenerDetalles();
    console.log(detallesAdquisicion);
  });

  // Agregar un manejador de eventos para quitar un instrumento del detalle
  $("#tablaDetalle").on("click", ".quitarInstrumento", function () {
    // Obtén la fila padre y elimínala al hacer clic en el botón "Quitar"
    $(this).closest("tr").remove();

    // Si se eliminó la última fila, ocultar el panel de detalle
    if ($("#tablaDetalle tbody tr").length === 0) {
      correlativoDetalle = 1;
      $("#detalle").hide();
    }
  });

  // Agregar un manejador de eventos para validar el monto al ingresar texto
  $("#tablaDetalle").on("input", ".monto", function (event) {
    // Obtener el valor del campo de monto
    var monto = $(this).val();

    // Validar el formato de monto (números, un punto y hasta dos dígitos decimales)
    if (!/^\d*\.?\d{0,2}$/.test(monto)) {
      // Si el formato no es válido, modificar el valor del campo sin el carácter ingresado
      var valorSinCaracter = monto.slice(0, -1);
      $(this).val(valorSinCaracter);
    }
  });
});

function obtenerDetalles() {
  var detalles = [];

  $("#tablaDetalle tbody tr").each(function () {
    var idInventario = $(this).data("id");
    var correlativo = $(this).data("correlativo");

    var valor = $(this)
      .find('input[name="detalle_valor_' + correlativo + '"]')
      .val();
    var estado = $(this)
      .find('input[name="detalle_estado_' + correlativo + '"]')
      .val();
    var detalle = $(this)
      .find('textarea[name="detalle_deta_' + correlativo + '"]')
      .val();

    console.log(
      "Correlativo: " +
      correlativo +
      ", Valor: " +
      valor +
      ", Estado: " +
      estado +
      ", Detalle: " +
      detalle
    );

    var detalleObj = {
      idInventario: idInventario,
      
    };

    detalles.push(detalleObj);
  });

  return detalles;
}

$(document).ready(function () {
  // Variable para mantener el estado del select2
  var select2Initialized = false;
  var select3Initialized = false;
  // Oculta el label y el select2 al principio
  $("#miSelectEstudiante, #labelEstudiante").hide();
  $("#miSelectEmpleado, #labelEmpleado").hide();
  // Maneja el evento change del select tipo
  $("#tipo").on("change", function () {
    // Obtiene el valor seleccionado
    var selectedValue = $(this).val();

    // Destruye el select2 si está inicializado y la opción no es "DONACION"
    if (select2Initialized && selectedValue !== "ESTUDIANTE") {
      $("#miSelectEstudiante").select2("destroy");
      select2Initialized = false;
      $("#miSelectEstudiante, #labelEstudiante").hide();
    }
    if (select3Initialized && selectedValue !== "EMPLEADO") {
      $("#miSelectEmpleado").select2("destroy");
      select3Initialized = false;
      $("#miSelectEmpleado, #labelEmpleado").hide();
    }

    // Muestra u oculta el label y el select2 dependiendo del valor seleccionado
    if (selectedValue === "ESTUDIANTE") {
      // Inicializa el select2 solo si no está inicializado
      if (!select2Initialized) {
        $("#miSelectEstudiante").select2({
          templateResult: formatEstudiante,
          escapeMarkup: function (markup) {
            return markup;
          },
        });
        select2Initialized = true;
      }

      $("#miSelectEstudiante, #labelEstudiante").show();
    } else {
      $("#miSelectEstudiante, #labelEstudiante").hide();
    }

    if (selectedValue === "EMPLEADO") {
      // Inicializa el select2 solo si no está inicializado
      if (!select2Initialized) {
        $("#miSelectEmpleado").select2({
          templateResult: formatempleado,
          escapeMarkup: function (markup) {
            return markup;
          },
        });
        select3Initialized = true;
      }

      $("#miSelectEmpleado, #labelEmpleado").show();
    } else {
      $("#miSelectEmpleado, #labelEmpleado").hide();
    }



  });

  // Función para dar formato al resultado del select2
  function formatempleado(empleado) {
    if (!empleado.id || empleado.id === "default") {
      return empleado.text;
    }

    var $empleado = $(
      '<span><img src="' +
      empleado.element.dataset.image +
      '" class="img" width="60" height="60" style="border-radius: 50%; object-fit: cover;" /> ' +
      empleado.text +
      "</span>"
    );

    return $empleado;
  }



  function formatEstudiante(estudiante) {
    if (!estudiante.id || estudiante.id === "default") {
      return estudiante.text;
    }

    var $estudiante = $(
      '<span><img src="' +
      estudiante.element.dataset.image +
      '" class="img" width="60" height="60" style="border-radius: 50%; object-fit: cover;" /> ' +
      estudiante.text +
      "</span>"
    );

    return $estudiante;
  }














});
















// funciones para empleado
function validar() {
  let tipo = $("#tipo").val();
  let empleado = $("#miSelectEmpleado").val();
  console.log($("#miSelectEmpleado").val());
  console.log($("#tipo").val());
  let estudiante = $("#miSelectEstudiante").val();
  console.log($("#miSelectEstudiante").val());
  console.log($("#tipo").val());
  let detallesPrestamo = obtenerDetalles();
  let baccion = $("#baccion").val();
  let usu = $("#usu").val();

  let opcion = "registro";

  let datos = new FormData();

  datos.append("tipo", tipo);
  datos.append("estudiante", estudiante);
  datos.append("empleado", empleado);

  datos.append("detallesPrestamo", JSON.stringify(detallesPrestamo)); // Convierte a JSON
  datos.append("usu", usu);

  datos.append("baccion", baccion);
  datos.append("opcion", opcion);
  if (!$("#tipo").val()) {
    mostrarMensaje(
      "Campos Vacios",
      "No puede dejar vacio el tipo de Prestamo a*",
      "error",
      "",
      400
    );
    document.getElementById("tipo").focus();
    document.getElementById("tipo").style.border = "1px solid red";
  }  else{
    $.ajax({
      data: datos,
      url: "../controladores/DAOPrestamo.php",
      method: "POST",
      dataType: "JSON",
      processData: false,
      contentType: false,
      success: function (response) {
        console.log(response);
        if (response[0] == "NO") {
          mostrarMensaje("System!", response[1], "error");
        } else {
          mostrarMensaje(
            "Guardado",
            response[1],
            "success",
            "../view/prestamosTabla.php",
            800
          );
        }
      },
    });
  }
}

function eliminar(id) {
  var parametros = {
    baccion: id,
    opcion: "eliminar",
  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAOPrestamo.php",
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




function edictar(id) {
  var parametros = {
    baccion: id,
    opcion: "edictar",
  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAOPrestamo.php",
    type: "post",
    dataType: "json",
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("System!", response[1], "error");
      } else {
        mostrarMensaje("Devolución exitosa ", response[1], "success", "", 800);
      }
    },
  });
}
function edictar2(id) {
  var parametros = {
    baccion: id,
    opcion: "edictar2",
  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAOPrestamo.php",
    type: "post",
    dataType: "json",
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("System!", response[1], "error");
      } else {
        mostrarMensaje("Devolución exitosa ", response[1], "success", "", 800);
      }
    },
  });
}

function edictar3(id) {
  var parametros = {
    baccion: id,
    opcion: "edictar3",
  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAOPrestamo.php",
    type: "post",
    dataType: "json",
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("System!", response[1], "error");
      } else {
        mostrarMensaje("Devolución exitosa ", response[1], "success", "", 800);
      }
    },
  });
}

function confirmacionDelete(id, nombre) {
  Swal.fire({
    title: "Estas seguro de eliminar a la adquisición " + nombre,
    text: "No volveras a ver este registro",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "SI, BORRALO",
    cancelButtonText: "Cancelar",
  }).then((result) => {
    if (result.isConfirmed) {
      eliminar(id);
    }
  });
}





function confirmacionPrestamo() {
  Swal.fire({
    title: "Estas seguro de eliminar a la adquisición ",
    text: "No volveras a ver este registro",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "SI, BORRALO",
    cancelButtonText: "Cancelar",
  }).then((result) => {
    if (result.isConfirmed) {
      eliminar(id);
    }
  });
}

///alerta
function mostrarMensaje(titulo, texto, tipo, pagina, tiempo) {
  Swal.fire(titulo, texto, tipo);
  if (tipo != "error")
    //success, error, info
    setTimeout("location.href='" + pagina + "'", tiempo);
}
