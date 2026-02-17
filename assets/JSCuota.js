$(document).ready(function () {
  $("#miSelect").select2({
    templateResult: formatEstudiante,
  });

  $("#miSelect").on("change", function () {
    var selectedEstudiante = $(this).val();
    var selectElement = document.getElementById("miSelect");
    var selectedIndex = selectElement.selectedIndex;
    // Obtener el texto del elemento seleccionado
    var selectedText = selectElement.options[selectedIndex].text;
    var usu = $("#usu").val();

    if (selectedEstudiante !== "0") {
      // estudiante seleccionado diferente de opcion default
      $.ajax({
        type: "POST",
        url: "../controladores/DAOCuota.php",
        data: { idEstudiante: selectedEstudiante, opcion: "buscarEstudiante",usu:usu }, //buscar datos de cuotas del estudiantes
        success: function (response) {
          var data = JSON.parse(response);

          // Limpiar el contenedor
          $("#contenedorPagos").html("").hide();
          $("#contenedorPagos").show();
          // Mostrar el contenedor según la respuesta del servidor
          if (data.detalleMatricula) {
            var detalleMatricula = data.detalleMatricula;
            // El estudiante tiene una matrícula pendiente
            mostrarMatriculaPendiente(detalleMatricula);
          } else if (
            data.cuotasPendientes &&
            data.cuotasPendientes.length > 0
          ) {
            // El estudiante tiene cuotas pendientes
            var cuotasPendientes = data.cuotasPendientes;
            mostrarCuotasPendientes(cuotasPendientes);
          } else if (data.solvente) {
            // Todas las cuotas y matrículas están canceladas
            $("#contenedorPagos").html(
              //fin titulo

              //contenido
              //panel
              '<div class="x_panel" style="background-color: white;">' +
                //contenido
                '<div class="x_content col-12" >' +
                "<h2>se encuentra solvente</h2>" +
                "</div>" + //fin contenido
                "</div>" // fin panel
            );
          } else {
            // El estudiante no tiene matrícula pagada ni cuotas pendientes del vigente año
            confirmarMatricula(selectedEstudiante, selectedText);
          }
        },
        error: function (error) {
          console.error("Error en la solicitud AJAX:", error);
        },
      });
    } else {
      // Limpiar y ocultar el contenedor si no se ha seleccionado un estudiante
      $("#contenedorPagos").hide();
    }
  });

  function formatEstudiante(estudiante) {
    if (!estudiante.id || estudiante.id === "default") {
      return estudiante.text;
    }

    var $estudiante = $(
      '<span><img src="' +
        estudiante.element.dataset.image +
        '" class="img-thumbnail" width="50" height="50" /> ' +
        estudiante.text +
        "</span>"
    );

    return $estudiante;
  }

  function mostrarCuotasPendientes(cuotasPendientes) {
    // Limpiar el contenedor
    $("#contenedorPagos").html("");
    const fechaActual = new Date().toISOString().split("T")[0];

    // Verificar si hay cuotas pendientes
    if (cuotasPendientes && cuotasPendientes.length > 0) {
      if (cuotasPendientes[0].hermanos == "TRUE") {
        var valorMatricula =
          document.getElementById("valorMatricula").dataset.valor / 2;
      } else {
        var valorMatricula =
          document.getElementById("valorMatricula").dataset.valor;
      }
      // Construir la lista HTML
      $("#contenedorPagos").html(
        '<div class="x_panel">' +
          //titulo
          '<div class="x_title">' +
          '<h2 class="col-md-12">' +
          '<img src="../img/sistema/lista.png" width="50" height="50" />' +
          "&nbsp;&nbsp;LISTADO DE PAGOS : " +
          cuotasPendientes[0].nombreCompleto +
          " </h2>" +
          '<div class="clearfix"></div>' +
          "</div>" +
          //fin titulo

          //contenido
          //panel
          '<div class="x_panel">' +
          //contenido
          '<div class="x_content col-12">' +
          '<div class="col-md-12">' + // col-12
          //-----------------------------
          '<ul class="col-md-12 lista-cuotas">' +
          cuotasPendientes
            .map(function (cuota) {
              return (
                '<li class="col-md-12  cuotas" onmouseover="realizarZoom(this)" onmouseout="restaurarZoom(this)">' +
                '<div class="col-md-12">' + // col-12
                //-----------------------------
                '<div class="col-md-9  ">' +
                '<input type="text" class="form-control has-feedback-left col-2" style="text-align: center;"  name="numeroPago" readonly value="' +
                cuota.numeroPago +
                '">' +
                '<span class="form-control-feedback left" aria-hidden="true">Nº</span>' +
                "</div>" +
                //---------------------------------------
                '<div class="col-md-3 ">' +
                '<input type="text" style="text-align: center;" class="form-control" name="tipoPago" readonly value="' +
                "Pago de " +
                cuota.tipoPago +
                '">' +
                "</div>" +
                //---------------------------------------

                '<div class="col-md-6" style="margin-top:10px">' +
                '<label class="control-label col-md-12">Estudiante</label>' +
                '<input type="text" style="text-align: center;" class="col-md-12 form-control" name="Estudiante" readonly value="' +
                cuota.nombreCompleto +
                '">' +
                "</div>" +
                //---------------------------------------
                '<div class="col-md-3" style="margin-top:10px">' +
                '<label class="control-label col-md-12">Correspondiente al mes</label>' +
                '<input type="text" style="text-align: center;" class="col-md-12 form-control" name="EstumesMensualidaddiante" ' +
                '" readonly value="' +
                "" +
                obtenerMesEnLetras(cuota.mesMensualidad) +
                '">' +
                "</div>" +
                //---------------------------------------
                '<div class="col-md-3" style="margin-top:10px">' +
                '<label class="control-label col-md-12">Fecha de Pago</label>' +
                '<input type="date" style="text-align: center;" class="col-md-12 form-control" name="fechaActual" max="' +
                fechaActual +
                '" value="' +
                fechaActual +
                '">' +
                "</div>" +
                //---------------------------------------

                '<div class="col-md-9" style="margin-top:10px">' +
                '<label class="control-label col-md-12">Cantidad de pago en letras</label>' +
                '<input type="text" style="text-align: center;" class="col-md-12 form-control" name="valorMatricula" readonly value="' +
                convertirNumeroALetras(valorMatricula) +
                "   dolares de los estados unidos de america" +
                '">' +
                "</div>" +
                //---------------------------------------
                "</div>" +
                '<button type="button" style="margin-top: 10px;" class="btn btn-success" data-toggle="tooltip" data-placement="top" title="PAGAR" onclick="confirmacionPagoCuota(' +
                cuota.idMensualidad +
                ",'" +
                cuota.nombreCompleto +
                "','" +
                valorMatricula +
                "','" +
                cuota.mesMensualidad +
                "')\">PAGAR</button>" +
                "</li>"
              );
            })
            .join("") +
          "</ul>" +
          "</div>" +
          "</div>" + //fin contenido
          "</div>" + // fin panel
          "</div>" + //fin contenido
          "</div>" // fin panel
      );
    } else {
      // Si no hay cuotas pendientes, mostrar un mensaje
      $("#contenedorPagos").html(
        "<p>No hay cuotas pendientes para este estudiante.</p>"
      );
    }
  }

  function mostrarMatriculaPendiente(detalleMatricula) {
    var valorMatricula =
      document.getElementById("valorMatricula").dataset.valor;
    const fechaActual = new Date().toISOString().split("T")[0];

    // Generar la estructura del formulario con datos
    $("#contenedorPagos").html(
      //panel
      ' <div class="x_panel" >' +
        //titulo
        ' <div class="x_title">' +
        '   <h2 class="col-md-12">' +
        " <img" +
        ' src="../img/sistema/lista.png"' +
        ' width="50"' +
        'height="50"' +
        "/>" +
        " &nbsp&nbspLISTADO DE PAGOS : " +
        detalleMatricula.nombreCompleto +
        " </h2>" +
        ' <div class="clearfix"></div>' +
        " </div>" +
        //fin titulo

        //contenido
        //panel
        ' <div class="x_panel" style="background-color: white;" >' +
        //titulo

        //fin titulo

        //contenido
        "<div" +
        ' class="x_content col-12"' +
        ">" +
        '<div class="col-md-12">' + // col-12
        //-----------------------------
        '<div class="col-md-9  ">' +
        '<input type="text" class="form-control has-feedback-left col-2" style="text-align: center;"  name="numeroPago" readonly value="' +
        detalleMatricula.numeroPago +
        '">' +
        '<span class="form-control-feedback left" aria-hidden="true">Nº</span>' +
        "</div>" +
        //---------------------------------------
        '<div class="col-md-3 ">' +
        '<input type="text" style="text-align: center;" class="form-control" name="tipoPago" readonly value="' +
        "Pago de " +
        detalleMatricula.tipoPago +
        '">' +
        "</div>" +
        //---------------------------------------

        '<div class="col-md-6" style="margin-top:10px">' +
        '<label class="control-label col-md-12">Estudiante</label>' +
        '<input type="text" style="text-align: center;" class="col-md-12 form-control" name="Estudiante" readonly value="' +
        detalleMatricula.nombreCompleto +
        '">' +
        "</div>" +
        //---------------------------------------
        '<div class="col-md-3" style="margin-top:10px">' +
        '<label class="control-label col-md-12">Correspondiente al</label>' +
        '<input type="text" style="text-align: center;" class="col-md-12 form-control" name="EstumesMensualidaddiante" ' +
        '" readonly value="' +
        "" +
        detalleMatricula.mesMensualidad +
        '">' +
        "</div>" +
        //---------------------------------------
        '<div class="col-md-3" style="margin-top:10px">' +
        '<label class="control-label col-md-12">Fecha de Pago</label>' +
        '<input type="date" style="text-align: center;" class="col-md-12 form-control" name="fechaActual" max="' +
        fechaActual +
        '" value="' +
        fechaActual +
        '">' +
        "</div>" +
        //---------------------------------------

        '<div class="col-md-9" style="margin-top:10px">' +
        '<label class="control-label col-md-12">Cantidad de pago en letras</label>' +
        '<input type="text" style="text-align: center;" class="col-md-12 form-control" name="valorMatricula" readonly value="' +
        convertirNumeroALetras(valorMatricula) +
        "   dolares de los estados unidos de america" +
        '">' +
        "</div>" +
        //---------------------------------------
        "</div>" + //fin col-12
        // Agrega más campos según tus necesidades
        ' <div class="text-right">' +
        ' <button type="button" class="btn btn-success " data-toggle="tooltip" data-placement="top" title="PAGAR"onclick="confirmacionPagoMatricula(' +
        detalleMatricula.idMensualidad +
        ')">PAGAR</button>' +
        " </div>" +
        "</div>" + //fin contenido
        " </div>" + // fin panel
        "</div>" + //fin contenido
        " </div>" // fin panel
    );
  }
});

function confirmacionPagoMatricula(id) {
  var nombre = $("#contenedorPagos input[name='Estudiante']").val();
  var partesNombre = nombre.split(" ");

  Swal.fire({
    title:
      "Se realizara el pago de matricula a\n" +
      partesNombre[0] +
      " " +
      partesNombre[2],
    text: "Posterior se le asignaran todos las cuotas corespondientes al año",
    icon: "info",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "SI, PAGAR",
    cancelButtonText: "Cancelar",
  }).then((result) => {
    if (result.isConfirmed) {
      realizarPagoMatricula(id);
    }
  });
}



function realizarPagoMatricula(id) {
  var fechaPago = $("#contenedorPagos input[name='fechaActual']").val();
  var valorMatricula = document.getElementById("valorMatricula").dataset.valor;
  var usu = $("#usu").val();
  // Realiza una solicitud AJAX para procesar el pago en el servidor
  $.ajax({
    type: "POST",
    url: "../controladores/DAOCuota.php",
    data: {
      opcion: "realizarPagoMatricula",
      idPago: id,
      usu: usu,
      idEstudiante: $("#miSelect").val(),
      fechaPago: fechaPago,
      estado: "CANCELADA",
      valor: valorMatricula,
    },
    success: function (response) {
      mostrarMensaje(
        "Pago Realizado Con exito",
        response[1],
        "success",
        "../view/registroCuota.php",
        800
      );
    },
    error: function (error) {
     
    },
  });
}
function obtenerMesEnLetras(fecha) {
  const meses = [
    "Enero",
    "Febrero",
    "Marzo",
    "Abril",
    "Mayo",
    "Junio",
    "Julio",
    "Agosto",
    "Septiembre",
    "Octubre",
    "Noviembre",
    "Diciembre",
  ];

  const fechaObj = new Date(fecha + "T00:00:00"); // Agregar la parte de la hora para evitar problemas de zona horaria
  const nombreMes = meses[fechaObj.getMonth()];

  return nombreMes;
}
//---------------------------------------------------------

function realizarMatricula(id) {
  // Realiza una solicitud AJAX para procesar el pago en el servidor
  var usu = $("#usu").val();

  $.ajax({
    type: "POST",
    url: "../controladores/DAOCuota.php",
    data: {
      usu:usu,
      opcion: "realizarMatricula",
      idEstudiante: id,
      estado: "PENDIENTE",
    },
    success: function (response) {
      mostrarMensaje(
        "Registro Realizado Con exito",
        response[1],
        "success",
        "../view/registroCuota.php",
        800
      );
    },
    error: function (error) {
      mostrarMensaje("Error!", response[1], "error");
    },
  });
}
//---------------------------------------------------------

//---------------------------------------------------------
function convertirNumeroALetras(numero) {
  const unidades = [
    "",
    "UN",
    "DOS",
    "TRES",
    "CUATRO",
    "CINCO",
    "SEIS",
    "SIETE",
    "OCHO",
    "NUEVE",
  ];
  const especiales = [
    "",
    "ONCE",
    "DOCE",
    "TRECE",
    "CATORCE",
    "QUINCE",
    "DIECISEIS",
    "DIECISIETE",
    "DIECIOCHO",
    "DIECINUEVE",
  ];
  const decenas = [
    "",
    "DIEZ",
    "VEINTE",
    "TREINTA",
    "CUARENTA",
    "CINCUENTA",
    "SESENTA",
    "SETENTA",
    "OCHENTA",
    "NOVENTA",
  ];
  const centenas = [
    "",
    "CIENTO",
    "DOSCIENTOS",
    "TRESCIENTOS",
    "CUATROCIENTOS",
    "QUINIENTOS",
    "SEISCIENTOS",
    "SETECIENTOS",
    "OCHOCIENTOS",
    "NOVECIENTOS",
  ];

  let letras = "";

  if (numero === 0) {
    letras = "CERO";
  } else if (numero < 10) {
    letras = unidades[numero];
  } else if (numero >= 11 && numero <= 19) {
    letras = especiales[numero - 10];
  } else if (numero % 10 === 0 && numero < 100) {
    letras = decenas[numero / 10];
  } else if (numero < 100) {
    letras = decenas[Math.floor(numero / 10)] + " Y " + unidades[numero % 10];
  } else if (numero % 100 === 0 && numero < 1000) {
    letras = centenas[numero / 100];
  } else if (numero < 1000) {
    letras =
      centenas[Math.floor(numero / 100)] +
      " " +
      convertirNumeroALetras(numero % 100);
  } else {
    letras = "Número fuera de rango";
  }

  return letras;
}
//---------------------------------------------------------

function mostrarMensaje(titulo, texto, tipo, pagina, tiempo) {
  Swal.fire(titulo, texto, tipo);
  if (tipo != "error")
    //success, error, info
    setTimeout("location.href='" + pagina + "'", tiempo);
}

//---------------------------------------------------------

//---------------------------------------------------------

function confirmacionPagoCuota(id, nombre,valor, mes) {
  var partesNombre = nombre.split(" ");
  
  Swal.fire({
    title:
      "Confirmar pago de la Cuota \n del mes :  " + obtenerMesEnLetras(mes),
    text: "correspondiente a " + partesNombre[0] + " " + partesNombre[2],
    icon: "info",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "SI, PAGAR",
    cancelButtonText: "Cancelar",
  }).then((result) => {
    if (result.isConfirmed) {
      realizarPagoCuota(id,valor);
    }
  });
}

function realizarPagoCuota(id,valor) {
  let usu = $("#usu").val();

  
  var fechaPago = $("#contenedorPagos input[name='fechaActual']").val();
  // Realiza una solicitud AJAX para procesar el pago en el servidor
  $.ajax({
    type: "POST",
    url: "../controladores/DAOCuota.php",
    data: {
      usu:usu,
      opcion: "realizarPagoCuota",
      idPago: id,
      fechaPago: fechaPago,
      estado: "CANCELADA",
      valor: valor,
    },
    success: function (response) {
      mostrarMensaje(
        "Pago Realizado Con exito",
        response[1],
        "success",
        "../view/registroCuota.php",
        800
      );
    },
    error: function (error) {
      mostrarMensaje("Error!", response[1], "error");
    },
  });
}

//---------------------------------------------------------

function confirmarMatricula(id, selectedText) {
  var partesNombre = selectedText.split(" ");

  Swal.fire({
    title:
      partesNombre[0] +
      " " +
      partesNombre[2] +
      "\n No cuenta Con una matricula",
    text: "Desea registrarle una nueva?",
    icon: "info",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "SI",
    cancelButtonText: "Cancelar",
  }).then((result) => {
    if (result.isConfirmed) {
      realizarMatricula(id);
    }
  });
}