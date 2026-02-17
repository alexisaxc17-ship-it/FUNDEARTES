<?php
include("../config/conexion.php");
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
} else {
    $iduser = $_SESSION['id_usuario'];
    $sql = "SELECT
	rol.NombreRol, 
	rol.Nivel AS Nivel, 
	usuario.*, 
	empleado.*
FROM
	usuario
	INNER JOIN
	rol
	ON 
		usuario.idRol = rol.idRol
	INNER JOIN
	empleado
	ON 
		usuario.idEmpleado = empleado.idEmpleado WHERE idUsuario='$iduser'";
    $resultado = $conexion->query($sql);
    $rowUsu = $resultado->fetch_assoc();
    if ($rowUsu['verificado'] == '1' && strcmp($rowUsu['estado'],"ACTIVO") == 0 ) { 
        
        if ($rowUsu['Nivel'] != '1' && $rowUsu['Nivel'] != '3') {
            // Si el usuario no es administrador, redirigir a una página de acceso denegado o mostrar un mensaje de error
            header("Location: index.php"); // Redirigir a una página de acceso denegado
            exit; // Asegurarse de que el script se detenga aquí
        } else {
            if ($rowUsu['Nivel'] === '1') {
                include("../templates/MenuSuperior1.php");
            } else  if ($rowUsu['Nivel'] === '3') {
                include("../templates/MenuSuperior3.php");
            }
        }
 
    } else {?>
        <script>
            location.href = '../controladores/salir.php';
        </script> <?php exit;
    }
}


date_default_timezone_set('America/El_Salvador');


$bandera = isset($_REQUEST["bandera"]) ? $_REQUEST["bandera"] : '';
$baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : ''; // opcion a realizar
$rol = isset($_REQUEST["rol"]) ? $_REQUEST["rol"] : '';
$nombres = isset($_REQUEST["nombresEmpleado"]) ? $_REQUEST["nombresEmpleado"] : '';
$apellidos = isset($_REQUEST["apellidosEmpleado"]) ? $_REQUEST["apellidosEmpleado"] : '';
$foto = isset($_REQUEST["imagenPrevisualizacion"]) ? $_REQUEST["imagenPrevisualizacion"] : '';
$fechaNac = isset($_REQUEST["fechaNacimiento"]) ? $_REQUEST["fechaNacimiento"] : '';
$correo = isset($_REQUEST["correoEmpleado"]) ? $_REQUEST["correoEmpleado"] : '';
$direccion = isset($_REQUEST["direccionEmpleado"]) ? $_REQUEST["direccionEmpleado"] : '';
$cargo = isset($_REQUEST["cargoEmpleado"]) ? $_REQUEST["cargoEmpleado"] : '';


// seleccion de empleado
$idEmpleado = isset($_REQUEST["idEmpleado"]) ? str_replace(" ", "+", $_REQUEST["idEmpleado"]) : ''; // empleado seleccionado desde la tabla empleados o de la lista de empleados disponibles
if (isset($_REQUEST['idEmpleado'])) {

    require "../config/conexion.php";

    $idEmpleado = $desencriptar(str_replace(" ", "+", $_REQUEST["idEmpleado"]));

    $sql = "SELECT
        empleado.*, 
        CONCAT( nombresEmpleado,' ',apellidosEmpleado ) as nombreCompleto,
        cargo.nombreCargo as cargo
        FROM
        empleado
        INNER JOIN
        cargo
        ON 
            empleado.idCargo = cargo.idCargo WHERE idEmpleado=?"; // SQL with parameters

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param('s', $idEmpleado);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($fila = $result->fetch_assoc()) {
        $nombres = $fila['nombresEmpleado'];
        $apellidos = $fila['apellidosEmpleado'];
        $correo = $fila['correoElectronico'];
        $cargo = $fila['idCargo'];
        $foto = $fila['foto'];
        $nombreCompleto = $fila['nombreCompleto'];
        $nombreSeparado = explode(" ", $nombres);
        $apellidoSeparado = explode(" ", $apellidos);
    }
}

//busqueda y obtencion de datos del usuario
$id = isset($_REQUEST["id"]) ? str_replace(" ", "+", $_REQUEST["id"]) : ''; // id del usuario
if (isset($_REQUEST['id']) && $baccion == "") {

    require "../config/conexion.php";

    $id = $desencriptar(str_replace(" ", "+", $_REQUEST["id"]));

    $sql = "SELECT
	usuario.*, 
	rol.NombreRol,CONCAT( nombresEmpleado,' ',apellidosEmpleado ) as nombreCompleto,empleado.*
FROM
	usuario
	INNER JOIN
	rol
	ON 
		usuario.idRol = rol.idRol
	INNER JOIN
	empleado
	ON 
		usuario.idEmpleado = empleado.idEmpleado
         WHERE idUsuario=?"; // SQL with parameters

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param('s', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($fila = $result->fetch_assoc()) {

        $nombres = $fila['nombresEmpleado'];
        $apellidos = $fila['apellidosEmpleado'];
        $usuario = $fila['usuario'];
        $rol = $fila['idRol'];
        $contraseña = $desencriptar(str_replace(" ", "+", $fila['contraseña']));
        $empleado = $fila['idEmpleado'];
        $correo = $fila['correo'];
        $estado = $fila['estado'];
        $nombreSeparado = explode(" ", $nombres);
        $apellidoSeparado = explode(" ", $apellidos);
        $nombreCompleto = $fila['nombreCompleto'];
        $foto = $fila['foto'];
    }
}

?>
<div class="right_col" role="main">
    <div class="">



        <h3>proximamente</h3>

        <?php include("../templates/menuPie.php") ?>