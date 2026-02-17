

// validar fecha no sea mayor que la actual

let today = new Date();
let dd = today.getDate();
let mm = today.getMonth() + 1; //January is 0!
let yyyy = today.getFullYear();
if (dd < 10) {
  dd = '0' + dd
}
if (mm < 10) {
  mm = '0' + mm
}

today = yyyy + '-' + mm + '-' + dd;

let search_date = document.getElementById("fechaMantenimiento");

search_date.max = today;



// funciones para empleado
function validar() {

  let idInventario = $("#idInventario").val();
  let detalleMantenimiento = $("#detalleMantenimiento").val()
  let fechaMantenimiento = $("#fechaMantenimiento").val()
  let baccion = $("#baccion").val()
  let opcion = "registro"

  let datos = new FormData();
  datos.append('idInventario', idInventario);
  datos.append('detalleMantenimiento', detalleMantenimiento);
  datos.append('fechaMantenimiento', fechaMantenimiento);
  datos.append('baccion', baccion);
  datos.append('opcion', opcion);
  if ($("#idInventario").val()  == 0) {
    mostrarMensaje("Campos Vacios", "Seleccione", "error", "", 400);
    document.getElementById("idInventario").focus();
    document.getElementById("idInventario").style.border = "1px solid red";

  }else if ($("#fechaMantenimiento").val() == "") {
    mostrarMensaje("Campos Vacios", "Tiene que seleccionar el campo de fecha", "error", "", 400);
    document.getElementById("fechaMantenimiento").focus();
    document.getElementById("fechaMantenimiento").style.border = "1px solid red";

  }else if ($("#detalleMantenimiento").val() == "") {
    mostrarMensaje("Campos Vacios", "No puede dejar vacio este campo", "error", "", 400);
    document.getElementById("detalleMantenimiento").focus();
    document.getElementById("detalleMantenimiento").style.border = "1px solid red";

  }else{
    $.ajax({
        data: datos,
        url: "../controladores/DAOMantenimiento.php",
        method: "POST",
        dataType: "JSON",
        processData: false,
        contentType: false,
        success: function (response) {
          console.log(response)
          if (response[0] == "NO") {
            mostrarMensaje("System!", response[1], "error");
          } else {
            mostrarMensaje("Guardado", response[1], "success", "../view/mantenimiento.php", 800);
          }
        }
  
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
      url: "../controladores/DAOMantenimiento.php",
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






  function confirmacionDelete(id, nombre) {
    Swal.fire({
      title: 'Estas seguro de eliminar a la adquisición ' + nombre,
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
  ///alerta
  function mostrarMensaje(titulo, texto, tipo, pagina, tiempo) {
    Swal.fire(titulo, texto, tipo);
    if (tipo != "error") //success, error, info
      setTimeout("location.href='" + pagina + "'", tiempo);
  }
  
