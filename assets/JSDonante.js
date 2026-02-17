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
  seleccionCamara.innerHTML = "";

  navigator.mediaDevices
    .enumerateDevices()
    .then(function (devices) {
      const videoDevices = devices.filter(
        (device) => device.kind === "videoinput"
      );

      if (videoDevices.length > 0) {
        // Si hay cámaras disponibles, llenar el combobox y seleccionar la primera
        videoDevices.forEach((device, index) => {
          const option = document.createElement("option");
          option.value = device.deviceId;
          option.text = `Cámara ${index + 1}`;
          seleccionCamara.appendChild(option);
        });

        // Iniciar la transmisión con la primera cámara
        const defaultDeviceId = videoDevices[0].deviceId;
        startStream(defaultDeviceId);
        seleccionCamara.value = defaultDeviceId; // Seleccionar la primera cámara en el combobox
      } else {
        console.error("No se encontraron cámaras disponibles.");
      }

      // Iniciar la transmisión cuando el usuario seleccione una cámara
      seleccionCamara.addEventListener("change", function () {
        const selectedDeviceId = seleccionCamara.value;
        startStream(selectedDeviceId);
      });
    })
    .catch(function (error) {
      console.error("Error al enumerar dispositivos: ", error);
    });
}

// Función para iniciar la transmisión con el dispositivo seleccionado
function startStream(deviceId) {
  const constraints = {
    video: { deviceId: deviceId },
  };

  navigator.mediaDevices
    .getUserMedia(constraints)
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

// funciones para empleado

// validacion de datos del formulario
function validar() {
  let dui = $("#dui").val();
  let nombres = $("#nombres").val();
  let apellidos = $("#apellidos").val();
  let telefono = $("#telefono").val();
  let correo = $("#correo").val();
  let baccion = $("#baccion").val();
  let foto = $seleccionArchivos.files[0];
  let urlFoto = $("#urlFoto").val();
  let opcion = "registro";

  let datos = new FormData();
  datos.append("dui", dui);
  datos.append("nombres", nombres);
  datos.append("apellidos", apellidos);
  datos.append("telefono", telefono);
  datos.append("correo", correo);
  datos.append("baccion", baccion);
  datos.append("foto", foto);
  datos.append("urlFoto", urlFoto);
  datos.append("opcion", opcion);

  // nombre no permitan numeros
  if ($("#nombres").val() == "") {
    mostrarMensaje("Campos Vacios", "Nombres", "error", "", 400);
    document.getElementById("nombres").focus();
    document.getElementById("nombres").style.border = "1px solid red";
  } else if (!testText($("#nombres").val())) {
    mostrarMensaje("Nombre", "Debe Tener Solo letras", "error", "", 800);
    document.getElementById("nombres").style.border = "1px solid red";
  } else if (fntNombreValidate($("#nombres").val()) == false) {
    mostrarMensaje("Nombre", "Campo Incorrecto", "error", "", 800);
    document.getElementById("nombres").style.border = "1px solid red";
  } else if ($("#apellidos").val() == "") {
    document.getElementById("nombres").style.border = "";

    mostrarMensaje("Campos Vacios", "Apellidos", "error", "", 800);
    document.getElementById("apellidos").focus();
    document.getElementById("apellidos").style.border = "1px solid red";
  }else if ($("#telefono").val() == "") {
   

    mostrarMensaje("Campos Vacios", "Telefono", "error", "", 800);
    document.getElementById("telefono").focus();
    document.getElementById("apellidos").style.border = "1px solid red";
  } else if (!testText($("#apellidos").val())) {
    mostrarMensaje("Apellidos", "Debe Tener Solo letras", "error", "", 800);
    document.getElementById("apellidos").style.border = "1px solid red";
  } else if (fntNombreValidate($("#apellidos").val()) == false) {
    mostrarMensaje("Nombre", "Campo Incorrecto", "error", "", 800);
    document.getElementById("apellidos").style.border = "1px solid red";
  } else if ($("#correo").val() == "") {
    mostrarMensaje("Campos Vacios", "Correo Electronico", "error", "", 800);
    document.getElementById("correo").style.border = "1px solid red";
  } else if (fntEmailValidate($("#correo").val()) == false) {
    mostrarMensaje("Entrada", "Correo Electronico no valido", "error", "", 800);
    document.getElementById("correo").style.border = "1px solid red";
  } else if (cambioDeCorreo() === true) {
    //existensia de usuario
    mostrarMensaje("error", "Corre ya existe", "error", "", 400);
    document.getElementById("correo").focus();
    document.getElementById("correo").style.border = "1px solid red";
  } else if ($("#dui").val().length < 10) {
    mostrarMensaje(
      "Documento Unico de Identidad",
      "incompleto",
      "error",
      "",
      800
    );
    document.getElementById("dui").style.border = "1px solid red";
  } else {
    $.ajax({
      data: datos,
      url: "../controladores/DAODonante.php",
      method: "POST",
      dataType: "JSON",
      processData: false,
      contentType: false,
      success: function (response) {
        if (response[0] == "NO") {
          mostrarMensaje("System!", response[1], "error");
        } else {
          mostrarMensaje(
            "Guardado",
            response[1],
            "success",
            "../view/registroDonante.php",
            800
          );
        }
      },
    });
  }
}
function cambioDeCorreo() {
  //validar existencia de el usuario

  var correo = $("#correo").val();
  var correoOriginal = $("#correoD").val();

  // Verifica si el nombre de usuario editado es igual al nombre de usuario original
  if (correo === correoOriginal) {
    return false; // Permite que la validación pase si el nombre de usuario no se ha cambiado
  }

  // Realizar una solicitud AJAX al servidor para verificar el usuario
  $.ajax({
    type: "POST", // Puedes usar POST o GET según tu preferencia
    dataType: "JSON",
    url: "../controladores/DAODonante.php", // Reemplaza con la URL de tu script PHP
    data: { correo: correo, opcion: "existeCorreo" },
    success: function (response) {
      if (response[0] == "NO") {
        return false;
      } else {
        mostrarMensaje("Error", response[1], "error", "", 800);
        var input = document.getElementById("correo");
        // Selecciona todo el contenido del campo de entrada
        input.select();
        return true;
      }
    },
  });
}
function editarRecibo(id) {
  //carga la vista con el empleado cargado
  location.href = "registroDonante.php?id=" + id;
}

function mostrarMensaje(titulo, texto, tipo, pagina, tiempo) {
  Swal.fire(titulo, texto, tipo);
  if (tipo != "error")
    //success, error, info
    setTimeout("location.href='" + pagina + "'", tiempo);
}

function fntEmailValidate(email) {
  var stringEmail = new RegExp(
    /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/
  );
  if (stringEmail.test(email) == false) {
    return false;
  } else {
    return true;
  }
}
function fntNombreValidate(email) {
  var stringEmail = new RegExp(
    /^([A-Za-zÑñ]+[áéíóú]?[A-Za-z]*){3,18}\s+([A-Za-zÑñ]+[áéíóú]?[A-Za-z]*){3,18}$/iu
  );
  if (stringEmail.test(email) == false) {
    return false;
  } else {
    return true;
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
    baccionE: id,
    estadoActual: "ACTIVO",
    opcion: "estado",
  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAODonante.php",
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
          "../view/registroDonante.php",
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
    url: "../controladores/DAODonante.php",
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
          "../view/registroDonante.php",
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
    url: "../controladores/DAODonante.php",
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

function confirmacionDelete(id, nombre) {
  Swal.fire({
    title: "Estas seguro de eliminar al empleado " + nombre,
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
