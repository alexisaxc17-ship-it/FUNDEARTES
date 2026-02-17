<?php
$opcion = isset($_REQUEST["opcion"]) ? $_REQUEST["opcion"] : "";
if ($opcion == 'buscar') {

    $idRol = isset($_REQUEST["idRol"]) ? $_REQUEST["idRol"] : "";


    include "../config/conexion.php";

    $sql = "SELECT idRol,NombreRol,Nivel,estado FROM rol where idRol=?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $idRol);
    $stmt->execute();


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

    $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : "";
    var_dump ($usu);
    $NombreRol = isset($_REQUEST["NombreRol"]) ? $_REQUEST["NombreRol"] : "";
    $Nivel = isset($_REQUEST["Nivel"]) ? $_REQUEST["Nivel"] : "";
    $baccionRol = isset($_REQUEST["baccionRol"]) ? $_REQUEST["baccionRol"] : "";



    if (empty($baccionRol)) {

        if (empty($NombreRol)) {
            $response = ["NO", "Rellene los campos antes de continuar"];
        } else {
            if (buscarNombre($NombreRol, $baccionRol) == 1) {
                $response = ["NO", " No se puede repetir nombre"];
            } else if (strlen($NombreRol) <= 2) {
                $response = ["NO", "El nombre tiene que tener por lo menos 3 caracteres"];
            } else if ($Nivel == 0) {
                $response = ["NO", "El nivel del rol tiene que ser mayor a 0"];
            } else if (buscarNombre($NombreRol, $baccionRol) == 1) {
                $response = ["NO", "No se puede repetir  este nombre"];
            } else if (preg_match('/[0-9]/', $NombreRol)) {
                $response = ["NO", "El nombre del rol no debe contener números"];
            } else {
                include "../config/conexion.php";
                $conexion->query("START TRANSACTION");
                
                $NombreRol = strtoupper($NombreRol);
                $Nivel = strtoupper($Nivel);
                $codigo = genera_codigo($NombreRol);
                $estado = "ACTIVO";

                $resultado = $conexion->prepare("INSERT INTO rol(idRol,NombreRol,Nivel,estado,bitacora) VALUES(?,?,?,?,?)");

                $resultado->bind_param('sssss', $codigo, $NombreRol, $Nivel, $estado,$usu);
                if ($resultado->execute()) {
                    $conexion->commit();
                    $response = ["SI", "Datos Guardados"];
                } else {
                    $conexion->rollback();
                    $response = ["NO", "Error de almacenamiento"];
                }
            }
        }
    } else {

        // MODIFICAR ROL
        if (empty($NombreRol)) {
            $response = ["NO", "Rellene los campos antes de continuar"];
        } else {
            if (strlen($NombreRol) <= 2) {
                $response = ["NO", "El nombre tiene que tener por lo menos 3 caracteres"];
            } else if (preg_match('/[0-9]/', $NombreRol)) {
                $response = ["NO", "El nombre del rol no debe contener números"];
            } else if ($Nivel == 0) {
                $response = ["NO", "El nivel del rol tiene que ser mayor a 0"];
            } else {
                if (buscarNombre($NombreRol, $baccionRol) == 0) {
                    if (buscarNombre($NombreRol, '') == 1) {
                        $response = ["NO", "No se puede repetir nombre"];
                    } else {
                        include "../config/conexion.php";
                        $conexion->query("START TRANSACTION");
                        $NombreRol = strtoupper($NombreRol);
                        $Nivel = strtoupper($Nivel);

                        $resultado = $conexion->prepare("UPDATE rol set NombreRol=?,Nivel=?,bitacora=? where idRol=?");

                        $resultado->bind_param('ssss', $NombreRol, $Nivel,$usu, $baccionRol);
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
                    $conexion->query("START TRANSACTION");


                    $nombre = strtoupper($NombreRol);
                    $Nivel = strtoupper($Nivel);
                    $resultado = $conexion->prepare("UPDATE rol set NombreRol=?,Nivel=?,bitacora=? where idRol=?");

                        $resultado->bind_param('ssss', $NombreRol, $Nivel,$usu, $baccionRol);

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
    }
    echo json_encode($response);
}
if ($opcion == 'eliminarRol') {

    $baccionRol = isset($_REQUEST["baccionRol"]) ? $_REQUEST["baccionRol"] : "";
    $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : "";

    if (empty($baccionRol)) {

        $response = ["NO", "No entra"];
    } else {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $resultado = $conexion->prepare("DELETE FROM rol WHERE idRol = ? ;
        ");

        $resultado->bind_param('s', $baccionRol);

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
if ($opcion == 'bajaRol') {

    $baccionRol = isset($_REQUEST["baccionRol"]) ? $_REQUEST["baccionRol"] : "";
    $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : "";

    if (empty($baccionRol)) {

        $response = ["NO", "No entra"];
    } else {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $resultado = $conexion->prepare("UPDATE rol SET estado='INACTIVO', bitacora=? where idRol = ?;");

        $resultado->bind_param('ss', $usu,$baccionRol);

        if ($resultado->execute()) {
            $conexion->commit();
            $response = ["SI", "INACTIVO"];
        } else {
            $conexion->rollback();
            $response = ["NO", "Error de Almacenamiento"];
        }
    }


    echo json_encode($response);
}
if ($opcion == 'altaRol') {
    $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : "";

    $baccionRol = isset($_REQUEST["baccionRol"]) ? $_REQUEST["baccionRol"] : "";

    if (empty($baccionRol)) {

        $response = ["NO", "No entra"];
    } else {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $resultado = $conexion->prepare("UPDATE rol SET estado='ACTIVO', bitacora=? where idRol = ?;");

        $resultado->bind_param('ss', $usu,$baccionRol);

        if ($resultado->execute()) {
            $conexion->commit();
            $response = ["SI", "ACTIVO"];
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

///////////////////////////////////////////////////////////
function buscarNombre($NombreRol, $baccionRol)
{

    if (empty($baccionRol)) {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $sql = "SELECT * from rol  where NombreRol='$NombreRol'";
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
        $sql = "SELECT * from rol  where idRol='$baccionRol' and NombreRol='$NombreRol' ";
        $result = mysqli_query($conexion, $sql);
        if (mysqli_num_rows($result) > 0) {
            //si mayor que 0 no habido cambios en los nombres debe deja insertar

            return 1;
            $conexion->commit();
 }
}
}