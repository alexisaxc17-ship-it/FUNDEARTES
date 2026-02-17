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


    $idInventario = isset($_REQUEST["idInventario"]) ? ($_REQUEST["idInventario"]) : '';
    $detalleMantenimiento = isset($_REQUEST["detalleMantenimiento"]) ? $_REQUEST["detalleMantenimiento"] : '';
    $fechaMantenimiento = isset($_REQUEST["fechaMantenimiento"]) ? $_REQUEST["fechaMantenimiento"] : '';
    $baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : "";




    if (empty($baccion)) {
       

            $idMantenimiento = genera_codigo($fechaMantenimiento);

            include "../config/conexion.php";

            $conexion->begin_transaction();

            try {

            $resultadoMantenimiento = $conexion->prepare("INSERT INTO mantenimiento(idMantenimiento,idInventario,fechaMantenimiento,detalleMantenimiento) VALUES (?,?,?,?)");
            $resultadoMantenimiento->bind_param('ssss', $idMantenimiento, $idInventario,$fechaMantenimiento,$detalleMantenimiento);

            $resultadoInventario = $conexion->prepare("UPDATE inventario SET estado='ACTIVO', estadoDelBien='Buen estado'where idInventario=?");
            $resultadoInventario->bind_param('s', $idInventario);



            if ($resultadoMantenimiento->execute() && $resultadoInventario->execute()) {
                $conexion->commit();
                $response = ["SI", "Datos Guardados"];
            } else {
                $conexion->rollback();
                $response = ["NO", "Error de Almacenamiento"];
            }
        } catch (Exception $e) {
            // Manejo de errores
            $conexion->rollback();
            $response = ["NO", "Error en la transacción: " . $e->getMessage()];
        }
        
    } else {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");


        $resultado = $conexion->prepare("UPDATE mantenimiento set idInventario=?,detalleMantenimiento=?,fechaMantenimiento=? where idMantenimiento=?");

        $resultado->bind_param('ssss', $idInventario, $detalleMantenimiento, $fechaMantenimiento,$baccion);

        if ($resultado->execute()) {
            $conexion->commit();
            $response = ["SI", "Datos Actualizados"];
        } else {
            $conexion->rollback();
            $response = ["NO", "Error de Almacenamiento"];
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

        $resultado = $conexion->prepare("	DELETE FROM mantenimiento where idMantenimiento=?");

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