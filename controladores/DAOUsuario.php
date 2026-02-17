<?php
include "../config/conexion.php";
include "enviar_correo.php";
$opcion = isset($_REQUEST["opcion"]) ? $_REQUEST["opcion"] : "";


if ($opcion == 'registro') {
    $entrado = isset($_REQUEST["entrado"]) ? $_REQUEST["entrado"] : "";

    $empleado = isset($_REQUEST["empleado"]) ? $_REQUEST["empleado"] : "";
    $usu = mysqli_real_escape_string($conexion, isset($_REQUEST["usuario"]) ? $_REQUEST["usuario"] : "");
    $correo = mysqli_real_escape_string($conexion, isset($_REQUEST["correo"]) ? $_REQUEST["correo"] : "");
    $contra = mysqli_real_escape_string($conexion, isset($_REQUEST["contraseña"]) ? $_REQUEST["contraseña"] : "");
    $rol = isset($_REQUEST["rol"]) ? $_REQUEST["rol"] : "";
    $token = sha1(rand(0, 1000));
    $baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : "";



    if (empty($baccion)) {

        if (empty($empleado)) {
            $response = ["NO", "Seleccione un Empleado"];
        } else if (empty($usu)) {
            $response = ["NO", "Seleccione un Empleado"];
        } else if (buscarUsuario($usu, $baccion) == 1) {
            $response = ["NO", "Nombre de Usuario ya esta registrado"];
        } else if (empty($correo)) {
            $response = ["NO", "Correo Vacio"];
        } else if (empty($contra)) {
            $response = ["NO", "Contraseña Vacia"];
        } else if (!preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*[!@#$%^&*()_+{}\[\]:;<>,.?~\\-])(.{8,})$/', $contra)) {
            $response = ["NO", "contraseña no cumple los requisitos"];
        } else if (strcmp($rol, 0) == 0) {
            $response = ["NO", "Nivel de Acceso no seleccionado"];
        } else {



            include "../config/conexion.php";

            $contraEncryp = $encriptar($contra);
            $conexion->query("START TRANSACTION");

            $usuario = strtoupper($usu);
            $codigo = genera_codigo($usu);
            $estado = "ACTIVO";

            $resultado = $conexion->prepare("INSERT INTO usuario(idUsuario,usuario,correo,contraseña,idEmpleado,idRol,estado,Token,bitacora,verificado) VALUES(?,?,?,?,?,?,?,?,?,0)");

            $resultado->bind_param('sssssssss', $codigo, $usu, $correo, $contraEncryp, $empleado, $rol, $estado, $token,$entrado);
            if ($resultado->execute()) {
                $conexion->commit();
                // redaccion de correo enviado al correo electronico
                $para_usuario =    $correo;
                $asunto = '@FundeArtes Verifica tu cuenta';
                $mensaje = 'Hola ' . $usu . ' Se ha registrado un usuario en nuestro sistema!
                Por favor confirma tu cuenta haciendo click en este enlace:<br/>
                <a href="https://fundeartes.sistemascsc.com/controladores/activar_correo.php?email=' . $correo . '&token=' . $token .' "><b> Click aqui verificar su Usuario</b></a>';
                

                sendEmail($para_usuario, $asunto, $mensaje);
                $response = ["SI", "Registro Exitoso $usu, Se a enviado un correo, por favor pedir al empleado que confirme su Usuario desde $correo"];
            } else {
                $conexion->rollback();
                $response = ["NO", "Error de almacenamiento"];
            }
        }
    } else {

        // MODIFICAR 
        if (empty($empleado)) {
            $response = ["NO", "Seleccione un Empleado"];
        } else if (empty($correo)) {
            $response = ["NO", "Correo Vacio"];
        } else if (empty($contra)) {
            $response = ["NO", "Contraseña Vacia"];
        } else if (!preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*[!@#$%^&*()_+{}\[\]:;<>,.?~\\-])(.{8,})$/', $contra)) {
            $response = ["NO", "contraseña no cumple los requisitos"];
        } else if (strcmp($rol, 0) == 0) {
            $response = ["NO", "Nivel de Acceso no seleccionado"];
        } else if (empty($usu)) {
            $response = ["NO", "Seleccione un Empleado"];
        } else {
            if (buscarUsuario($usu, $baccion) == 0) {
                if (buscarUsuario($usu, '') == 1) {
                    $response = ["NO", "Nombre Usuario ya esta registrado"];
                } else {
                    include "../config/conexion.php";
                    $contraEncryp = $encriptar($contra);
                    $conexion->query("START TRANSACTION");


                    $usu = strtoupper($usu);
                    $resultado = $conexion->prepare("UPDATE usuario set usuario=?,contraseña=?,idRol=?, bitacora=? where idUsuario=?");

                    $resultado->bind_param('sssss', $usu, $contraEncryp, $rol,$entrado, $baccion);

                    if ($resultado->execute()) {
                        $conexion->commit();
                        $response = ["SI", "Datos Actualizados"];
                    } else {
                        $conexion->rollback();
                        $response = ["NO", "Error de Almacenamiento"];
                    }
                }
            } else {
                include "../config/conexion.php";
                $contraEncryp = $encriptar($contra);
                $conexion->query("START TRANSACTION");


                $usu = strtoupper($usu);
                $resultado = $conexion->prepare("UPDATE usuario set usuario=?,contraseña=?,idRol=?, bitacora=? where idUsuario=?");

                $resultado->bind_param('sssss', $usu, $contraEncryp, $rol,$entrado, $baccion);

                if ($resultado->execute()) {
                    $conexion->commit();
                    $response = ["SI", "Datos Actualizados"];
                } else {
                    $conexion->rollback();
                    $response = ["NO", "Error de Almacenamiento"];
                }
            }
        }
    }

    echo json_encode($response);
}
if ($opcion == 'existeCorreoEmpleado') {

    $cor = isset($_POST["correo"]) ? $_POST["correo"] : "";
    $emp = isset($_POST["empleado"]) ? $_POST["empleado"] : "";
    include "../config/conexion.php";
    $conexion->query("START TRANSACTION");

    $sql = "SELECT * from empleado  where idEmpleado='$emp'";
    $result = mysqli_query($conexion, $sql);

    $result = $conexion->query($sql);
    $fila = $result->num_rows;

    if (($fila) > 0) {
        $fila = $result->fetch_assoc();
        if (strcmp($fila['correoElectronico'], $correo) == 0) {
            return true; //nel correo si existe en un empleado
            $response="true";
        } else {
            $response="false";
            return false; // huvieron cambios en el correo generamos un nuevo cambio token y quitamos  el verificado verificado
        }

        echo json_encode($response);
    }
}
if ($opcion == 'existeUsuario') {

    $usu = isset($_POST["usuario"]) ? $_POST["usuario"] : "";
    include "../config/conexion.php";
    $conexion->query("START TRANSACTION");

    $sql = "SELECT * from usuario  where usuario='$usu'";
    $result = mysqli_query($conexion, $sql);
    if (mysqli_num_rows($result) > 0) {
        $response = ["SI", "Usuario ya Existe"];
    } else {
        $response = ["NO"];
    }

    echo json_encode($response);
}
if ($opcion == 'numeroUsuarios') {

    $rol = isset($_POST["rol"]) ? $_POST["rol"] : "";
    include "../config/conexion.php";
    $conexion->query("START TRANSACTION");

    $sql = "SELECT
    COUNT(*) AS numUsuarios
    FROM
        usuario
        INNER JOIN
        rol
        ON 
            usuario.idRol = rol.idRol
            
             WHERE Nivel='$rol'";
    $result = mysqli_query($conexion, $sql);
    if ($result) {
        $fila = $result->fetch_assoc();
        $numUsuarios = $fila['numUsuarios'];
        $response = ["SI", $numUsuarios];
    } else {
        $response = ["NO", "Error En el paramtro recibido"];
    }

    echo json_encode($response);
}


if ($opcion == 'eliminar') {

    $baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : "";

    if (empty($baccion)) {

        $response = ["NO", "No entra"];
    } else {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $resultado = $conexion->prepare("DELETE FROM usuario where idUsuario=?");

        $resultado->bind_param('s', $baccion);

        if ($resultado->execute()) {
            $conexion->commit();
            $response = ["SI", "Datos ELIMINADOS  con exito"];
        } else {
            $conexion->rollback();
            $response = ["NO", "Error de Almacenamiento"];
        }
    }


    echo json_encode($response);
}
if ($opcion == 'estado') {
    $entrado = isset($_REQUEST["entrado"]) ? $_REQUEST["entrado"] : "";

    $id = isset($_REQUEST["baccionE"]) ? ($_REQUEST["baccionE"]) : '';
    $estadoActual = isset($_REQUEST["estadoActual"]) ? $_REQUEST["estadoActual"] : '';

    if (empty($estadoActual) || empty($id)) {
        $response = ["NO", "Error al Actualizar Estado"];
    } else {

        if (strcmp($estadoActual, "ACTIVO") == 0) {

            include "../config/conexion.php";
            $conexion->query("START TRANSACTION");

            $resultado = $conexion->prepare("UPDATE usuario SET estado='INACTIVO',bitacora=? where idUsuario=?");

            $resultado->bind_param('ss', $entrado,$id);

            if ($resultado->execute()) {
                $conexion->commit();
                $response = ["SI", "Estado Actualizado Correctamente"];
            } else {
                $conexion->rollback();
                $response = ["NO", "Error de Almacenamiento"];
            }
        } else {

            include "../config/conexion.php";
            $conexion->query("START TRANSACTION");
            $resultado = $conexion->prepare("UPDATE usuario SET estado='ACTIVO',bitacora=? where idUsuario=?");

            $resultado->bind_param('ss', $entrado,$id);

            if ($resultado->execute()) {
                $conexion->commit();
                $response = ["SI", "Estado Actualizado Correctamente"];
            } else {
                $conexion->rollback();
                $response = ["NO", "Error de Almacenamiento"];
            }
        }



        echo json_encode($response);
    }
}




function genera_codigo($cadena)
{

    $caracteres = array("0", "1", "2", "3", "4", "5", "6", "7", "8", "9");

    if (strpos($cadena, " ")) {
        $separador = " ";
        $codigo = "";
        $separada = explode($separador, $cadena);

        for ($i = 0; $i <= sizeof($separada) - 1; $i++) {
            $codigo .= substr($separada[$i], 0, 1);
        }
    } else {

        $codigo = substr($cadena, 0, 2);
    }

    for ($i = 1; $i <= 3; $i++) {
        $codigo .= $caracteres[numero_aleatorio(0, 9)];
    }

    return $codigo;
}

function numero_aleatorio($ninicial, $nfinal)
{
    $numero = rand($ninicial, $nfinal);

    return $numero;
}


function buscarUsuario($nombre, $baccion)
{

    if (empty($baccion)) {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $sql = "SELECT * from usuario  where usuario='$nombre'";
        $result = mysqli_query($conexion, $sql);
        if (mysqli_num_rows($result) > 0) {
            return 1;
            $conexion->rollback();
        } else {
            return 0;
            $conexion->commit();
        }
    } else {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");
        $sql = "SELECT * from usuario  where idUsuario='$baccion' and usuario='$nombre' ";
        $result = mysqli_query($conexion, $sql);
        if (mysqli_num_rows($result) > 0) {
            //si mayor que 0 no habido cambios en los nombres debe deja insertar

            return 1;
            $conexion->commit();
        }
    }
}
