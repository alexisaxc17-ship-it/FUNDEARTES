$(document).ready(function () {
  // Contador para correlativo en el detalle
  var correlativoDetalle = 1;

  // Ocultar el panel de detalle al inicio
  $("#detalle").hide();

  // Agregar un manejador de eventos para el botón "AGREGAR" en la tabla de instrumentos
  $(".agregarInstrumento").on("click", function () {
    // Obtén los detalles del instrumento desde los atributos de datos
    var idInstrumento = $(this).data("id");
    var nombreInstrumento = $(this).data("nombre");
    var categoriaInstrumento = $(this).data("categoria");
    var marcaInstrumento = $(this).data("marca");

    // Crear una nueva fila con celdas para los detalles del instrumento
    var nuevaFila =
      '<tr data-id="' +
      idInstrumento +
      '" data-correlativo="' +
      correlativoDetalle + // Aquí almacenamos el correlativo como un atributo de datos
      '">' +
      "<td>" +
      idInstrumento +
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
      '<td><input type="text" class="form-control monto" name="detalle_valor_' +
      correlativoDetalle +
      '" placeholder="Valor"></td>' +
      '<td><input type="text" class="form-control" name="detalle_estado_' +
      correlativoDetalle +
      '" placeholder="Estado"></td>' +
      '<td><textarea type="text" style="resize:none;" rows="3" class="form-control" name="detalle_deta_' +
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
    var idInstrumento = $(this).data("id");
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
      idInstrumento: idInstrumento,
      valor: valor,
      estado: estado,
      detalle: detalle,
    };

    detalles.push(detalleObj);
  });

  return detalles;
}

$(document).ready(function () {
  // Variable para mantener el estado del select2
  var select2Initialized = false;

  // Oculta el label y el select2 al principio
  $("#miSelectDonante, #labelDonante").hide();

  // Maneja el evento change del select tipo
  $("#tipo").on("change", function () {
    // Obtiene el valor seleccionado
    var selectedValue = $(this).val();

    // Destruye el select2 si está inicializado y la opción no es "DONACION"
    if (select2Initialized && selectedValue !== "DONACION") {
      $("#miSelectDonante").select2("destroy");
      select2Initialized = false;
      $("#miSelectDonante, #labelDonante").hide();
    }

    // Muestra u oculta el label y el select2 dependiendo del valor seleccionado
    if (selectedValue === "DONACION") {
      // Inicializa el select2 solo si no está inicializado
      if (!select2Initialized) {
        $("#miSelectDonante").select2({
          templateResult: formatDonante,
          escapeMarkup: function (markup) {
            return markup;
          },
        });
        select2Initialized = true;
      }

      $("#miSelectDonante, #labelDonante").show();
    } else {
      $("#miSelectDonante, #labelDonante").hide();
    }
  });

  // Función para dar formato al resultado del select2
  function formatDonante(donante) {
    if (!donante.id || donante.id === "default") {
      return donante.text;
    }

    var $donante = $(
      '<span><img src="' +
        donante.element.dataset.image +
        '" class="img" width="60" height="60" style="border-radius: 50%; object-fit: cover;" /> ' +
        donante.text +
        "</span>"
    );

    return $donante;
  }
});

var fechaActual = new Date().toISOString().split("T")[0];

// Establece la fecha máxima para el campo de fecha
document.getElementById("fechaAdquisicion").max = fechaActual;

document.addEventListener("DOMContentLoaded", function () {
  // Obtén la fecha actual en formato ISO (YYYY-MM-DD)
  var fechaActual = new Date().toISOString().split("T")[0];

  // Establece la fecha máxima para el campo de fecha
  document.getElementById("fechaAdquisicion").max = fechaActual;

  // Agrega un evento de escucha al campo de fecha
  document
    .getElementById("fechaAdquisicion")
    .addEventListener("input", function (event) {
      // Obtén el valor ingresado por el usuario
      var fechaIngresada = event.target.value;

      // Compara la fecha ingresada con la fecha actual
      if (fechaIngresada > fechaActual) {
        // Si la fecha ingresada es mayor, establece la fecha actual como valor
        event.target.value = fechaActual;
      }
    });
});
// validar fecha no sea mayor que la actual

let today = new Date();
let dd = today.getDate();
let mm = today.getMonth() + 1; //January is 0!
let yyyy = today.getFullYear();
if (dd < 10) {
  dd = "0" + dd;
}
if (mm < 10) {
  mm = "0" + mm;
}

today = yyyy + "-" + mm + "-" + dd;

let search_date = document.getElementById("fechaAdquisicion");

search_date.max = today;

// funciones para empleado
function validar() {
  let fechaAdquisicion = $("#fechaAdquisicion").val();
  let tipo = $("#tipo").val();
  let concepto = $("#concepto").val();
  let donante = $("#miSelectDonante").val();
  console.log($("#miSelectDonante").val());
  console.log($("#tipo").val());
  let detallesAdquisicion = obtenerDetalles();
  let baccion = $("#baccion").val();
  let usu = $("#usu").val();

  let opcion = "registro";

  let datos = new FormData();

  datos.append("fechaAdquisicion", fechaAdquisicion);
  datos.append("tipo", tipo);
  datos.append("concepto", concepto);
  datos.append("donante", donante);
  datos.append("detallesAdquisicion", JSON.stringify(detallesAdquisicion)); // Convierte a JSON
  datos.append("usu", usu);

  datos.append("baccion", baccion);
  datos.append("opcion", opcion);
  let selectedValue = $("#miSelectDonante").val();

  if ($("#fechaAdquisicion").val() == "") {
    mostrarMensaje(
      "Campos Vacios",
      "Tiene que seleccionar el campo de fecha",
      "error",
      "",
      400
    );
    document.getElementById("fechaAdquisicion").focus();
    document.getElementById("fechaAdquisicion").style.border = "1px solid red";
  } else if (!$("#tipo").val()) {
    mostrarMensaje(
      "Campos Vacios",
      "No puede dejar vacio el tipo de adquisicion",
      "error",
      "",
      400
    );
    document.getElementById("tipo").focus();
    document.getElementById("tipo").style.border = "1px solid red";
  } else if ($("#concepto").val() == 0) {
    mostrarMensaje(
      "Campos Vacios",
      "No puede dejar vacio el concepto",
      "error",
      "",
      400
    );
    document.getElementById("concepto").focus();
    document.getElementById("concepto").style.border = "1px solid red";
  } else if ($("#tipo").val() == "DONACION" && !selectedValue) {
    mostrarMensaje(
      "Campos Vacios",
      "No puede dejar vacio el donante",
      "error",
      "",
      400
    );
    document.getElementById("miSelectDonante").focus();
    document.getElementById("miSelectDonante").style.border = "1px solid red";
  } else if (detallesAdquisicion.length === 0) {
    mostrarMensaje(
      "Detalles Vacíos",
      "Debe insertar al menos un detalle de instrumento.",
      "error",
      "",
      400
    );
  } else if (
    detallesAdquisicion.some(
      (detalle) => !detalle.valor || !detalle.estado || !detalle.detalle
    )
  ) {
    mostrarMensaje(
      "Campos Vacíos",
      "Los campos de valor, estado y detalle no pueden estar vacíos.",
      "error",
      "",
      400
    );
  } else {
    $.ajax({
      data: datos,
      url: "../controladores/DAOAdquisicion.php",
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
            "../view/adquisicionTabla.php",
            800
          );
        }
      },
    });
  }
}

function bajaEstado(id) {
  var parametros = {
    baccionE: id,
    estadoActual: "ACTIVO",
    opcion: "estado",
  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAOAdquisicion.php",
    type: "post",
    dataType: "json",
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("System!", response[1], "error");
      } else {
        mostrarMensaje(
          "Guardado",
          response[1],
          "success",
          "../view/adquisicionTabla.php",
          800
        );
      }
    },
  });
}
function altaEstado(id) {
  var parametros = {
    baccionE: id,
    estadoActual: "INACTIVO",
    opcion: "estado",
  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAOAdquisicion.php",
    type: "post",
    dataType: "json",
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("System!", response[1], "error");
      } else {
        mostrarMensaje(
          "Guardado",
          response[1],
          "success",
          "../view/adquisicionTabla.php",
          800
        );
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
    url: "../controladores/DAOAdquisicion.php",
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

function confirmacionDelete(id) {
  Swal.fire({
    title: "Estas seguro de eliminar a la adquisición " + id,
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
