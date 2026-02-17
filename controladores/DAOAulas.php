<?php
$opcion = isset($_REQUEST["opcion"]) ? $_REQUEST["opcion"] : "";
if ($opcion == 'buscar') {

    $idAula = isset($_REQUEST["idAula"]) ? $_REQUEST["idAula"] : "";


    include "../config/conexion.php";

    $sql = "SELECT idAula,nombreAula,Capacidad,estado FROM aula where idAula=?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $idAula);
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

    $nombreAula = isset($_REQUEST["nombreAula"]) ? $_REQUEST["nombreAula"] : "";
    $capacidadAula = isset($_REQUEST["capacidadAula"]) ? $_REQUEST["capacidadAula"] : "";
    $baccionAula = isset($_REQUEST["baccionAula"]) ? $_REQUEST["baccionAula"] : "";



    if (empty($baccionAula)) {

        if (empty($nombreAula) || empty($capacidadAula)) {
            $response = ["NO", "Rellene los campos antes de continuar"];
        } else {
            if (buscarNombre($nombreAula, $baccionAula) == 1) {
                $response = ["NO", "No se puede repetir aulas"];
            } else if (strlen($nombreAula) <= 2) {
                $response = ["NO", "El nombre tiene que tener por lo menos 3 caracteres"];
            } else if (preg_match('/[0-9]/', $nombreAula)) {
                $response = ["NO", "El nombre del aula no debe contener números"];
            } else {
                include "../config/conexion.php";
                $conexion->query("START TRANSACTION");

                $nombreAula = strtoupper($nombreAula);
                $capacidadAula = strtoupper($capacidadAula);
                $codigo = genera_codigo($nombreAula);
                $estado = "ACTIVO";

                $resultado = $conexion->prepare("INSERT INTO aula(idAula,nombreAula,Capacidad,estado,bitacora) VALUES(?,?,?,?,?)");

                $resultado->bind_param('sssss', $codigo, $nombreAula, $capacidadAula, $estado,$usu);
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
        if (empty($nombreAula)) {
            $response = ["NO", "Rellene los campos antes de decontinuar"];
        } else {
            if (strlen($nombreAula) <= 2) {
                $response = ["NO", "El nombre tiene que tener por lo menos 3 caracteres"];
            } else if (preg_match('/[0-9]/', $nombreAula)) {
                $response = ["NO", "El nombre del aula no debe contener números"];
            } else if ($capacidadAula == 0) {
                $response = ["NO", "El nivel del rol tiene que ser mayor a 0"];
            } else {
                if (buscarNombre($nombreAula, $baccionAula) == 0) {
                    if (buscarNombre($nombreAula, '') == 1) {
                        $response = ["NO", "se puede repetir nombre"];
                    } else {
                        include "../config/conexion.php";
                        $conexion->query("START TRANSACTION");


                        $nombre = strtoupper($nombreAula);
                        $capacidadAula = strtoupper($capacidadAula);
                        $resultado = $conexion->prepare("UPDATE aula set nombreAula=?,Capacidad=?, bitacora=? where idAula=?");

                        $resultado->bind_param('ssss', $nombre, $capacidadAula,$usu, $baccionAula);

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


                    $nombre = strtoupper($nombreAula);
                    $capacidadAula = strtoupper($capacidadAula);
                    $resultado = $conexion->prepare("UPDATE aula set nombreAula=?,Capacidad=?, bitacora=? where idAula=?");

                    $resultado->bind_param('ssss', $nombre, $capacidadAula,$usu, $baccionAula);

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
if ($opcion == 'eliminarAula') {
    $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : "";

    $baccionAula = isset($_REQUEST["baccionAula"]) ? $_REQUEST["baccionAula"] : "";

    if (empty($baccionAula)) {

        $response = ["NO", "No entra"];
    } else {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $resultado = $conexion->prepare("DELETE FROM aula where idAula=?");

        $resultado->bind_param('s', $baccionAula);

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
if ($opcion == 'bajaAula') {

    $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : "";

    $baccionAula = isset($_REQUEST["baccionAula"]) ? $_REQUEST["baccionAula"] : "";

    if (empty($baccionAula)) {

        $response = ["NO", "No entra"];
    } else {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $resultado = $conexion->prepare("UPDATE aula SET estado='INACTIVO', bitacora=? where idAula = ?;");

        $resultado->bind_param('ss',$usu, $baccionAula);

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
if ($opcion == 'altaAula') {
    $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : "";

    $baccionAula = isset($_REQUEST["baccionAula"]) ? $_REQUEST["baccionAula"] : "";

    if (empty($baccionAula)) {

        $response = ["NO", "No entra"];
    } else {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $resultado = $conexion->prepare("UPDATE aula SET estado='ACTIVO', bitacora=? where idAula = ?;");

        $resultado->bind_param('ss',$usu, $baccionAula);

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


function buscarNombre($nombreAula, $baccionAula)
{

    if (empty($baccionAula)) {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $sql = "SELECT * from aula  where nombreAula='$nombreAula'";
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
        $sql = "SELECT * from aula  where idAula='$baccionAula' and nombreAula='$nombreAula' ";
        $result = mysqli_query($conexion, $sql);
        if (mysqli_num_rows($result) > 0) {
            //si mayor que 0 no habido cambios en los nombres debe deja insertar

            return 1;
            $conexion->commit();
        }
    }
}