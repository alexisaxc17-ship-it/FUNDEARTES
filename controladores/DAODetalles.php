<?php
$opcion = isset($_REQUEST["opcion"]) ? $_REQUEST["opcion"] : "";





if ($opcion == 'mantenimiento') {

    $id = isset($_REQUEST["baccionE"]) ? ($_REQUEST["baccionE"]) : '';
    $estadoActual = isset($_REQUEST["estadoActual"]) ? $_REQUEST["estadoActual"] : '';

    if (empty($estadoActual) || empty($id)) {
        $response = ["NO", "Error al Actualizar Estado"];
    } else {

        if (strcmp($estadoActual, "ACTIVO") == 0) {

            include "../config/conexion.php";
            $conexion->query("START TRANSACTION");

            $resultado = $conexion->prepare("UPDATE inventario SET estado='MANTENIMIENTO', estadoDelBien='REPARACION' where idInventario=?");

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

