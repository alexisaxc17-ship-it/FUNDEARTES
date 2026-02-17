//metodos y funciones js paa registros estudiante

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

  if (navigator.mediaDevices && navigator.mediaDevices.enumerateDevices) {
    navigator.mediaDevices
      .enumerateDevices()
      .then(function (devices) {
        const videoDevices = devices.filter(device => device.kind === 'videoinput');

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
      })
      .catch(function (error) {
        console.error("Error al enumerar dispositivos: ", error);
      });
  } else {
    console.error("La API navigator.mediaDevices no está disponible en este navegador.");
  }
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

// inicio funciones de fecha para ver edad del estudiante
//--------------------------------------------------------------------------------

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

let search_date = document.getElementById("fechaNacimiento");

search_date.max = today;

function valida(fecha) {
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
  if (fecha > today) {
    document.getElementById("fechaNacimiento").value = today;
  } else {
    if (calcularEdad(fecha) > 17) {
      document.getElementById("mayor").style.display = "contents";
      document.getElementById("menor").style.display = "none";
    } else {
      document.getElementById("menor").style.display = "contents";
      document.getElementById("mayor").style.display = "none";
    }
  }
}
// fin funciones de fecha para ver edad del estudiante
//--------------------------------------------------------------------------------

// inicio funcion para ver partida de nacimiento estudiantes
//--------------------------------------------------------------------------------
function ver() {
  $("#verFoto").modal("show");
}

function verificacionPartida() {
  if (document.getElementById("presentaPartida").checked == false) {
    document.getElementById("labelPartida").style.display = "none";
  } else {
    document.getElementById("labelPartida").style.display = "contents";
  }
}
// fin funcion para ver partida de nacimiento estudiantes
//--------------------------------------------------------------------------------

// inicio funciones para validar y enviar datos al DAOEstudiantes para guardar o actualizar
//--------------------------------------------------------------------------------
function validar() {
  let bandera = $("#bandera").val();
  let baccion = $("#baccion").val();
  let usu = $("#usu").val();
  // campos segun base de datos
  let nombres = $("#nombresEstudiante").val();
  let apellidos = $("#apellidosEstudiante").val();
  let fechaNac = $("#fechaNacimiento").val();
  let foto = $seleccionArchivos.files[0];
  let fotoPartida = $("#inputImagenPartida")[0].files[0];
  let urlFoto = $("#urlFoto").val();
  let urlFotoPartida = $("#urlFotoPartida").val();
  let lugarTrabajo = $("#lugarTrabajo").val();
  let estadoCivil = $("#estadoCivil").val();
  let detallePadecimientos = $("#detallePadecimientos").val();
  let estado = $("#estado").val();
  let tomo = $("#tomo").val();
  let folio = $("#folio").val();
  let libro = $("#libro").val();
  let certificado = $("#certificado").val();

  //Datos Responsable y familiares
  let convivenciaFamiliar = $("#convivenciaFamiliar").val();
  let nombreMadre = $("#nombreMadre").val();
  let nombrePadre = $("#nombrePadre").val();
  let nombreResponsable = $("#nombreResponsable").val();
  let telefonoResponsable = $("#telefonoResponsable").val();

  //seleccion chexbox
  let partida = "";
  let hermanos = "";
  //chexbox tiene hermanos
  if (document.getElementById("hermanos").checked == false) {
    hermanos = "FALSE";
  } else {
    hermanos = "TRUE";
  }
  //chexbox presenta partida de nacimiento
  if (document.getElementById("presentaPartida").checked == false) {
    partida = "FALSE";
  } else {
    partida = "TRUE";
  }

  //if seccionar campo de direccion segun edad solucion problemas de duplicidad de campos
  let direccion = "";

  if (calcularEdad(fechaNac) > 17) {
    direccion = $("#direccionEstudiantema").val();
  } else {
    direccion = $("#direccionEstudianteme").val();
  }

  //datos extras si el estudiante es mayor de edad
  let dui = $("#dui").val();
  let correo = $("#correoEstudiante").val();

  //asignaturas
  let asignaturasSeleccionadas = mostrarAsignaturasSeleccionadas();

  let opcion = "registro"; //opcion para reconoser procesoa realizar en el DAO
  let datos = new FormData();

  datos.append("bandera", bandera);
  datos.append("baccion", baccion);
  datos.append("usu", usu);
  // campos segun base de datos
  datos.append("nombres", nombres);
  datos.append("apellidos", apellidos);
  datos.append("fechaNac", fechaNac);
  datos.append("foto", foto);
  datos.append("fotoPartida", fotoPartida);

  datos.append("urlFoto", urlFoto);
  datos.append("urlFotoPartida", urlFotoPartida);
  datos.append("lugarTrabajo", lugarTrabajo);
  datos.append("direccion", direccion);
  datos.append("detallePadecimientos", detallePadecimientos);
  datos.append("estado", estado);
  datos.append("libro", libro);
  datos.append("folio", folio);
  datos.append("tomo", tomo);
  datos.append("certificado", certificado);
  datos.append("estadoCivil", estadoCivil);
  datos.append("hermanos", hermanos);
  datos.append("presentaPartida", partida);

  //Datos Responsable y familiares
  datos.append("convivenciaFamiliar", convivenciaFamiliar);
  datos.append("nombreMadre", nombreMadre);
  datos.append("nombrePadre", nombrePadre);
  datos.append("nombreResponsable", nombreResponsable);
  datos.append("telefonoResponsable", telefonoResponsable);

  //Datos en caso el estudiante sea MAYOR de edad
  datos.append("dui", dui);
  datos.append("correo", correo);

  //asignaturas seleccionadas

  datos.append("asignaturas", JSON.stringify(asignaturasSeleccionadas));

  // opcion a realizar por el DAOEstudiante.php
  datos.append("opcion", opcion);

  //validaciones de campos estudiantes * obligatorios
  //--------------------------------------------------------------------------------
  if (nombres == "") {
    //campo vacio
    mostrarMensaje("Campos Vacios", "Nombres", "error", "", 400);
    document.getElementById("nombresEstudiante").focus();
    document.getElementById("nombresEstudiante").style.border = "1px solid red";
  } else if (!testText(nombres)) {
    // solo letras

    document.getElementById("nombresEstudiante").style.border = "1px solid red";
    mostrarMensaje("Nombre", "No debe contener un numeros", "error", "", 800);
  } else if (fntNombreValidate(nombres) == false) {
    document.getElementById("nombresEstudiante").style.border = "1px solid red";
    mostrarMensaje("Nombre", "Campo Incorrecto", "error", "", 800);
  } else if (apellidos == "") {
    document.getElementById("nombresEstudiante").style.border = ""; // valiadacion superior correcta cambia el borde

    mostrarMensaje("Campos Vacios", "Apellidos", "error", "", 800);
    document.getElementById("apellidosEstudiante").focus();
    document.getElementById("apellidosEstudiante").style.border =
      "1px solid red";
  } else if (fntNombreValidate(apellidos) == false) {
    mostrarMensaje("Apellidos", "Campo Incorrecto", "error", "", 800);

    document.getElementById("apellidosEstudiante").style.border =
      "1px solid red";
  } else if (!testText(apellidos)) {
    mostrarMensaje(
      "Apellidos",
      "No debe contener un numeros",
      "error",
      "",
      800
    );
    document.getElementById("apellidosEstudiante").style.border =
      "1px solid red";
  } else if (fechaNac == "") {
    document.getElementById("apellidosEstudiante").style.border = "";

    mostrarMensaje("Campos Vacios", "Fecha Nacimiento", "error", "", 800);
    document.getElementById("fechaNacimiento").focus();
    document.getElementById("fechaNacimiento").style.border = "1px solid red";
  } else if (calcularEdad(fechaNac) < 5) {
    mostrarMensaje("No cumple requitosito", "de Edad", "error", "", 800);
    document.getElementById("fechaNacimiento").style.border =
      "1px solid yellow"; // valiadacion advertencia para no cumple requisito de edad
    document.getElementById("fechaNacimiento").focus();
  } else if (calcularEdad(fechaNac) > 80) {
    mostrarMensaje("No cumple requitosito", "de Edad", "error", "", 800);
    document.getElementById("fechaNacimiento").style.border =
      "1px solid yellow"; // valiadacion advertencia para no cumple requisito de edad
    document.getElementById("fechaNacimiento").focus();
  } else if (estadoCivil == 0) {
    document.getElementById("fechaNacimiento").style.border = "";

    mostrarMensaje("Campos Vacios", "Estado Civil", "error", "", 800);
    document.getElementById("estadoCivil").focus();
    document.getElementById("estadoCivil").style.border = "1px solid red";
  } else if (direccion == "") {
    document.getElementById("estadoCivil").style.border = "";

    document.getElementById("direccionEstudiantema").style.border =
      "1px solid red";
    document.getElementById("direccionEstudianteme").style.border =
      "1px solid red";

    mostrarMensaje("Campos Vacios", "direccion", "error", "", 800);
  } else if (direccion.length < 10) {
    document.getElementById("estadoCivil").style.border = "";
    document.getElementById("direccionEstudiantema").style.border =
      "1px solid red";
    document.getElementById("direccionEstudianteme").style.border =
      "1px solid red";
    mostrarMensaje("Direccion", "deve se mas especipifada", "warning", "", 800);
  } else if (convivenciaFamiliar == 0) {
    document.getElementById("direccionEstudiantema").style.border = "";
    document.getElementById("direccionEstudianteme").style.border = "";

    mostrarMensaje("Campos Vacios", "Convivencia Familiar", "error", "", 800);
    document.getElementById("convivenciaFamiliar").focus();
    document.getElementById("convivenciaFamiliar").style.border =
      "1px solid red";
  } else if (nombreMadre == "") {
    document.getElementById("convivenciaFamiliar").style.border = "";

    mostrarMensaje("Campos Vacios", "Nombre de la madre", "error", "", 800);

    document.getElementById("nombreMadre").focus();
    document.getElementById("nombreMadre").style.border = "1px solid red";
  } else if (!testText(nombreMadre)) {
    // solo letras

    document.getElementById("nombreMadre").style.border = "1px solid red";
    mostrarMensaje(
      "Nombre Madre",
      "No debe contener un numeros",
      "error",
      "",
      800
    );
  } else if (fntNombreValidate(nombreMadre) == false) {
    mostrarMensaje("Nombre de la madre", "Campo Incorrecto", "error", "", 800);
  } else if (nombrePadre == "") {
    document.getElementById("nombreMadre").style.border = "";

    mostrarMensaje("Campos Vacios", "Nombre del Padre", "error", "", 800);
    document.getElementById("nombrePadre").focus();
    document.getElementById("nombrePadre").style.border = "1px solid red";
  } else if (!testText(nombrePadre)) {
    // solo letras

    document.getElementById("nombrePadre").style.border = "1px solid red";
    mostrarMensaje(
      "Nombre Padre",
      "No debe contener un numeros",
      "error",
      "",
      800
    );
  } else if (fntNombreValidate(nombrePadre) == false) {
    mostrarMensaje("Nombre del padre", "Campo Incorrecto", "error", "", 800);
  } else if (lugarTrabajo == "") {
    document.getElementById("nombrePadre").style.border = "";

    mostrarMensaje(
      "Campos Vacios",
      "Lugar de Trabajo o Estudio ",
      "error",
      "",
      800
    );
    document.getElementById("lugarTrabajo").focus();
    document.getElementById("lugarTrabajo").style.border = "1px solid red";
  } else {
    document.getElementById("lugarTrabajo").style.border = "";

    if (calcularEdad($("#fechaNacimiento").val()) > 17) {
      // validacion de correo y dui eso solo en caso de que sea mayor de edad

      if (correo == "") {
        mostrarMensaje("Campos Vacios", "Correo Electronico", "error", "", 800);
        document.getElementById("correoEstudiante").style.border =
          "1px solid red";
      } else if (fntEmailValidate(correo) == false) {
        mostrarMensaje(
          "Entrada",
          "Correo Electronico no valido",
          "error",
          "",
          800
        );
        document.getElementById("correoEstudiante").style.border =
          "1px solid red";
      } else if (dui == "") {
        document.getElementById("correoEstudiante").style.border = "";

        mostrarMensaje(
          "Campos Vacios",
          "Docuemento Unico de Identidad",
          "error",
          "",
          800
        );
        document.getElementById("dui").style.border = "1px solid red";

        //fin validaciones de campos estudiantes * obligatorios
        //--------------------------------------------------------------------------------
      } else {
        document.getElementById("dui").style.border = "";
        $.ajax({
          data: datos,
          url: "../controladores/DAOEstudiante.php",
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
                "../view/registroEstudiante.php",
                800
              );
            }
          },
        });
      }
    } else {
      // datos si es menor de edad se vuelve obligatorio los datos del responsable
      if (nombreResponsable == "") {
        mostrarMensaje("Campos Vacios", "nombre responsable", "error", "", 800);
        document.getElementById("nombreResponsable").style.border =
          "1px solid red";
      } else if (!testText(nombreResponsable)) {
        // solo letras

        document.getElementById("nombreResponsable").style.border =
          "1px solid red";
        mostrarMensaje(
          "Nombre Responsable",
          "No debe contener un numeros",
          "error",
          "",
          800
        );
      } else if (fntNombreValidate(nombreResponsable) == false) {
        mostrarMensaje(
          "Nombre del responsable",
          "Campo Incorrecto",
          "error",
          "",
          800
        );
      } else if (telefonoResponsable == "") {
        document.getElementById("nombreResponsable").style.border = "";
        mostrarMensaje(
          "Campos Vacios",
          "Contacto Responsable",
          "error",
          "",
          800
        );
        document.getElementById("telefonoResponsable").style.border =
          "1px solid red";
        //PRESENTA PARTIDA
      } else if (partida == "TRUE") {
        document.getElementById("telefonoResponsable").style.border = "";

        if (folio == "") {
          mostrarMensaje("Campos Vacios", "folio", "error", "", 800);
          document.getElementById("folio").style.border = "1px solid red";
        } else if (!testEntero(folio)) {
          mostrarMensaje(
            "Dato incorrecto solo numeros",
            "folio",
            "error",
            "",
            800
          );
          document.getElementById("telefonoResponsable").style.border =
            "1px solid red";
        } else if (tomo == "") {
          document.getElementById("folio").style.border = "";
          mostrarMensaje("Campos Vacios", "tomo", "error", "", 800);
          document.getElementById("tomo").style.border = "1px solid red";
        } else if (!testEntero(tomo)) {
          mostrarMensaje(
            "Dato incorrecto solo numeros",
            "tomo",
            "error",
            "",
            800
          );
        } else if (libro == "") {
          document.getElementById("tomo").style.border = "";
          mostrarMensaje("Campos Vacios", "libro", "error", "", 800);
          document.getElementById("libro").style.border = "1px solid red";
        } else if (!testEntero(libro)) {
          mostrarMensaje(
            "Dato incorrecto solo numeros",
            "libro",
            "error",
            "",
            800
          );
        } else if (certificado == "") {
          document.getElementById("libro").style.border = "";
          mostrarMensaje("Campos Vacios", "certificado", "error", "", 800);
          document.getElementById("certificado").style.border = "1px solid red";
        } else if (!testEntero(certificado)) {
          mostrarMensaje(
            "Dato incorrecto solo numeros",
            "certificado",
            "error",
            "",
            800
          );
        } else {
          $.ajax({
            data: datos,
            url: "../controladores/DAOEstudiante.php",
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
                  "../view/registroEstudiante.php",
                  800
                );
              }
            },
          });
        }
      } else {
        document.getElementById("telefonoResponsable").style.border = "";
        $.ajax({
          data: datos,
          url: "../controladores/DAOEstudiante.php",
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
                "../view/registroEstudiante.php",
                800
              );
            }
          },
        });
      }
    }
  }
}
// fin funciones para validar y enviar datos al DAOEstudiantes para guardar o actualizar
//--------------------------------------------------------------------------------

//funciones para validar correo electronico
//--------------------------------------------------------------------------------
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
//fin de la funcion que valida el email

//funciones para validar formato del nombre del estudiante
//--------------------------------------------------------------------------------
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
//Fin de la función que valida el nombre del estudiante

//funciones para validar y calcular edad
//--------------------------------------------------------------------------------
function testEntero(intCant) {
  var intCantidad = new RegExp(/^([0-9])*$/);
  if (intCantidad.test(intCant)) {
    return true;
  } else {
    return false;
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
//Fin de las funciones para validar y calcular edad

//funciones para dar de baja y alta a un estudiante
//--------------------------------------------------------------------------------
function bajaEstado(id) {
  var parametros = {
    usu: $("#usu").val(),
    baccionE: id,
    estadoActual: "ACTIVO",
    opcion: "estado",
  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAOEstudiante.php",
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
          "../view/registroEstudiante.php",
          800
        );
      }
    },
  });
}
function altaEstado(id) {
  var parametros = {
    usu: $("#usu").val(),
    baccionE: id,
    estadoActual: "INACTIVO",
    opcion: "estado",
  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAOEstudiante.php",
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
          "../view/registroEstudiante.php",
          800
        );
      }
    },
  });
}
//fin funciones para dar de baja y alta a un estudiante
//--------------------------------------------------------------------------------

//inicio funcion para eliminar a un estudiante
//--------------------------------------------------------------------------------
function eliminar(id) {
  var parametros = {
    baccion: id,
    opcion: "eliminar",
  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAOEstudiante.php",
    type: "post",
    dataType: "json",
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("System!", response[1], "error");
      } else {
        mostrarMensaje(
          "Eliminado",
          response[1],
          "success",
          "../view/registroEstudiante.php",
          800
        );
      }
    },
  });
}
function confirmacionDelete(id, nombre) {
  Swal.fire({
    title: "Estas seguro de eliminar a " + nombre,
    text: "No volveras a ver este registro",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "SI, BORRALO",
  }).then((result) => {
    if (result.isConfirmed) {
      eliminar(id);
    }
  });
}
//fin funcion para elimninar a un estudiante

//inicio funcion para contactos de un estudiante
//--------------------------------------------------------------------------------
function validarTelefonos(idEstudiante) {
  var parametros = {
    usu: $("#usu").val(),
    numeroTelefono: $("#telefono" + idEstudiante).val(),
    idEstudiante: idEstudiante,
    opcion: "registroTelefono",
  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAOEstudiante.php",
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
          "../view/registroEstudiante.php",
          800
        );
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
    url: "../controladores/DAOEstudiante.php",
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
    url: "../controladores/DAOEstudiante.php",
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
// fin funciones contactos estudiantes
//-----------------------------------------------------------------------------

///alerta
function mostrarMensaje(titulo, texto, tipo, pagina, tiempo) {
  Swal.fire(titulo, texto, tipo);
  if (tipo != "error")
    //success, error, info
    setTimeout("location.href='" + pagina + "'", tiempo);
}

// inicio funciones para asginaturas estudiantes
//--------------------------------------------------------------------------------
$(document).ready(function () {
  // Variable global para almacenar las asignaturas seleccionadas
  var asignaturasSeleccionadas = [];

  var tablaAsignaturas = $("#tablaAsignaturas").DataTable({
    searching: true, // Permitir búsqueda
  });

  // Agregar evento de cambio en el componente de búsqueda
  $("#busquedaAsignatura").on("keyup", function () {
    tablaAsignaturas.search(this.value).draw();
  });

  // Inicializar Select2
  $(".select2").select2({
    placeholder: "Selecciona una asignatura",
    allowClear: true, // Permitir deselección
  });

  // Al hacer clic en el botón "Guardar y Cerrar"
  $("#guardarCerrarBtn").on("click", function () {
    mostrarAsignaturasSeleccionadas();
  });

  // Al cambiar el estado de un checkbox
  $(".asignatura-checkbox").on("change", function () {
    actualizarAsignaturasSeleccionadas();
  });

  function actualizarAsignaturasSeleccionadas() {
    // Obtener las asignaturas seleccionadas actualmente
    asignaturasSeleccionadas = [];
    $(".asignatura-checkbox:checked").each(function () {
      var idAsignatura = $(this).val();
      var nombreAsignatura = asignaturasMap[idAsignatura];
      asignaturasSeleccionadas.push(nombreAsignatura);
    });

    // Validar el límite de 3 asignaturas
    if (asignaturasSeleccionadas.length >= 3) {
      // Deshabilitar los checkboxes no seleccionados
      $(".asignatura-checkbox:not(:checked)").prop("disabled", true);
    } else {
      // Restablecer el estado de todos los checkboxes
      $(".asignatura-checkbox").prop("disabled", false);
    }
  }
  $(document).keydown(function (e) {
    if (e.key === "Escape") {
      // Evitar que la tecla "Esc" cierre el modal
      e.preventDefault();
      mostrarAsignaturasSeleccionadas();
    }
  });
  function mostrarAsignaturasSeleccionadas() {
    // Actualizar la lista de asignaturas seleccionadas en el contenedor
    var listaAsignaturasSeleccionadas = $("#listaAsignaturasSeleccionadas");
    listaAsignaturasSeleccionadas.empty(); // Limpiar la lista antes de agregar nuevas asignaturas

    if (asignaturasSeleccionadas.length > 0) {
      $.each(asignaturasSeleccionadas, function (index, asignatura) {
        listaAsignaturasSeleccionadas.append("<li>" + asignatura + "</li>");
      });
      $("#mensajeSinAsignaturas").hide();
      $("#mensajeAsignaturasSeleccionadas").show();
    } else {
      $("#mensajeSinAsignaturas").show();
      $("#mensajeAsignaturasSeleccionadas").hide();
    }

    // Mostrar u ocultar el contenedor según si hay asignaturas seleccionadas
    if (asignaturasSeleccionadas.length > 0) {
      $("#asignaturas_seleccionadas_container").show();
    } else {
      $("#asignaturas_seleccionadas_container").hide();
    }

    // Cerrar el modal
    $("#asignaturaModal").modal("hide");
  }
});
function mostrarAsignaturasSeleccionadas() {
  var asignaturasSeleccionadas = [];

  // Recorrer las filas de la tabla para obtener las asignaturas seleccionadas
  $(".asignatura-checkbox:checked").each(function () {
    var idAsignatura = $(this).val();
    var nombreAsignatura = asignaturasMap[idAsignatura]; // Obtener el nombre a partir del mapeo
    asignaturasSeleccionadas.push({
      id: idAsignatura,
      nombre: nombreAsignatura,
    });
  });

  // Actualizar la lista de asignaturas seleccionadas en el contenedor
  var listaAsignaturasSeleccionadas = $("#listaAsignaturasSeleccionadas");
  listaAsignaturasSeleccionadas.empty(); // Limpiar la lista antes de agregar nuevas asignaturas

  if (asignaturasSeleccionadas.length > 0) {
    $.each(asignaturasSeleccionadas, function (index, asignatura) {
      listaAsignaturasSeleccionadas.append(
        "<li>" + asignatura.nombre + "</li>"
      );
    });
  }

  return asignaturasSeleccionadas; // Devolver las asignaturas seleccionadas
}

