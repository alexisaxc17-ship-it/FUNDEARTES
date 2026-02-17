<?php
$opcion = isset($_REQUEST["opcion"]) ? $_REQUEST["opcion"] : "";


if ($opcion == 'registro') {

    $fechaAdquisicion = isset($_REQUEST["fechaAdquisicion"]) ? $_REQUEST["fechaAdquisicion"] : '';
    $tipo = isset($_REQUEST["tipo"]) ? ($_REQUEST["tipo"]) : '';
    $concepto = isset($_REQUEST["concepto"]) ? $_REQUEST["concepto"] : '';
    $donante = ($tipo === "DONACION") ? $_POST['donante'] : null;
    $detallesAdquisicionJSON = isset($_REQUEST["detallesAdquisicion"]) ? $_REQUEST["detallesAdquisicion"] : '';
    $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : "";

    $baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : "";


    $detallesAdquisicion = json_decode($detallesAdquisicionJSON, true);
    if (empty($baccion)) {



        $idAdquisicion = genera_codigo($fechaAdquisicion);

        //$estado = "ACTIVO";

        include "../config/conexion.php";

        $conexion->query("START TRANSACTION");

        $resultado = $conexion->prepare("INSERT INTO adquisicion(idAdquisicio, fechaAdquisicion, formaAdquisicion, estado, idUsuario, idDonante, concepto  ) VALUES (?,?,?,?,?,?,?)");
        $resultado->bind_param('sssssss', $idAdquisicion, $fechaAdquisicion, $tipo, $estado, $usu, $donante, $concepto);

        if ($resultado->execute()) {
            $conexion->commit();

            foreach ($detallesAdquisicion as $detalle) {
                $idInstrumento = $detalle['idInstrumento'];
                $valor = $detalle['valor'];
                $estado = $detalle['estado'];
                $detalleDescripcion = $detalle['detalle'];
                $idInventario = genera_codigo($idAdquisicion);

                $sql = "INSERT INTO inventario(idInventario,idAdquisicion,idInstrumento,adquisicionUs,estado,estadoDelBien,detalle) VALUES (?,?,?,?,'ACTIVO',?,?)";
                $stmt = $conexion->prepare($sql);
                $stmt->bind_param("ssssss", $idInventario, $idAdquisicion, $idInstrumento, $valor, $estado, $detalleDescripcion, );

                if ($stmt->execute()) {
                    $conexion->commit();
                    $response = ["SI", "Datos Guardados"];
                } else {
                    $conexion->rollback();
                    $response = ["NO", "Error de Almacenamiento"];
                }

            }
            $response = ["SI", "Datos Guardados"];
        } else {
            $conexion->rollback();
            $response = ["NO", "Error de Almacenamiento"];
        }
    } else {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");


        $resultado = $conexion->prepare("UPDATE adquisicion set cantidad=?,formaAdquisicion=?,fechaAdquisicion=? where idAdquisicio=?");

        $resultado->bind_param('ssss', $cantidad, $formaAdquisicion, $fechaAdquisicion, $baccion);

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








if ($opcion == 'estado') {

    $id = isset($_REQUEST["baccionE"]) ? ($_REQUEST["baccionE"]) : '';
    $estadoActual = isset($_REQUEST["estadoActual"]) ? $_REQUEST["estadoActual"] : '';

    if (empty($estadoActual) || empty($id)) {
        $response = ["NO", "Error al Actualizar Estado"];
    } else {

        if (strcmp($estadoActual, "ACTIVO") == 0) {

            include "../config/conexion.php";
            $conexion->query("START TRANSACTION");

            $resultado = $conexion->prepare("UPDATE adquisicion SET estado='INACTIVO' where idAdquisicio=?");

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
            $resultado = $conexion->prepare("UPDATE adquisicion SET estado='ACTIVO' WHERE idAdquisicio=?");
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

        $resultado = $conexion->prepare("DELETE FROM inventario where idAdquisicion=?");

        $resultado->bind_param('s', $baccion);

        if ($resultado->execute()) {
            $conexion->commit();
            include "../config/conexion.php";
            $conexion->query("START TRANSACTION");

            $resultado = $conexion->prepare("DELETE FROM adquisicion where idAdquisicio=?");

            $resultado->bind_param('s', $baccion);

            if ($resultado->execute()) {
                $conexion->commit();
                $response = ["SI", "Adquisición elimina"];
            } else {
                $conexion->rollback();
                $response = ["NO", "Este aquisicion ya no se puede eliminar."];
            }
        } else {
            $conexion->rollback();
            $response = ["NO", "Esta adquisición ya no se puede eliminar."];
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
