<?php
$opcion = isset($_REQUEST["opcion"]) ? $_REQUEST["opcion"] : "";


if ($opcion == 'registro') {

    $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : "";
    $nombre = isset($_REQUEST["nombre"]) ? $_REQUEST["nombre"] : "";
    $baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : "";



    if (empty($baccion)) {

        if (empty($nombre)) {
            $response = ["NO", "Rellene los campos antes de continuar si"];
        } else if (buscarNombre($nombre, $baccion) == 1) {
            $response = ["NO", "Especialidad ya esta registrada"];
        } else if (strlen($nombre) <= 4) {
            $response = ["NO", "El nombre tiene que tener por lo menos 5 caracteres"];
        } else {
            include "../config/conexion.php";
            $conexion->query("START TRANSACTION");

            $nombre = strtoupper($nombre);
            $codigo = genera_codigo($nombre);
            $estado = "ACTIVO";

            $resultado = $conexion->prepare("INSERT INTO especialidad(idEspecialidad,nombreEspecialidad,estado,bitacora) VALUES(?,?,?,?)");

            $resultado->bind_param('ssss', $codigo, $nombre, $estado,$usu);
            if ($resultado->execute()) {
                $conexion->commit();
                $response = ["SI", "Datos Guardados"];
            } else {
                $conexion->rollback();
                $response = ["NO", "Error de almacenamiento"];
            }
        }
    } else {

        // MODIFICAR 
        if (empty($nombre)) {
            $response = ["NO", "Rellene los campos antes de decontinuar"];
        } else if (strlen($nombre) <= 4) {
            $response = ["NO", "El nombre tiene que tener por lo menos 5 caracteres"];
        } else if (preg_match('/[0-9]/', $nombre)) {
            $response = ["NO", "El nombre  no debe contener números"];
        } else {
            if (buscarNombre($nombre, $baccion) == 0) {
                if (buscarNombre($nombre, '') == 1) {
                    $response = ["NO", "Especialidad ya esta registrada"];
                } else {
                    include "../config/conexion.php";
                    $conexion->query("START TRANSACTION");


                    $nombre = strtoupper($nombre);
                    $resultado = $conexion->prepare("UPDATE especialidad set nombreEspecialidad=?, bitacora=? where idEspecialidad=?");

                    $resultado->bind_param('sss', $nombre,$usu, $baccion);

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


                $nombre = strtoupper($nombre);
                $resultado = $conexion->prepare("UPDATE especialidad set nombreEspecialidad=?, bitacora=? where idEspecialidad=?");

                $resultado->bind_param('sss', $nombre,$usu, $baccion);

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
if ($opcion == 'eliminar') {

    $baccion= isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : "";

    if (empty($baccion)) {

        $response = ["NO", "No entra"];
    } else {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $resultado = $conexion->prepare("DELETE FROM especialidad where idEspecialidad=?");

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
    $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : "";
    $id = isset($_REQUEST["baccionE"]) ? ($_REQUEST["baccionE"]) : '';
    $estadoActual = isset($_REQUEST["estadoActual"]) ? $_REQUEST["estadoActual"] : '';

    if (empty($estadoActual) || empty($id)) {
        $response = ["NO", "Error al Actualizar Estado"];
    } else {

        if (strcmp($estadoActual, "ACTIVO") == 0) {

            include "../config/conexion.php";
            $conexion->query("START TRANSACTION");

            $resultado = $conexion->prepare("UPDATE especialidad SET estado='INACTIVO',bitacora=? where idEspecialidad=?");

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
            $resultado = $conexion->prepare("UPDATE especialidad SET estado='ACTIVO',bitacora=? where idEspecialidad=?");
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


function buscarNombre($nombre, $baccion)
{

    if (empty($baccion)) {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $sql = "SELECT * from especialidad  where nombreEspecialidad='$nombre'";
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
        $sql = "SELECT * from especialidad  where idEspecialidad='$baccion' and nombreEspecialidad='$nombre' ";
        $result = mysqli_query($conexion, $sql);
        if (mysqli_num_rows($result) > 0) {
            //si mayor que 0 no habido cambios en los nombres debe deja insertar

            return 1;
            $conexion->commit();
        }
    }
}
