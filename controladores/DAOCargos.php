<?php
$opcion = isset($_REQUEST["opcion"]) ? $_REQUEST["opcion"] : "";
if ($opcion == 'buscar') {

    $idCargo = isset($_REQUEST["idCargo"]) ? $_REQUEST["idCargo"] : "";


    include "../config/conexion.php";

    $sql = "SELECT idCargo,nombreCargo,estado FROM cargo where idCargo=?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $idCargo);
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
    $nombreCargo = isset($_REQUEST["nombreCargo"]) ? $_REQUEST["nombreCargo"] : "";
    $baccionCargo = isset($_REQUEST["baccionCargo"]) ? $_REQUEST["baccionCargo"] : "";



    if (empty($baccionCargo)) {

        if (empty($nombreCargo)) {
            $response = ["NO", "Rellene los campos antes de continuar"];
        } else {
            if (buscarNombre($nombreCargo, $baccionCargo) == 1) {
                $response = ["NO", "se puede repetir nombre"];
            } else if (strlen($nombreCargo) <= 2) {
                $response = ["NO", "El nombre tiene que tener por lo menos 3 caracteres"];
            } else if (buscarNombre($nombreCargo, $baccionCargo) == 1) {
                $response = ["NO", "se puede repetir  este nombre"];
            } else if (preg_match('/[0-9]/', $nombreCargo)) {
                $response = ["NO", "El nombre del cargo no debe contener números"];
            } else {
                include "../config/conexion.php";
                $conexion->query("START TRANSACTION");

                $nombreCargo = strtoupper($nombreCargo);
                $codigo = genera_codigo($nombreCargo);
                $estado = "ACTIVO";

                $resultado = $conexion->prepare("INSERT INTO cargo(idCargo,nombreCargo,estado,bitacora) VALUES(?,?,?,?)");

                $resultado->bind_param('ssss', $codigo, $nombreCargo, $estado,$usu);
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

        // MODIFICAR 
        if (empty($nombreCargo)) {
            $response = ["NO", "Rellene los campos antes de decontinuar"];
        } else {
            if (strlen($nombreCargo) <= 2) {
                $response = ["NO", "El nombre tiene que tener por lo menos 3 caracteres"];
            } else if (preg_match('/[0-9]/', $nombreCargo)) {
                $response = ["NO", "El nombre del cargo no debe contener números"];
            } else {
                if (buscarNombre($nombreCargo, $baccionCargo) == 0) {
                    if (buscarNombre($nombreCargo, '') == 1) {
                        $response = ["NO", "se puede repetir nombre"];
                    } else {
                        include "../config/conexion.php";
                        $conexion->query("START TRANSACTION");


                        $nombre = strtoupper($nombreCargo);
                        $resultado = $conexion->prepare("UPDATE cargo set nombreCargo=?,bitacora=? where idCargo=?");

                        $resultado->bind_param('sss', $nombre,$usu, $baccionCargo);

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


                    $nombre = strtoupper($nombreCargo);
                    $resultado = $conexion->prepare("UPDATE cargo set nombreCargo=?,bitacora=? where idCargo=?");

                    $resultado->bind_param('sss', $nombre,$usu, $baccionCargo);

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
if ($opcion == 'eliminarCargo') {

    $baccionCargo = isset($_REQUEST["baccionCargo"]) ? $_REQUEST["baccionCargo"] : "";

    if (empty($baccionCargo)) {

        $response = ["NO", "No entra"];
    } else {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $resultado = $conexion->prepare("DELETE FROM cargo where idCargo=?");

        $resultado->bind_param('s', $baccionCargo);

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
if ($opcion == 'bajaCargo') {
    $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : "";
    $baccionCargo = isset($_REQUEST["baccionCargo"]) ? $_REQUEST["baccionCargo"] : "";

    if (empty($baccionCargo)) {

        $response = ["NO", "No entra"];
    } else {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $resultado = $conexion->prepare("UPDATE cargo SET estado='INACTIVO',bitacora=? where idCargo = ?;");

        $resultado->bind_param('ss', $usu,$baccionCargo);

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
if ($opcion == 'altaCargo') {
    $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : "";
    $baccionCargo = isset($_REQUEST["baccionCargo"]) ? $_REQUEST["baccionCargo"] : "";

    if (empty($baccionCargo)) {

        $response = ["NO", "No entra"];
    } else {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $resultado = $conexion->prepare("UPDATE cargo SET estado='ACTIVO',bitacora=? where idCargo = ?;");

        $resultado->bind_param('ss', $usu,$baccionCargo);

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


function buscarNombre($nombreCargo, $baccionCargo)
{

    if (empty($baccionCargo)) {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $sql = "SELECT * from cargo  where nombreCargo='$nombreCargo'";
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
        $sql = "SELECT * from cargo  where idCargo='$baccionCargo' and nombreCargo='$nombreCargo' ";
        $result = mysqli_query($conexion, $sql);
        if (mysqli_num_rows($result) > 0) {
            //si mayor que 0 no habido cambios en los nombres debe deja insertar

            return 1;
            $conexion->commit();
        }
    }
}
