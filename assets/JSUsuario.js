


// funciones para Usuario

function validar() {
  let entrado = $("#entrado").val()
  let empleado = $("#empleado").val()
  let usuario = $("#usuario").val()
  let correo = $("#correo").val()
  let contraseña = $("#pass").val()
  let confirmarContraseña = $("#passRepit").val()
  let rol = $("#rol").val()
  let baccion = $("#baccion").val()
  let opcion = "registro"

  let datos = new FormData();

  console.log();
  datos.append('entrado', entrado);
  datos.append('empleado', empleado);
  datos.append('usuario', usuario);
  datos.append('correo', correo);
  datos.append('contraseña', contraseña);
  datos.append('confirmarContraseña', confirmarContraseña);
  datos.append('rol', rol);
  datos.append('baccion', baccion);
  datos.append('opcion', opcion);



  if (empleado == "") {//empleado no selecionado
    mostrarMensaje("Campos Vacios", "Empleado no Seleccionado", "error", "", 400);
    document.getElementById("empleado").focus();
    document.getElementById("sele").style.border = "1px solid red";

  } else if (usuario == "") {//usuario vacio
    mostrarMensaje("Campos Vacios", "Usuario", "error", "", 400);
    document.getElementById("usuario").focus();
    document.getElementById("usuario").style.border = "1px solid red";
    document.getElementById("sele").style.border = "none";

  } else if (correo == "") {//usuario vacio
    mostrarMensaje("Campos Vacios", "Usuario", "error", "", 400);
    document.getElementById("usuario").focus();
    document.getElementById("usuario").style.border = "1px solid red";
    document.getElementById("sele").style.border = "none";

  }else if (exitenciaCorreoEnEmpleado() == false) {//usuario vacio
   

  } else if (testText($("#usuario").val()) == false) { //formato de usuario
    mostrarMensaje("Usuario", "No cumple con los requisitos", "error", "", 800);
    document.getElementById("usuario").style.border = "1px solid red";

  } else if (validarUsuario() === true) { //existensia de usuario
    mostrarMensaje("error", "Usuario ya existe", "error", "", 400);
    document.getElementById("usuario").focus();
    document.getElementById("usuario").style.border = "1px solid red";

  } else if (contraseña === "") {//empleado no selecionado
    mostrarMensaje("Campos Vacios", "contraseña", "error", "", 400);
    document.getElementById("pass").focus();
    document.getElementById("pass").style.border = "1px solid red";
    document.getElementById("usuario").style.border = "none";

  } else if (checkPasswordStrength(contraseña) < 4) {//empleado no selecionado

    if (contraseña.length < 8) { //mayor de 8 caracteres
      mostrarMensaje("Requisito", "contraseña mayor a 7 caracteres", "error", "", 400);
      document.getElementById("pass").focus();
      document.getElementById("pass").style.border = "1px solid red";


    } else if (!/[!@#$%^&*()_+{}\[\]:;<>,.?~\\-]/.test(contraseña)) {// que contenga un caracter especial
      mostrarMensaje("Requisito", "Al menos un caracter especial ", "error", "", 400);
      document.getElementById("pass").focus();
      document.getElementById("pass").style.border = "1px solid red";


    } else if (!/[A-Z]/.test(contraseña)) {//mayusculas
      mostrarMensaje("Requisito", "Mayuscula en la contraseña", "error", "", 400);
      document.getElementById("pass").focus();
      document.getElementById("pass").style.border = "1px solid red";


    } else if (!/[0-9]/.test(contraseña)) {// Numeros
      mostrarMensaje("Requisito", "Numero en la contaseña", "error", "", 400);
      document.getElementById("pass").focus();
      document.getElementById("pass").style.border = "1px solid red";
    }

  } else if (checkPasswordMatch() === false) {//empleado no selecionado
    mostrarMensaje("Confirmar Contraseña", "direfente", "error", "", 400);
    document.getElementById("passRepit").focus();
    document.getElementById("passRepit").style.border = "1px solid red";
    document.getElementById("pass").style.border = "none";

  } else if (rol > 0) {//empleado no selecionado
    mostrarMensaje("Confirmar Contraseña", "direfente", "error", "", 400);
    document.getElementById("rol").focus();
    document.getElementById("rol").style.border = "1px solid red";
    document.getElementById("passRepit").style.border = "none";

  } else {
    Swal.fire({
      title: 'Registrando Usuario...',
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
      url: "../controladores/DAOUsuario.php",
      method: "POST",
      dataType: "JSON",
      processData: false,
      contentType: false,
      success: function (response) {
       
        if (response[0] == "NO") {
          clearInterval(timerInterval);
          mostrarMensaje("System!", response[1], "error");
        } else {
          mostrarMensaje("Registro Exitoso", response[1], "success", "../view/registroUsuario.php",1000);
        }
      }

    });

  }
}

function exitenciaCorreoEnEmpleado() {//validar existencia del correo que de verdad exita en algun empleado

  var correo = $("#correo").val();
  var empleado = $("#empleado").val();

  

  // Realizar una solicitud AJAX al servidor para verificar el usuario
  $.ajax({
    type: "POST", // Puedes usar POST o GET según tu preferencia
    dataType: "JSON",
    url: "../controladores/DAOEmpleado.php", // Reemplaza con la URL de tu script PHP
    data: { correo: correo,empleado:empleado, opcion: "existeCorreoEmpleado" },
    success: function (response) {
      if (response == "true") {
        return true;
      } else {
        mostrarMensaje("Error", "Correo No pertenese al ningun empleado", "error", "", 800); 
        return false;
      }
    }
  });
}
function validarUsuario() {//validar existencia de el usuario

  var usuario = $("#usuario").val();
  usuario = usuario.toUpperCase();
  var usuarioOriginal = $("#nombreUsu").val();

  // Verifica si el nombre de usuario editado es igual al nombre de usuario original
  if (usuario === usuarioOriginal) {
    return false; // Permite que la validación pase si el nombre de usuario no se ha cambiado
  }
  // Realizar una solicitud AJAX al servidor para verificar el usuario
  $.ajax({
    type: "POST", // Puedes usar POST o GET según tu preferencia
    dataType: "JSON",
    url: "../controladores/DAOUsuario.php", // Reemplaza con la URL de tu script PHP
    data: { usuario: usuario, opcion: "existeUsuario" },
    success: function (response) {
      if (response[0] == "NO") {
        return false;
      } else {
        mostrarMensaje("Error", response[1], "error", "", 800);
        var input = document.getElementById("usuario");
        // Selecciona todo el contenido del campo de entrada
        input.select();
        return true;
      }
    }
  });
}



function comprobarNumeroUsuarios(idRol) {
  // Realizar una solicitud AJAX al servidor para contar el número de usuarios con el mismo rol
  $.ajax({
    type: "POST", // Puedes usar POST o GET según tu preferencia
    dataType: "JSON",
    url: "../controladores/DAOUsuario.php", // Reemplaza con la URL de tu script PHP
    data: { rol: idRol, opcion: "numeroUsuarios" },
    success: function (response) {
      // Verificar el número de usuarios con el mismo rol
      if (response[0] === "NO") {
        mostrarMensaje("Error", response[1], "error", "", 800);
        return false;
      } else {
        if (response[1] === "1") {
          mostrarMensaje("Error", "No puede Eliminar Su Unico Administrador", "error", "", 800);
          return true;
        }
      }
    }
  });

}

function hideStrength() {// ocultar barra de fortaleza de pass
  const progressBar = document.getElementById("password-strength");
  const strengthText = document.getElementById("password-strength-text");
  const progressBarConfir = document.getElementById("password-match");
  const strengthTextConfir = document.getElementById("password-match-text");

  progressBar.style.display = 'none';
  strengthText.style.display = 'none';
  progressBarConfir.style.display = 'none';
  strengthTextConfir.style.display = 'none';
}


var passwordInput = document.getElementById("pass");// input contraseña direrente de espacios

// Agrega un event listener para el evento 'keypress'
passwordInput.addEventListener('keypress', function (e) {
  // Verifica si el primer carácter es un espacio
  if (passwordInput.value.length === 0 && e.key === ' ') {
    e.preventDefault(); // Evita que se escriba el espacio si es el primer carácter
  }
});

// Agrega un event listener para el evento 'input' para verificar espacios en cualquier lugar del texto
passwordInput.addEventListener('input', function (e) {
  if (passwordInput.value.includes(' ')) {
    passwordInput.value = passwordInput.value.replace(/\s/g, ''); // Elimina todos los espacios
  }
});

function checkPasswordStrength(password) { //calculo de nivel de fortaleza

  let strength = 0;

  if (password.length >= 8) { //mayor de 8 caracteres
    strength += 1;

  }
  if (/[!@#$%^&*()_+{}\[\]:;<>,.?~\\-]/.test(password)) {// que contenga un caracter especial
    strength += 1;

  }
  if (/[A-Z]/.test(password)) {//mayusculas
    strength += 1;

  }
  if (/[0-9]/.test(password)) {// Numeros
    strength += 1;

  }
  //crea la barra segun el nivel que presenta en input pass
  const progressBar = document.getElementById("password-strength");
  const strengthText = document.getElementById("password-strength-text");

  progressBar.style.width = `${strength * 20}%`;
  progressBar.className = `progress-bar strength-${strength}`;

  const strengthLabels = ["Muy Débil", "Débil", "Moderada", "Fuerte", "Muy Fuerte"];
  strengthText.textContent = `Nivel de fortaleza: ${strengthLabels[strength]}`;

  // Mostrar u ocultar la barra de progreso y el texto de la leyenda según si el campo de contraseña tiene contenido
  if (password.length > 0) {
    progressBar.style.display = 'block';
    strengthText.style.display = 'block';
  }

  return strength;
}

// Mostrar la barra de progreso y el texto de la leyenda cuando el campo de contraseña recupera el foco
document.getElementById("pass").addEventListener("focus", function () {
  const progressBar = document.getElementById("password-strength");
  const strengthText = document.getElementById("password-strength-text");
  progressBar.style.display = 'block';
  strengthText.style.display = 'block';
});

document.getElementById("passRepit").addEventListener("focus", function () {
  const progressBarconfir = document.getElementById("password-match");
  const strengthTextconfir = document.getElementById("password-match-text");
  progressBarconfir.style.display = 'block';
  strengthTextconfir.style.display = 'block';
});


// confirmar contraseña
function checkPasswordMatch() {
  const password = document.getElementById("pass").value;
  const confirmPassword = document.getElementById("passRepit").value;
  const progressBar = document.getElementById("password-match");
  const strengthText = document.getElementById("password-match-text");

  if (password === confirmPassword) {
    progressBar.style.width = '100%'; // Contraseña coincide, barra verde al 100%
    progressBar.className = 'progress-bar strength-5';
    strengthText.textContent = `Contraseña Confirmanda`;
    return true; // Contraseña coincide

  } else {
    progressBar.style.width = '0%'; // Contraseña no coincide, barra roja al 0%
    progressBar.className = 'progress-bar strength-1';
    strengthText.textContent = `Contraseña no coinciden`;
    return false; // Contraseña coincide
  }
}
// filtra empleados segun la busqueda de la lista empleados 
function filtrarEmpleados() {
  // Obtener el valor del campo de búsqueda
  var input, filter, ul, li, nombre, cargo, i, txtValue;
  input = document.getElementById('busqueda');
  filter = input.value.toUpperCase();
  ul = document.getElementById("lista-empleados");
  li = ul.getElementsByTagName('li');

  // Recorrer todos los elementos de la lista y mostrar u ocultar según el filtro
  for (i = 0; i < li.length; i++) {
    nombre = li[i].getElementsByClassName('nombre')[0];
    cargo = li[i].getElementsByClassName('puesto')[0];
    if (nombre || cargo) {
      txtValueNombre = nombre.textContent || nombre.innerText;
      txtValueCargo = cargo.textContent || cargo.innerText;
      if (txtValueNombre.toUpperCase().indexOf(filter) > -1 || txtValueCargo.toUpperCase().indexOf(filter) > -1) {
        li[i].style.display = "";
      } else {
        li[i].style.display = "none";
      }
    }
  }
}

function capturarDatos(id) { //captura los datos de la listaEmpleados.php
  location.href = "registroUsuario.php?idEmpleado=" + id;

}

function editarRecibo(id) {
  location.href = "registroUsuario.php?id=" + id;
}

function realizarZoom(elemento) {
  elemento.style.transform = "scale(1.1)";
}

function restaurarZoom(elemento) {
  elemento.style.transform = "scale(1)";
}
function testText(txtString) {
  var regex = /^[a-zA-Z]{3,}\s[a-zA-Z]{3,}$/;

  if (regex.test(txtString)) {
    return true;
  } else {
    return false;
  }
}


function bajaEstado(id) {
  var parametros = {
    entrado: $("#entrado").val(),

    baccionE: id,
    estadoActual: 'ACTIVO',
    opcion: "estado",
  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAOUsuario.php",
    type: "post",
    dataType: "json",
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("System!", response[1], "error");
      } else {
        mostrarMensaje("Guardado", response[1], "success", "../view/registroUsuario.php", 800);
      }
    },
  });
}

function altaEstado(id) {
  var parametros = {

    entrado: $("#entrado").val(),
    baccionE: id,
    estadoActual: 'INACTIVO',
    opcion: "estado",

  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAOUsuario.php",
    type: "post",
    dataType: "json",
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("System!", response[1], "error");
      } else {
        mostrarMensaje("Guardado", response[1], "success", "../view/registroUsuario.php", 800);
      }
    }
  });
}



function eliminar(id) {
  var parametros = {
    baccion: id,
    opcion: "eliminar",
  };

  $.ajax({
    data: parametros,
    url: "../controladores/DAOUsuario.php",
    type: "post",
    dataType: "json",
    success: function (response) {
      if (response[0] == "NO") {
        mostrarMensaje("System!", response[1], "error");
      } else {
        mostrarMensaje("Eliminado", response[1], "success", "../view/registroUsuario.php", 800);
      }
    },
  });
}



function confirmacionDelete(id, nombre) {
  Swal.fire({
    title: 'Estas seguro de eliminar ' + nombre,
    text: "No volveras a ver este Usuario",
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


function comparePasswords() {
  var pass1 = document.getElementById("pass").value;
  var pass2 = document.getElementById("passRepit").value;
  var updateButton = document.getElementById("ingresar");

  // Comparar las contraseñas
  if (pass1 === pass2 && pass1.length >= 8) {
      // Las contraseñas coinciden y tienen al menos 8 caracteres de longitud
      updateButton.disabled = false; // Habilitar el botón de actualización
      checkPasswordStrength(pass1); // Evaluar la fortaleza de la contraseña
  } else {
      updateButton.disabled = true; // Deshabilitar el botón de actualización
  }
}

