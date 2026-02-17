
// inicio funciones de imagen y fotografia
//--------------------------------------------------------------------------------
const $seleccionArchivos = document.querySelector("#inputImage");
const $imagenPrevisualizacion = document.querySelector(
  "#imagenPrevisualizacion"
);
const $camaraModal = document.getElementById("camaraModal");
const $video = document.getElementById("video");
const $capturarFoto = document.getElementById("capturarFoto");
const $cerrar1 = document.getElementById("cerrar1");
const $cerrar = document.getElementById("cerrar");

let mediaStream = null;

// Función para abrir la cámara
function abrirCamara() {
  const seleccionCamara = document.getElementById("seleccionCamara");

  // Limpiar el contenido del combobox antes de llenarlo nuevamente
  seleccionCamara.innerHTML = '';

  navigator.mediaDevices.enumerateDevices()
      .then(function(devices) {
          const videoDevices = devices.filter(device => device.kind === 'videoinput');

          if (videoDevices.length > 0) {
              // Si hay cámaras disponibles, llenar el combobox y seleccionar la primera
              videoDevices.forEach((device, index) => {
                  const option = document.createElement('option');
                  option.value = device.deviceId;
                  option.text = `Cámara ${index + 1}`;
                  seleccionCamara.appendChild(option);
              });

              // Iniciar la transmisión con la primera cámara
              const defaultDeviceId = videoDevices[0].deviceId;
              startStream(defaultDeviceId);
              seleccionCamara.value = defaultDeviceId; // Seleccionar la primera cámara en el combobox
          } else {
              console.error('No se encontraron cámaras disponibles.');
          }

          // Iniciar la transmisión cuando el usuario seleccione una cámara
          seleccionCamara.addEventListener('change', function() {
              const selectedDeviceId = seleccionCamara.value;
              startStream(selectedDeviceId);
          });
      })
      .catch(function(error) {
          console.error('Error al enumerar dispositivos: ', error);
      });
}

// Función para iniciar la transmisión con el dispositivo seleccionado
function startStream(deviceId) {
  const constraints = {
      video: { deviceId: deviceId }
  };

  navigator.mediaDevices.getUserMedia(constraints)
      .then((stream) => {
          mediaStream = stream;
          $video.srcObject = mediaStream;
          $video.play();
      })
      .catch((error) => {
          console.error("Error al abrir la cámara: ", error);
      });
}

// Llamada a abrirCamara para iniciar el proceso
document.getElementById("abrirModal").addEventListener("click", abrirCamara);



// Evento al hacer clic en el botón para capturar la foto desde la cámara
$capturarFoto.addEventListener("click", () => {
  const canvas = document.createElement("canvas");
  canvas.width = $video.videoWidth;
  canvas.height = $video.videoHeight;
  const context = canvas.getContext("2d");
  context.drawImage($video, 0, 0, canvas.width, canvas.height);

  canvas.toBlob((blob) => {
    const imagenBlob = new Blob([blob], { type: "image/png" });

    // Crear un objeto File con un nombre ficticio
    const imagenFile = new File([imagenBlob], "captura.png", {
      type: "image/png",
    });

    // Limpiar el input de archivos
    $seleccionArchivos.value = "";

    // Crear un nuevo objeto FileList
    const newFileList = new DataTransfer();
    newFileList.items.add(imagenFile);

    // Asignar la FileList al input de archivos
    $seleccionArchivos.files = newFileList.files;

    // Mostrar la imagen capturada en la previsualización
    $imagenPrevisualizacion.src = URL.createObjectURL(imagenFile);
  }, "image/png");

  detenerTransmisionCamara();
  $("#camaraModal").modal("hide");
});

$cerrar.addEventListener("click", () => {
  // Detener la transmisión de la cámara y cerrar el modal
  detenerTransmisionCamara();
  $("#camaraModal").modal("hide");
});
$cerrar1.addEventListener("click", () => {
  // Detener la transmisión de la cámara y cerrar el modal
  detenerTransmisionCamara();
  $("#camaraModal").modal("hide");
});

// Evento al cerrar el modal
$camaraModal.addEventListener("hidden.bs.modal", () => {
  detenerTransmisionCamara();
  $("#camaraModal").modal("hide");
});

// Función para detener la transmisión de la cámara
function detenerTransmisionCamara() {
  if (mediaStream) {
    const tracks = mediaStream.getTracks();
    tracks.forEach((track) => track.stop());
    $video.srcObject = null;
    mediaStream = null;
  }
}

// Evento al seleccionar un archivo desde el input de tipo file
$seleccionArchivos.addEventListener("change", () => {
  const archivos = $seleccionArchivos.files;
  if (!archivos || !archivos.length) {
    return;
  }

  const primerArchivo = archivos[0];
  const objectURL = URL.createObjectURL(primerArchivo);
  $imagenPrevisualizacion.src = objectURL;
});
// fin funciones de imagen y fotografia
//--------------------------------------------------------------------------------



// validar fecha no sea mayor que la actual
let today = new Date();
let dd = today.getDate();
let mm = today.getMonth() + 1;
let yyyy = today.getFullYear();
if (dd < 10) {
  dd = '0' + dd
}
if (mm < 10) {
  mm = '0' + mm
}
today = yyyy + '-' + mm + '-' + dd;

let search_date = document.getElementById("fechaNacimiento");
search_date.max = today;


function valida(fecha) {

  let today = new Date();
  let dd = today.getDate();
  let mm = today.getMonth() + 1;
  let yyyy = today.getFullYear();
  if (dd < 10) {
    dd = '0' + dd
  }
  if (mm < 10) {
    mm = '0' + mm
  }

  today = yyyy + '-' + mm + '-' + dd;
  if (fecha > today) {
    document.getElementById("fechaNacimiento").value = today;
  }
}

// especialidades
$(document).ready(function () {
  // Función para habilitar o deshabilitar las casillas de verificación de especialidades
  function habilitarEspecialidades() {

    var cargoSeleccionado = $("#cargoEmpleado option:selected").text();

    if (cargoSeleccionado === "DOCENTE") {
      $("#especialidades-container").show();
      $("#label").show();

    } else {
      $("#especialidades-container").hide();
      $("#label").hide();
      $("input[name='especialidades[]']").prop("checked", false);

    }

  }

  // Llama a la función cuando cambia la selección del rol
  $("#cargoEmpleado").change(function () {
    habilitarEspecialidades();
  });

  // Ejecuta la función al cargar la página para establecer el estado inicial
  habilitarEspecialidades();


});
var cargoSeleccionado;
function obtenerEspecialidadesSeleccionadas() {
  // Obtén todas las casillas de verificación de especialidades seleccionadas
  var especialidadesSeleccionadas = [];
  cargoSeleccionado = $("#cargoEmpleado option:selected").text();

  if (cargoSeleccionado === "DOCENTE") {

    $("input[name='especialidades[]']:checked").each(function () {
      especialidadesSeleccionadas.push($(this).val());
    });
    // Formatea las especialidades como una cadena separada por comas
    var especialidadesCadena = especialidadesSeleccionadas.join(", ");
    return especialidadesCadena;
  } else {
    return null;
  }

}
// funciones para empleado



// validacion de datos del formulario
function validar() {
  let usu = $("#usu").val();
  let dui = $("#dui").val();
  let nombres = $("#nombresEmpleado").val()
  let apellidos = $("#apellidosEmpleado").val()
  let fechaNac = $("#fechaNacimiento").val()
  let correo = $("#correoEmpleado").val()
  let direccion = $("#direccionEmpleado").val()
  let cargo = $("#cargoEmpleado").val()
  let especialidadesSeleccionadas = obtenerEspecialidadesSeleccionadas(); // Obtén las especialidades seleccionadas como una cadena
  let baccion = $("#baccion").val()
  let foto = $seleccionArchivos.files[0];
  let urlFoto = $("#urlFoto").val();
  let opcion = "registro"


  let datos = new FormData();
  datos.append('usu', usu);
  datos.append('dui', dui);
  datos.append('nombres', nombres);
  datos.append('apellidos', apellidos);
  datos.append('fechaNac', fechaNac);
  datos.append('correo', correo);
  datos.append('direccion', direccion);
  datos.append('cargo', cargo);
  datos.append('especialidades', especialidadesSeleccionadas);
  datos.append('baccion', baccion);
  datos.append('foto', foto);
  datos.append('urlFoto', urlFoto);
  datos.append('opcion', opcion);



  // nombre no permitan numeros
  if ($("#nombresEmpleado").val() == "") {
    mostrarMensaje("Campos Vacios", "Nombres", "error", "", 400);
    document.getElementById("nombresEmpleado").focus();
    document.getElementById("nombresEmpleado").style.border = "1px solid red";

  } else if (!testText($("#nombresEmpleado").val())) {
    mostrarMensaje("Nombre", "Debe Tener Solo letras", "error", "", 800);
    document.getElementById("nombresEmpleado").style.border = "1px solid red";

  } else if (fntNombreValidate($("#nombresEmpleado").val()) == false) {
    mostrarMensaje("Nombre", "Campo Incorrecto", "error", "", 800);
    document.getElementById("nombresEmpleado").style.border = "1px solid red";
  } else if ($("#apellidosEmpleado").val() == "") {

    document.getElementById("nombresEmpleado").style.border = "";

    mostrarMensaje("Campos Vacios", "Apellidos", "error", "", 800);
    document.getElementById("apellidosEmpleado").focus();
    document.getElementById("apellidosEmpleado").style.border = "1px solid red";

  } else if (!testText($("#apellidosEmpleado").val())) {
    mostrarMensaje("Apellidos", "Debe Tener Solo letras", "error", "", 800);
    document.getElementById("apellidosEmpleado").style.border = "1px solid red";
  } else if (fntNombreValidate($("#apellidosEmpleado").val()) == false) {
    mostrarMensaje("Nombre", "Campo Incorrecto", "error", "", 800);
    document.getElementById("apellidosEmpleado").style.border = "1px solid red";

  } else if ($("#fechaNacimiento").val() == "") {

    document.getElementById("apellidosEmpleado").style.border = "";
    mostrarMensaje("Campos Vacios", "Fecha Nacimiento", "error", "", 800);
    document.getElementById("fechaNacimiento").focus();

    document.getElementById("fechaNacimiento").style.border = "1px solid red";

  } else if (calcularEdad($("#fechaNacimiento").val()) < 18) {
    mostrarMensaje("No cumple requicito", "Mayor de Edad", "error", "", 800);
    document.getElementById("fechaNacimiento").focus();
    document.getElementById("fechaNacimiento").style.border = "1px solid red";


  } else if ($("#correoEmpleado").val() == "") {
    document.getElementById("fechaNacimiento").style.border = "";
    mostrarMensaje("Campos Vacios", "Correo Electronico", "error", "", 800);
    document.getElementById("correoEmpleado").style.border = "1px solid red";

  } else if (fntEmailValidate($("#correoEmpleado").val()) == false) {
    mostrarMensaje("Entrada", "Correo Electronico no valido", "error", "", 800);
    document.getElementById("correoEmpleado").style.border = "1px solid red";

  }  else if (cambioDeCorreo() === true) { //existensia de usuario
    mostrarMensaje("error", "Corre ya existe", "error", "", 400);
    document.getElementById("correoEmpleado").focus();
    document.getElementById("correoEmpleado").style.border = "1px solid red";

  }else if ($("#direccionEmpleado").val() == "") {
    document.getElementById("correoEmpleado").style.border = "";
    mostrarMensaje("Campos Vacios", "Direccion", "error", "", 800);
    document.getElementById("direccionEmpleado").style.border = "1px solid red";
  } else if (($("#direccionEmpleado").val().length) < 12) {
    mostrarMensaje("Direccion", "corta", "error", "", 800);
    document.getElementById("direccionEmpleado").style.border = "1px solid red";
  } else if ($("#cargoEmpleado").val() == 0) {
    document.getElementById("direccionEmpleado").style.border = "";
    mostrarMensaje("Campos Vacios", "Cargo", "error", "", 800);
    document.getElementById("cargoEmpleado").style.border = "1px solid red";

  } else if (($("#dui").val().length) < 10) {
    document.getElementById("cargoEmpleado").style.border = "";
    mostrarMensaje("Documento Unico de Identidad", "incompleto", "error", "", 800);
    document.getElementById("dui").style.border = "1px solid red";
  } else if ($("#cargoEmpleado").val() == 0) {
    document.getElementById("dui").style.border = "";
    mostrarMensaje("Campos Vacios", "Cargo", "error", "", 800);
    document.getElementById("cargoEmpleado").style.border = "1px solid red";
  } else if (especialidadesSeleccionadas == "" && cargoSeleccionado === "DOCENTE") {
    mostrarMensaje("Campos Vacios", "Debe seleccionar alguna especialidad", "error", "", 800);

  } else {

    Swal.fire({
      title: 'Actualizando Usuario...',
      timerProgressBar: true,
      didOpen: () => {
        Swal.showLoading()
        const b = Swal.getHtmlContainer().querySelector('b')
        timerInterval = setInterval(() => {
          b.textContent = Swal.getTimerLeft()
        }, 100)
      },
      willClose: () => {
        clearInterval(timerInterval)
      }
    });
    $.ajax({
      data: datos,
      url: "../controladores/DAOEmpleado.php",
      method: "POST",
      dataType: "JSON",
      processData: false,
      contentType: false,
      success: function (response) {
        clearInterval(timerInterval);
        if (response[0] == "NO") {
        
          mostrarMensaje("System!", response[1], "error");
        } else {
         
          mostrarMensaje("Guardado", response[1], "success", "../view/registroEmpleado.php", 800);
        }
      }

    });

  }
}
function cambioDeCorreo() {//validar existencia de el usuario

  var correo = $("#correoEmpleado").val();
  var correoOriginal = $("#correoEmp").val();

  // Verifica si el nombre de usuario editado es igual al nombre de usuario original
  if (correo === correoOriginal) {
    return false; // Permite que la validación pase si el nombre de usuario no se ha cambiado
  }

  // Realizar una solicitud AJAX al servidor para verificar el usuario
  $.ajax({
    type: "POST", // Puedes usar POST o GET según tu preferencia
    dataType: "JSON",
    url: "../controladores/DAOEmpleado.php", // Reemplaza con la URL de tu script PHP
    data: { correo: correo, opcion: "existeCorreo" },
    success: function (response) {
      if (response[0] == "NO") {
        return false;
      } else {
        mostrarMensaje("Error", response[1], "error", "", 800);
        var input = document.getElementById("correoEmpleado");
        // Selecciona todo el contenido del campo de entrada
        input.select();
        return true;
      }
    }
  });
}
function editarRecibo(id) { //carga la vista con el empleado cargado
  location.href = "registroEmpleado.php?id=" + id;
}

function mostrarMensaje(titulo, texto, tipo, pagina, tiempo) {
  Swal.fire(titulo, texto, tipo);
  if (tipo != "error") //success, error, info
    setTimeout("location.href='" + pagina + "'", tiempo);
}

function fntEmailValidate(email) {
  var stringEmail = new RegExp(/^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/);
  if (stringEmail.test(email) == false) {
    return false;
  } else {
    return true;
  }
}
function fntNombreValidate(email) {
  var stringEmail = new RegExp(/^([A-Za-zÑñ]+[áéíóú]?[A-Za-z]*){3,18}\s+([A-Za-zÑñ]+[áéíóú]?[A-Za-z]*){3,18}$/iu);
  if (stringEmail.test(email) == false) {
    return false;
  } else {
    return true;
  }
}

function calcularEdad(fecha_nacimiento) {
  var hoy = new Date();
  var cumpleanos = new Date(fecha_nacimiento);
  var edad = hoy.getFullYear() - cumpleanos.getFullYear();
  var m = hoy.getMonth() - cumpleanos.getMonth();
  if (m < 0 || (m === 0 && hoy.getDate() < cumpleanos.getDate())) {
    edad--;
  }
  return edad;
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
    url: "../controladores/DAOEmpleado.php",
    type: "post",
    dataType: "json",
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("System!", response[1], "error");
      } else {
        mostrarMensaje("Guardado", response[1], "success", "../view/registroEmpleado.php", 800);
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
    url: "../controladores/DAOEmpleado.php",
    type: "post",
    dataType: "json",
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("System!", response[1], "error");
      } else {
        mostrarMensaje("Guardado", response[1], "success", "../view/registroEmpleado.php", 800);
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
    url: "../controladores/DAOEmpleado.php",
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
//funciones para telefono
function validarTelefonos(idEmpleado) {
  var parametros = {
    usu: $("#usu").val(),
    numeroTelefono: $("#telefono" + idEmpleado).val(),
    idEmpleado: idEmpleado,
    opcion: "registroTelefono",
  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAOEmpleado.php",
    type: "post",
    dataType: "json",
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("System!", response[1], "error");
      } else {

        mostrarMensaje("Guardado", response[1], "success", "../view/registroEmpleado.php", 800);

      }
    },
  });
}
function editarTelefonos(id) {
  var parametros = {
    usu: $("#usu").val(),
    numeroTelefono: $("#telefono" + id).val(),
    idTelefono: id,
    opcion: "editarTelefono",
  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAOEmpleado.php",
    type: "post",
    dataType: "json",
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("System!", response[1], "error");
      } else {

        mostrarMensaje("Guardado", response[1], "success", "", 800);


      }
    },
  });
}
function eliminarTelefonos(id) {
  var parametros = {

    idTelefono: id,
    opcion: "eliminarTelefono",
  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAOEmpleado.php",
    type: "post",
    dataType: "json",
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("System!", response[1], "error");
      } else {

        mostrarMensaje("Guardado", response[1], "success", "", 800);


      }
    },
  });
}
function confirmacionDelete(id, nombre) {
  Swal.fire({
    title: 'Estas seguro de eliminar al empleado ' + nombre,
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
function newUsuario(id) {// nuevo usuario con empleado previo
  location.href = "registroUsuario.php?idEmpleado=" + id;
}

///alerta
function mostrarMensaje(titulo, texto, tipo, pagina, tiempo) {
  Swal.fire(titulo, texto, tipo);
  if (tipo != "error") //success, error, info
    setTimeout("location.href='" + pagina + "'", tiempo);
}



