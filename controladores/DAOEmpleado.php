<?php
$opcion = isset($_REQUEST["opcion"]) ? $_REQUEST["opcion"] : "";

if ($opcion == 'buscar') {

    $dui = isset($_REQUEST["dui"]) ? $_REQUEST["dui"] : "";
    include "../config/conexion.php";
    $sql = "SELECT * FROM empleados where dui=?";
    $stmt = $bd->prepare($sql);
    $stmt->execute("s", $dui);;
    $result = $stmt->get_result();

    if ($result) {
        while ($fila = $result->fetch_object()) {
            $datos[] = $fila;
        }
        echo json_encode($datos);
    }

    //echo json_encode($response);
}

if ($opcion == 'registro') {
    $usu = isset($_REQUEST["usu"]) ? ($_REQUEST["usu"]) : '';
    $dui = isset($_REQUEST["dui"]) ? ($_REQUEST["dui"]) : '';
    $nombres = isset($_REQUEST["nombres"]) ? $_REQUEST["nombres"] : '';
    $apellidos = isset($_REQUEST["apellidos"]) ? $_REQUEST["apellidos"] : '';
    $correo = isset($_REQUEST["correo"]) ? $_REQUEST["correo"] : '';
    $direccion = isset($_REQUEST["direccion"]) ? $_REQUEST["direccion"] : '';
    $fechaNac = isset($_REQUEST["fechaNac"]) ? $_REQUEST["fechaNac"] : '';
    $cargo = isset($_REQUEST["cargo"]) ? $_REQUEST["cargo"] : '';
    $especialidades = isset($_REQUEST["especialidades"]) ? $_REQUEST["especialidades"] : '';
    $baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : "";
    $urlFoto = isset($_REQUEST["urlFoto"]) ? $_REQUEST["urlFoto"] : ""; //foto actual del empleado
    $foto = isset($_FILES['foto']) ? $_FILES['foto'] : '';
    $correoActual = $correo;

    $especialidades = explode(", ", $_REQUEST["especialidades"]);
    include "enviar_correo.php";
    if (empty($baccion)) {

        if (empty($foto) || empty($dui) || empty($nombres) || empty($apellidos) || empty($correo) || empty($fechaNac) || empty($direccion) ||  empty($cargo) || strcmp($cargo, 0) == 0) {
            $response = ["NO", "Rellene los campos (*) antes de continuar"];
        } else if (validacionNombre($nombres) == false) {
            $response = ["NO", "El nombre no es valido"];
        } else if (validacionNombre($apellidos) == false) {
            $response = ["NO", "El apellido no es valido"];
        } else if (validarExistenciaDui($dui, $baccion) == 1) {  //metodo retorna 1 si existe dui
            $response = ["NO", "El DUI ingresado ya existe"];
        } else if (validarExistenciaDui($correo, $baccion) == 1) {  //metodo retorna 1 si existe correo
            $response = ["NO", "El correo ingresado ya existe"];
        } else {

            $nombres = strtoupper($nombres);
            $apellidos = strtoupper($apellidos);

            $idEmpleado = genera_codigo($apellidos);

            $estado = "ACTIVO";


            $imgNombre = 'emp_' . $idEmpleado . '_' . md5(date('d-m-Y H:i:s')) . '.jpg';
            $urlcorta = '/assets/fotos/empleados/' . $imgNombre;
            $url = $_SERVER['DOCUMENT_ROOT'] . '/fundeartes.sistemascsc.com' . $urlcorta;
            try {
                $subir_imagen = subir_imagen($foto, $url);
            } catch (Exception $e) {
                die();
            }

            // AGREGAR EMPLEADO
            include "../config/conexion.php";

            $conexion->query("START TRANSACTION");

            $resultado = $conexion->prepare("INSERT INTO empleado(idEmpleado, nombresEmpleado, apellidosEmpleado, dui, correoElectronico, estado, direccion, fechaNacimiento, idCargo,foto,bitacora) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
            $resultado->bind_param('sssssssssss', $idEmpleado, $nombres, $apellidos, $dui, $correo, $estado, $direccion, $fechaNac, $cargo, $urlcorta,$usu);


            if ($resultado->execute()) {
                $conexion->commit();

                if ($especialidades[0] != "null") {
                    include "../config/conexion.php";
                    $conexion->query("START TRANSACTION");


                    foreach ($especialidades as $id) {

                        $resultadoE = $conexion->prepare("INSERT INTO empleado_especialidad (idEmpleado, idEspecialidad) VALUES(?,?)");
                        $resultadoE->bind_param('ss', $idEmpleado, $id);
                        if ($resultadoE->execute()) {
                            $conexion->commit();
                            $response = ["SI", "Datos Guardados"];
                            
                        } else {
                            $conexion->rollback();
                            $response = ["NO", "Error de Almacenamiento"];
                        }
                    }
                }
                $response = ["SI", "Datos Guardados"];
            } else {
                $conexion->rollback();
                $response = ["NO", "Error de Almacenamiento"];
            }
        }
    } else {

        if (empty($dui) || empty($nombres) || empty($apellidos) || empty($correo) || empty($fechaNac) || empty($direccion) ||  empty($cargo) || strcmp($cargo, 0) == 0) {
            $response = ["NO", "Rellene los campos (*) antes de continuar"];
        } else if (validacionNombre($nombres) == false) {
            $response = ["NO", "El nombre no es valido"];
        } else if (validacionNombre($apellidos) == false) {
            $response = ["NO", "El apelliido no es valido"];
        } else {

            if (validarExistenciaDui($dui, $baccion) == 0) { //metodo retorna 1 si no hay cambios en el dui actual en pantalla = a dui en base

                if (validarExistenciaDui($dui, '') == 1) {
                    $response = ["NO", "El DUI ingresado ya existe"];
                } else {

                    if (empty($foto)) {
                        $urlcorta = $urlFoto;
                    } else {
                        $imgNombre = 'emp_' . $baccion . '_' . md5(date('d-m-Y H:i:s')) . '.jpg';
                        $urlcorta = '/assets/fotos/empleados/' . $imgNombre;
                        $url = $_SERVER['DOCUMENT_ROOT'] . '/fundeartes.sistemascsc.com' . $urlcorta;
                        try {
                            $subir_imagen = subir_imagen($foto, $url);
                        } catch (Exception $e) {
                            die();
                        }
                    }

                    include "../config/conexion.php";
                    $conexion->query("START TRANSACTION");

                    $nombres = strtoupper($nombres);
                    $apellidos = strtoupper($apellidos);
                    $cambio = cambioCorreoUsuario($correo, $baccion);
                    $resultado = $conexion->prepare(" UPDATE empleado SET nombresEmpleado=?, apellidosEmpleado=?, dui=?, correoElectronico=?, direccion=?, fechaNacimiento=?,idCargo=?,foto=? ,bitacora=? WHERE idEmpleado=?");
                    $resultado->bind_param('ssssssssss', $nombres, $apellidos, $dui, $correo, $direccion, $fechaNac, $cargo, $urlcorta,$usu, $baccion);

                    if ($resultado->execute()) {
                        $conexion->commit();

                        if ($especialidades[0] != "null") {
                            include "../config/conexion.php";

                            //eliminamos las especialidades previas para insertar las nuevas y evitar duplicidad de datos
                            $conexion->query("DELETE FROM empleado_especialidad WHERE idEmpleado=$baccion");

                            $conexion->query("START TRANSACTION");


                            foreach ($especialidades as $id) {

                                $resultadoE = $conexion->prepare("INSERT INTO empleado_especialidad (idEmpleado, idEspecialidad) VALUES(?,?)");
                                $resultadoE->bind_param('ss', $baccion, $id);
                                if ($resultadoE->execute()) {
                                    $conexion->commit();
                                    $response = ["SI", "Datos Guardados"];
                                } else {
                                    $conexion->rollback();
                                    $response = ["NO", "Error de Almacenamiento"];
                                }
                            }
                        }
                        if ($cambio) {

                            $sql = "SELECT
                             usuario.idUsuario, 
                             usuario.usuario, 
                             usuario.correo, 
                             usuario.Token
                         FROM
                             usuario
                             INNER JOIN
                             empleado
                             ON 
                                 usuario.idEmpleado = empleado.idEmpleado
                         WHERE
                             usuario.idEmpleado = '$baccion'";

                            $resultado = $conexion->query($sql);
                            $rowUsu = $resultado->fetch_assoc();

                            $para_usuario =    $correo;
                            $asunto = '@FundeArtes Verifica tu cuenta';
                            $mensaje = 'Hola ' . $rowUsu['usuario'] . ' Se ha registrado un usuario en nuestro sistema!
                                        Por favor confirma tu cuenta haciendo click en este link:<br/>
                                        <a href="https://fundeartes.sistemascsc.com/controladores/activar_correo.php?email=' . $correo . '&token=' .  $rowUsu['Token'] . ' "><b> Click aqui para VERIFICAR SU USUARIO</b></a>';

                            sendEmail($para_usuario, $asunto, $mensaje);
                            $response = ["SI", "Actualizacion Exitosa, Se a enviado un correo de verificacion ya que detecto cambios en el."];
                        } else {
                            $response = ["SI", "Contacto Actualizados Correctamente"];
                        }
                    } else {
                        $conexion->rollback();
                        $response = ["NO", "Error de Almacenamiento"];
                    }
                }
            } else {

                if (empty($foto)) {
                    $urlcorta = $urlFoto;
                } else {
                    $imgNombre = 'emp_' . $baccion . '_' . md5(date('d-m-Y H:i:s')) . '.jpg';
                    $urlcorta = '/assets/fotos/empleados/' . $imgNombre;
                    $url = $_SERVER['DOCUMENT_ROOT'] . '/fundeartes.sistemascsc.com' . $urlcorta;
                    try {
                        $subir_imagen = subir_imagen($foto, $url);
                    } catch (Exception $e) {
                        die();
                    }
                }

                include "../config/conexion.php";
                $conexion->query("START TRANSACTION");

                $nombres = strtoupper($nombres);
                $apellidos = strtoupper($apellidos);
                $cambio = cambioCorreoUsuario($correo, $baccion);
                $resultado = $conexion->prepare(" UPDATE empleado SET nombresEmpleado=?, apellidosEmpleado=?, dui=?, correoElectronico=?, direccion=?, fechaNacimiento=?,idCargo=?,foto=?,bitacora=?  WHERE idEmpleado=?");
                $resultado->bind_param('ssssssssss', $nombres, $apellidos, $dui, $correo, $direccion, $fechaNac, $cargo, $urlcorta,$usu, $baccion);

                if ($resultado->execute()) {
                    $conexion->commit();
                    cambioCorreoUsuario($correo, $baccion);

                    $conexion->query("START TRANSACTION");

                    if ($especialidades[0] != "null") {
                        include "../config/conexion.php";

                        //eliminamos las especialidades previas para insertar las nuevas y evitar duplicidad de datos
                        $conexion->query("DELETE FROM empleado_especialidad WHERE idEmpleado='$baccion'");
                        $conexion->query("START TRANSACTION");
                        foreach ($especialidades as $id) {

                            $resultadoE = $conexion->prepare("INSERT INTO empleado_especialidad (idEmpleado, idEspecialidad) VALUES(?,?)");
                            $resultadoE->bind_param('ss', $baccion, $id);
                            if ($resultadoE->execute()) {
                                $conexion->commit();
                                $response = ["SI", "Datos Guardados"];
                            } else {
                                $conexion->rollback();
                                $response = ["NO", "Error de Almacenamiento"];
                            }
                        }
                    }
                    if ($cambio) {

                        $sql = "SELECT
                        usuario.idUsuario, 
                        usuario.usuario, 
                        usuario.correo, 
                        usuario.Token
                    FROM
                        usuario
                        INNER JOIN
                        empleado
                        ON 
                            usuario.idEmpleado = empleado.idEmpleado
                    WHERE
                        usuario.idEmpleado = '$baccion'";

                        $resultado = $conexion->query($sql);
                        $rowUsu = $resultado->fetch_assoc();

                        $para_usuario =    $correo;
                        $asunto = '@FundeArtes Verifica tu cuenta';
                        $mensaje = 'Hola ' . $rowUsu['usuario'] . ' Se ha detectado un cambio de un usuario en nuestro sistema!
                                        Por favor confirma tu cuenta haciendo click en este link:<br/>
                                        <a href="https://fundeartes.sistemascsc.com/controladores/activar_correo.php?email=' . $correo . '&token=' .  $rowUsu['Token'] . ' "><b> Click aqui para VERIFICAR SU USUARIO</b></a>';


                        sendEmail($para_usuario, $asunto, $mensaje);
                        $response = ["SI", "Actualizacion Exitosa, Se a enviado un correo de verificacion ya que detecto cambios en el."];
                    } else {
                        $response = ["SI", "Contacto Actualizados Correctamente"];
                    }
                } else {
                    $conexion->rollback();
                    $response = ["NO", "Error de Almacenamiento"];
                }
            }
        }
    }
    echo json_encode($response);
}

if ($opcion == 'existeCorreo') {

    $cadena = isset($_POST["correo"]) ? $_POST["correo"] : "";
    include "../config/conexion.php";
    $conexion->query("START TRANSACTION");

    $sql = "SELECT * from empleado  where correoElectronico='$cadena'";
    $result = mysqli_query($conexion, $sql);
    if (mysqli_num_rows($result) > 0) {
        $response = ["SI", "Correo ya corresponde a otro emplado"];
    } else {
        $response = ["NO"];
    }

    echo json_encode($response);
}

function subir_imagen(array $data, string $ruta)
{
    $url_temp = $data['tmp_name'];
    $destino = $ruta;
    $move = move_uploaded_file($url_temp, $destino);
    return $move;
}

function validacionNombre($txtString)
{

    if (strpos($txtString, " ")) {
        $separador = " ";
        $codigo = "";
        $separada = explode($separador, $txtString);

        if (sizeof($separada) > 2) {

            return  false;
        } else {
            return  true;
        }
    } else {
        return  false;
    }
}

function especialidadesArray($txtString)
{

    if (strpos($txtString, ",")) {
        $separador = ",";
        $codigo = "";
        $separada = explode($separador, $txtString);
        return   $separada;
    }
}

function validarExistenciaDui($txtDui, $baccion)
{

    if (empty($baccion)) { //en caso de nuevo registro
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $sql = "SELECT * from empleado  where dui='$txtDui'";
        $result = mysqli_query($conexion, $sql);
        if (mysqli_num_rows($result) > 0) {
            return 1; //existe dui
        } else {
            return 0;
        }
    } else { //en caso de editar registro

        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");
        $sql = "SELECT * from empleado  where idEmpleado='$baccion' and dui='$txtDui' ";
        $result = mysqli_query($conexion, $sql);
        if (mysqli_num_rows($result) > 0) {
            //si mayor que 0 no habido cambios en los nombres debe deja insertar

            return 1;
        }
    }
}

function cambioCorreoUsuario($correo, $baccion)
{
    include "../config/conexion.php";
    $conexion->query("START TRANSACTION");

    $sql = "SELECT * from empleado  where idEmpleado='$baccion' and exists (select * from usuario where idEmpleado='$baccion')";

    $result = $conexion->query($sql);
    $fila = $result->num_rows;

    if (($fila) > 0) {
        $fila = $result->fetch_assoc();
        if (strcmp($fila['correoElectronico'], $correo) == 0) {
            return false; //no huvieron cambios en el correo no cambio token ni verificado
        } else {
            include "../config/conexion.php";
            $conexion->query("START TRANSACTION");
            $resultadoE = $conexion->prepare("UPDATE usuario SET correo=?,verificado='0'  WHERE idEmpleado=?");
            $resultadoE->bind_param('ss', $correo, $baccion);
            if ($resultadoE->execute()) {
                $conexion->commit();
            } else {
                $conexion->rollback();
                $response = ["NO", "Error de Almacenamiento"];
            }


            return true; // huvieron cambios en el correo generamos un nuevo cambio token y quitamos  el verificado verificado
        }
    } else {
        return false; //no huvieron cambios en el correo no cambio token ni verificado


    }
    echo json_encode($response);
}

if ($opcion == 'estado') {
    $usu = isset($_REQUEST["usu"]) ? ($_REQUEST["usu"]) : '';

    $id = isset($_REQUEST["baccionE"]) ? ($_REQUEST["baccionE"]) : '';
    $estadoActual = isset($_REQUEST["estadoActual"]) ? $_REQUEST["estadoActual"] : '';

    if (empty($estadoActual) || empty($id)) {
        $response = ["NO", "Error al Actualizar Estado"];
    } else {

        if (strcmp($estadoActual, "ACTIVO") == 0) {

            include "../config/conexion.php";
            $conexion->query("START TRANSACTION");

            $resultado = $conexion->prepare("UPDATE empleado SET estado='INACTIVO',bitacora=? where idEmpleado=?");

            $resultado->bind_param('ss', $usu,$id);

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
            $resultado = $conexion->prepare("UPDATE empleado SET estado='ACTIVO',bitacora=? where idEmpleado=?");
            $resultado->bind_param('ss', $usu,$id);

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





if ($opcion == 'eliminar') {

    $baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : "";

    if (empty($baccion)) {
        $response = ["NO", "No entra"];
    } else {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $resultado = $conexion->prepare("DELETE FROM empleado where idEmpleado=?");

        $resultado->bind_param('s', $baccion);

        if ($resultado->execute()) {
            $conexion->commit();
            $response = ["SI", "Datos ELIMINADOS"];
        } else {
            $conexion->rollback();
            $response = ["NO", "Error de Almacenamiento"];
        }
    }
    echo json_encode($response);
}


function genera_codigo($cadena)
{
    $caracteres = array("0", "1", "2", "3", "4", "5", "6", "7", "8", "9");

    if (strpos($cadena, " ")) {
        //contiene espacios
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


if ($opcion == 'registroTelefono') {

    $usu = isset($_REQUEST["usu"]) ? ($_REQUEST["usu"]) : '';
    $idEmpleado = $_REQUEST["idEmpleado"];
    $numero = $_REQUEST["numeroTelefono"];

    if (empty($idEmpleado) || empty($numero)) {
        $response = ["NO", "Rellene los campos (*) antes de continuar"];
    } else {

        $id = null;
        // AGREGAR EMPLEADO
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $resultado = $conexion->prepare("INSERT INTO telefonos(idTelefono,idEmpleado, numero,bitacora) VALUES (?,?,?,?)");
        $resultado->bind_param('ssss', $id, $idEmpleado, $numero,$usu);

        if ($resultado->execute()) {
            $conexion->commit();
            $response = ["SI", "Contacto Gurdados Correctamente"];
        } else {
            $conexion->rollback();
            $response = ["NO", "Error de Almacenamiento"];
        }
    }
    echo json_encode($response);
}
if ($opcion == 'editarTelefono') {
    $usu = isset($_REQUEST["usu"]) ? ($_REQUEST["usu"]) : '';
    $id = $_REQUEST["idTelefono"];
    $numero = $_REQUEST["numeroTelefono"];

    if (empty($id) || empty($numero)) {
        $response = ["NO", "Rellene los campos (*) antes de continuar"];
    } else {
        // AGREGAR EMPLEADO
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $resultado = $conexion->prepare("UPDATE  telefonos SET numero=?,bitacora=? WHERE idTelefono=?;");
        $resultado->bind_param('sss', $numero,$usu, $id);

        if ($resultado->execute()) {
            $conexion->commit();
            $response = ["SI", "Contacto Actualizados Correctamente"];
        } else {
            $conexion->rollback();
            $response = ["NO", "Error de Almacenamiento"];
        }
    }
    echo json_encode($response);
}
if ($opcion == 'eliminarTelefono') {

    $id = $_REQUEST["idTelefono"];

    include "../config/conexion.php";
    $conexion->query("START TRANSACTION");

    $resultado = $conexion->prepare("DELETE FROM telefonos where idTelefono=?");

    $resultado->bind_param('s', $id);

    if ($resultado->execute()) {
        $conexion->commit();
        $response = ["SI", "Datos ELIMINADOS"];
    } else {
        $conexion->rollback();
        $response = ["NO", "Error de Almacenamiento"];
    }

    echo json_encode($response);
}
