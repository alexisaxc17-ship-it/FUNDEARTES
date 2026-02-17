<?php
$opcion = isset($_REQUEST["opcion"]) ? $_REQUEST["opcion"] : "";


if ($opcion == 'registro') {

    $tipo = isset($_REQUEST["tipo"]) ? ($_REQUEST["tipo"]) : '';
    $estudiante = ($tipo === "ESTUDIANTE") ? $_POST['estudiante'] : null;
    $empleado = ($tipo === "EMPLEADO") ? $_POST['empleado'] : null;

    $detallesPrestamoJSON = isset($_REQUEST["detallesPrestamo"]) ? $_REQUEST["detallesPrestamo"] : '';
    $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : "";

    $baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : "";


    $detallesPrestamoJSON = json_decode($detallesPrestamoJSON, true);

    if (empty($baccion)) {
        date_default_timezone_set('America/El_Salvador');

        $fecha = date("Y-m-d");
        $hora = date("H:i:s");

        $idPrestamo = genera_codigo($fecha);
        $estado = "Prestado";

        //$estado = "ACTIVO";

        include "../config/conexion.php";

        $conexion->query("START TRANSACTION");


        if (empty($estudiante)) {
            $resultado = $conexion->prepare("INSERT INTO `prestamoinstrumento` (`idPrestamo`, `fechaPrestamo`, `horaEntrega`, `idEmpleado`, `bitacora`, `estado`) VALUES (?,?,?,?,?,?)");
            $resultado->bind_param('ssssss', $idPrestamo, $fecha, $hora, $empleado, $usu, $estado);

        } else {
            $resultado = $conexion->prepare("INSERT INTO `prestamoinstrumento` (`idPrestamo`, `fechaPrestamo`, `horaEntrega`, `idEstudiante`, `bitacora`, `estado`) VALUES (?,?,?,?,?,?)");
            $resultado->bind_param('ssssss', $idPrestamo, $fecha, $hora, $estudiante, $usu, $estado);

        }

        if ($resultado->execute()) {
            $conexion->commit();

            foreach ($detallesPrestamoJSON as $detalle) {
                $idInventario = $detalle['idInventario'];

                $idDetalle = genera_codigo($idPrestamo);

                $sql = "INSERT INTO `detalleprestamos` (`id`, `idInventario`, `idPrestamo`, `estado`) VALUES (?,?,?,?)";
                $stmt = $conexion->prepare($sql);
                $stmt->bind_param("ssss", $idDetalle, $idInventario, $idPrestamo, $estado);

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

        $resultado = $conexion->prepare("DELETE FROM prestamoinstrumento where idPrestamo=?");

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






if ($opcion == 'edictar') {

    $baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : "";

    if (empty($baccion)) {
        $response = ["NO", "No entra"];
    } else {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        date_default_timezone_set('America/El_Salvador');

        $fecha = date("Y-m-d");
        $hora = date("H:i:s");


        $estado = "Entregado";
        $resultado = $conexion->prepare("UPDATE prestamoinstrumento set estado=?, fechadevolucion=?, horaDevolucion=? WHERE idPrestamo = ?
        ");

        $resultado->bind_param('ssss', $estado, $fecha, $hora, $baccion);

        if ($resultado->execute()) {
            $conexion->commit();

            $resultado = $conexion->prepare("UPDATE detalleprestamos set estado=? WHERE idPrestamo = ?");

            $resultado->bind_param('ss', $estado, $baccion);

            if ($resultado->execute()) {
                $conexion->commit();
                $response = ["SI", "Datos Actualizados"];
            } else {
                $conexion->rollback();
                $response = ["NO", "Error de Almacenamiento"];
            }

        } else {
            $conexion->rollback();
            $response = ["NO", "Error de Almacenamiento"];
        }
    }
    echo json_encode($response);
}

if ($opcion == 'edictar2') {

    $baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : "";

    if (empty($baccion)) {
        $response = ["NO", "No entra"];
    } else {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        date_default_timezone_set('America/El_Salvador');

        $fecha = date("Y-m-d");
        $hora = date("H:i:s");


        $estado = "Entregado";
        $resultado = $conexion->prepare("UPDATE prestamoinstrumento set estado=?, fechadevolucion=?, horaDevolucion=? WHERE idPrestamo = ?
        ");

        $resultado->bind_param('ssss', $estado, $fecha, $hora, $baccion);

        if ($resultado->execute()) {
            $conexion->commit();


            $sql11 = "SELECT
            *,
            inventario.estado,
            inventario.idInventario,
            prestamoinstrumento.idPrestamo 
        FROM
            inventario
            INNER JOIN detalleprestamos ON inventario.idInventario = detalleprestamos.idInventario
            INNER JOIN prestamoinstrumento ON detalleprestamos.idPrestamo = prestamoinstrumento.idPrestamo 
        WHERE
            detalleprestamos.idPrestamo = ?";
            $stmt11 = $conexion->prepare($sql11);
            $stmt11->bind_param('s', ($baccion));
            $stmt11->execute();
            $result11 = $stmt11->get_result();

            while ($fila = $result11->fetch_assoc()) {
                $estadoDEtalle = "MANTENIMIENTO";
                $resultado = $conexion->prepare("UPDATE inventario set estado=? WHERE idInventario = ?
                ");

                $resultado->bind_param('ss', $estadoDEtalle, $fila['idInventario']);
                if ($resultado->execute()) {
                    $conexion->commit();
                    $response = ["SI", "Datos Actualizados"];
                } else {
                    $conexion->rollback();
                    $response = ["NO", "Error de Almacenamiento"];
                }
            }








            $resultado = $conexion->prepare("UPDATE detalleprestamos set estado=? WHERE idPrestamo = ?");

            $resultado->bind_param('ss', $estado, $baccion);

            if ($resultado->execute()) {
                $conexion->commit();
                $response = ["SI", "Datos Actualizados"];
            } else {
                $conexion->rollback();
                $response = ["NO", "Error de Almacenamiento"];
            }

        } else {
            $conexion->rollback();
            $response = ["NO", "Error de Almacenamiento"];
        }
    }
    echo json_encode($response);
}




if ($opcion == 'edictar3') {

    $baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : "";

    if (empty($baccion)) {
        $response = ["NO", "No entra"];
    } else {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        date_default_timezone_set('America/El_Salvador');

        $fecha = date("Y-m-d");
        $hora = date("H:i:s");


        $estado = "Entregado";
        $resultado = $conexion->prepare("UPDATE prestamoinstrumento set estado=?, fechadevolucion=?, horaDevolucion=? WHERE idPrestamo = ?
        ");

        $resultado->bind_param('ssss', $estado, $fecha, $hora, $baccion);

        if ($resultado->execute()) {
            $conexion->commit();


            $sql11 = "SELECT
            *,
            inventario.estado,
            inventario.idInventario,
            prestamoinstrumento.idPrestamo 
        FROM
            inventario
            INNER JOIN detalleprestamos ON inventario.idInventario = detalleprestamos.idInventario
            INNER JOIN prestamoinstrumento ON detalleprestamos.idPrestamo = prestamoinstrumento.idPrestamo 
        WHERE
            detalleprestamos.idPrestamo = ?";
            $stmt11 = $conexion->prepare($sql11);
            $stmt11->bind_param('s', ($baccion));
            $stmt11->execute();
            $result11 = $stmt11->get_result();

            while ($fila = $result11->fetch_assoc()) {
                $estadoDEtalle = "MANTENIMIENTO";
                $resultado = $conexion->prepare("UPDATE inventario set estado=? WHERE idInventario = ?
                ");

                $resultado->bind_param('ss', $estadoDEtalle, $fila['idInventario']);
                if ($resultado->execute()) {
                    $conexion->commit();
                    $response = ["SI", "Datos Actualizados"];
                } else {
                    $conexion->rollback();
                    $response = ["NO", "Error de Almacenamiento"];
                }
            }



            $estuOemp = "SELECT
            *,
            inventario.estado,
            inventario.idInventario,
            prestamoinstrumento.idPrestamo 
        FROM
            inventario
            INNER JOIN detalleprestamos ON inventario.idInventario = detalleprestamos.idInventario
            INNER JOIN prestamoinstrumento ON detalleprestamos.idPrestamo = prestamoinstrumento.idPrestamo 
        WHERE
            detalleprestamos.idPrestamo = ?";
            $stmtestuOemp = $conexion->prepare($estuOemp);
            $stmtestuOemp->bind_param('s', ($baccion));
            $stmtestuOemp->execute();
            $resultstmtestuOemp = $stmtestuOemp->get_result();
            $filastuOemp =  $resultstmtestuOemp->fetch_assoc();
            $reputacion='1';

            if (empty( $filastuOemp['idEstudiante'])) {
                $resultado = $conexion->prepare("UPDATE empleado set reputacion=? WHERE idEmpleado = ?");

                $resultado->bind_param('ss',$reputacion, $filastuOemp['idEmpleado']);

                if ($resultado->execute()) {
                    $conexion->commit();
                    $response = ["SI", "Datos Actualizados"];
                } else {
                    $conexion->rollback();
                    $response = ["NO", "Error de Almacenamiento"];
                }

            } else {

                $resultado = $conexion->prepare("UPDATE estudiante set reputacion=? WHERE idEstudiante = ?");

                $resultado->bind_param('ss',$reputacion, $filastuOemp['idEstudiante']);

                if ($resultado->execute()) {
                    $conexion->commit();
                    $response = ["SI", "Datos Actualizados"];
                } else {
                    $conexion->rollback();
                    $response = ["NO", "Error de Almacenamiento"];
                }

            }



















            $resultado = $conexion->prepare("UPDATE detalleprestamos set estado=? WHERE idPrestamo = ?");

            $resultado->bind_param('ss', $estado, $baccion);

            if ($resultado->execute()) {
                $conexion->commit();
                $response = ["SI", "Datos Actualizados"];
            } else {
                $conexion->rollback();
                $response = ["NO", "Error de Almacenamiento"];
            }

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
