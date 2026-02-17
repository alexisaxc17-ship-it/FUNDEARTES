<?php
$opcion = isset($_REQUEST["opcion"]) ? $_REQUEST["opcion"] : "";


if ($opcion == 'registro') {
    $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : "";

    $nombre = isset($_REQUEST["nombre"]) ? $_REQUEST["nombre"] : "";
    $baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : "";

    if (empty($baccion)) {
        if (empty($nombre)) {
            $response = ["NO", "El campo nombre es requerido "];
        } else if (strlen($nombre) <= 2) {
            $response = ["NO", "El nombre tiene que tener por lo menos 3 caracteres "];
        } else if (buscarNombre($nombre, $baccion) == 1) {
            $response = ["NO", "se puede repetir  este nombre"];
        } else {
            include "../config/conexion.php";
            $conexion->query("START TRANSACTION");

            $nombre = strtoupper($nombre);
            $codigo = genera_codigo($nombre);
            $estado = "ACTIVO";

            $resultado = $conexion->prepare("INSERT INTO marca(idMarca,nombreMarca,estado,bitacora ) VALUES(?,?,?,?)");

            $resultado->bind_param('ssss', $codigo, $nombre, $estado,$usu);

            if ($resultado->execute()) {
                $conexion->commit();
                $response = ["SI", "Datos Guardados"];
            } else {
                $conexion->rollback();
                $response = ["NO", "Error de Almacenamiento"];
            }
        }
    } else {
        //modificar
        if (empty($nombre)) {
            $response = ["NO", "El campo nombre es requerido"];
        } else {


            if (buscarNombre($nombre, $baccion) == 0) {
                if (buscarNombre($nombre, '') == 1) {
                    $response = ["NO", "Se puede repetir este nombre"];
                } else {
                    include "../config/conexion.php";
                    $conexion->query("START TRANSACTION");

                    $nombre = strtoupper($nombre);
                    $resultado = $conexion->prepare("UPDATE marca set nombreMarca=?, bitacora=? where idMarca=?");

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
                $resultado = $conexion->prepare("UPDATE marca set nombreMarca=?, bitacora=? where idMarca=?");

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

    $baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : "";

    if (empty($baccion)) {

        $response = ["NO", "No entra"];
    } else {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $resultado = $conexion->prepare("DELETE FROM marca where idMarca=?");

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

if ($opcion == 'bajaMarca') {
    $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : "";
    $baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : "";

    if (empty($baccion)) {

        $response = ["NO", "No entra"];
    } else {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        //$resultado = $conexion->prepare("DELETE FROM marca where idMarca=?");

        $resultado = $conexion->prepare("UPDATE marca SET estado='INACTIVO',bitacora=? where idMarca=?");

        $resultado->bind_param('ss',$usu, $baccion);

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



if ($opcion == 'altaMarca') {
    $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : "";
    $baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : "";

    if (empty($baccion)) {

        $response = ["NO", "No entra"];
    } else {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        //$resultado = $conexion->prepare("DELETE FROM marca where idMarca=?");

        $resultado = $conexion->prepare("UPDATE marca SET estado='ACTIVO',bitacora=? where idMarca=?");

        $resultado->bind_param('ss',$usu, $baccion);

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

        for ($i = 0; $i <= sizeof($separada)-1; $i++) {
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

        $sql = "SELECT * from marca  where nombreMarca='$nombre'";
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
        $sql = "SELECT * from marca  where idMarca='$baccion' and nombreMarca='$nombre' ";
        $result = mysqli_query($conexion, $sql);
        if (mysqli_num_rows($result) > 0) {
            //si mayor que 0 no habido cambios en los nombres debe deja insertar

            return 1;
            $conexion->commit();
        }
    }
}
