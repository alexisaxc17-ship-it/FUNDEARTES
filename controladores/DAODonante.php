<?php
$opcion = isset($_REQUEST["opcion"]) ? $_REQUEST["opcion"] : "";


if ($opcion == 'registro') {


    $dui = isset($_REQUEST["dui"]) ? ($_REQUEST["dui"]) : '';
    $nombres = isset($_REQUEST["nombres"]) ? $_REQUEST["nombres"] : '';
    $telefono = isset($_REQUEST["telefono"]) ? $_REQUEST["telefono"] : '';
    $apellidos = isset($_REQUEST["apellidos"]) ? $_REQUEST["apellidos"] : '';
    $correo = isset($_REQUEST["correo"]) ? $_REQUEST["correo"] : '';
    $baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : "";
    $urlFoto = isset($_REQUEST["urlFoto"]) ? $_REQUEST["urlFoto"] : ""; //foto actual del empleado
    $foto = isset($_FILES['foto']) ? $_FILES['foto'] : '';
    $correoActual = $correo;

    if (empty($baccion)) {

        if (empty($foto) || empty($dui) || empty($nombres) || empty($apellidos) || empty($correo)) {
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

            $idDonante = genera_codigo($apellidos);

            $estado = "ACTIVO";


            $imgNombre = 'don_' . $idDonante . '_' . md5(date('d-m-Y H:i:s')) . '.jpg';
            $urlcorta = '/assets/fotos/donantes/' . $imgNombre;
            $url = $_SERVER['DOCUMENT_ROOT'] . '/fundeartes.sistemascsc.com' . $urlcorta;
            try {
                $subir_imagen = subir_imagen($foto, $url);
            } catch (Exception $e) {
                die();
            }

            // AGREGAR EMPLEADO
            include "../config/conexion.php";

            $conexion->query("START TRANSACTION");

            $resultado = $conexion->prepare("INSERT INTO donantes(idDonante, nombres, apellidos, correo, foto, telefono, estado,dui) VALUES (?,?,?,?,?,?,?,?)");
            $resultado->bind_param('ssssssss', $idDonante, $nombres, $apellidos, $correo, $urlcorta, $telefono, $estado, $dui);


            if ($resultado->execute()) {
                $conexion->commit();

                $response = ["SI", "Datos Guardados"];
            } else {
                $conexion->rollback();
                $response = ["NO", "Error de Almacenamiento"];
            }
        }
    } else {

        if (empty($dui) || empty($nombres) || empty($apellidos) || empty($correo)) {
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
                        $imgNombre = 'don_' . $baccion . '_' . md5(date('d-m-Y H:i:s')) . '.jpg';
                        $urlcorta = '/assets/fotos/donantes/' . $imgNombre;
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
                   
                    $resultado = $conexion->prepare("UPDATE donantes SET nombres=?,apellidos=?,correo=?,dui=?,foto=?,telefono=? WHERE idDonante=?");
                    $resultado->bind_param('sssssss', $nombres, $apellidos, $correo, $dui, $urlcorta, $telefono, $baccion);

                    if ($resultado->execute()) {
                        $conexion->commit();
                        $response = ["SI", "Datos Actualizados"];
                    } else {
                        $conexion->rollback();
                        $response = ["NO", "Error de Almacenamiento"];
                    }
                }
            } else {

                if (empty($foto)) {
                    $urlcorta = $urlFoto;
                } else {
                    $imgNombre = 'don_' . $baccion . '_' . md5(date('d-m-Y H:i:s')) . '.jpg';
                    $urlcorta = '/assets/fotos/donantes/' . $imgNombre;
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
              
                $resultado = $conexion->prepare("UPDATE donantes SET nombres=?,apellidos=?,correo=?,dui=?,foto=?,telefono=? WHERE idDonante=?");
                $resultado->bind_param('sssssss', $nombres, $apellidos, $correo, $dui, $urlcorta, $telefono, $baccion);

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

if ($opcion == 'existeCorreo') {

    $cadena = isset($_POST["correo"]) ? $_POST["correo"] : "";
    include "../config/conexion.php";
    $conexion->query("START TRANSACTION");

    $sql = "SELECT * from donantes  where correo='$cadena'";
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



function validarExistenciaDui($txtDui, $baccion)
{

    if (empty($baccion)) { //en caso de nuevo registro
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $sql = "SELECT * from donantes  where dui='$txtDui'";
        $result = mysqli_query($conexion, $sql);
        if (mysqli_num_rows($result) > 0) {
            return 1; //existe dui
        } else {
            return 0;
        }
    } else { //en caso de editar registro

        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");
        $sql = "SELECT * from donantes  where idDonante='$baccion' and dui='$txtDui' ";
        $result = mysqli_query($conexion, $sql);
        if (mysqli_num_rows($result) > 0) {
            //si mayor que 0 no habido cambios en los nombres debe deja insertar

            return 1;
        }
    }
}

if ($opcion == 'estado') {

    $id = isset($_REQUEST["baccionE"]) ? ($_REQUEST["baccionE"]) : '';
    $estadoActual = isset($_REQUEST["estadoActual"]) ? $_REQUEST["estadoActual"] : '';

    if (empty($estadoActual) || empty($id)) {
        $response = ["NO", "Error al Actualizar Estado"];
    } else {

        if (strcmp($estadoActual, "ACTIVO") == 0) {

            include "../config/conexion.php";
            $conexion->query("START TRANSACTION");

            $resultado = $conexion->prepare("UPDATE donantes SET estado='INACTIVO' where idDonante=?");

            $resultado->bind_param('s', $id);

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
            $resultado = $conexion->prepare("UPDATE donantes SET estado='ACTIVO' WHERE idDonante=?");
            $resultado->bind_param('s', $id);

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

        $resultado = $conexion->prepare("DELETE FROM donantes where idDonante=?");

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


