<?php
include "../config/conexion.php";
include "enviar_correo.php";

$opcion = isset($_REQUEST["opcion"]) ? $_REQUEST["opcion"] : "";

if ($opcion == 'buscarEstudiante') {
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["idEstudiante"])) {
        $idEstudiante = $_POST["idEstudiante"];

        // Verificar si el estudiante tiene matrícula pendiente
        $sqlMatriculaPendiente = "SELECT *, CONCAT(estudiante.nombreEstudiante, ' ', estudiante.apellidoEstudiante) AS nombreCompleto 
                                   FROM mensualidad
                                   INNER JOIN estudiante ON mensualidad.idEstudiante = estudiante.idEstudiante
                                   WHERE mensualidad.idEstudiante = ? 
                                         AND mensualidad.tipoPago = 'MATRICULA' 
                                         AND mensualidad.estado = 'PENDIENTE' 
                                         AND YEAR(mensualidad.mesMensualidad) = YEAR(CURDATE())";
        $stmtMatriculaPendiente = $conexion->prepare($sqlMatriculaPendiente);
        $stmtMatriculaPendiente->bind_param("s", $idEstudiante);
        $stmtMatriculaPendiente->execute();
        $resultMatriculaPendiente = $stmtMatriculaPendiente->get_result();

        if ($resultMatriculaPendiente->num_rows > 0) {
            $detalleMatricula = $resultMatriculaPendiente->fetch_assoc();
            echo json_encode(["detalleMatricula" => $detalleMatricula]);
            exit;
        }

        // Verificar si el estudiante tiene cuotas pendientes
        $sqlCuotasPendientes = "SELECT *, CONCAT(estudiante.nombreEstudiante, ' ', estudiante.apellidoEstudiante) AS nombreCompleto 
                                FROM mensualidad
                                INNER JOIN estudiante ON mensualidad.idEstudiante = estudiante.idEstudiante
                                WHERE mensualidad.idEstudiante = ? 
                                      AND mensualidad.tipoPago = 'CUOTA' 
                                      AND mensualidad.estado = 'PENDIENTE' 
                                      AND YEAR(mensualidad.mesMensualidad) = YEAR(CURDATE())";
        $stmtCuotasPendientes = $conexion->prepare($sqlCuotasPendientes);
        $stmtCuotasPendientes->bind_param("s", $idEstudiante);
        $stmtCuotasPendientes->execute();
        $resultCuotasPendientes = $stmtCuotasPendientes->get_result();

        if ($resultCuotasPendientes->num_rows > 0) {
            $cuotasPendientes = $resultCuotasPendientes->fetch_all(MYSQLI_ASSOC);
            echo json_encode(["cuotasPendientes" => $cuotasPendientes]);
            exit;
        }

        // Verificar si todas las cuotas y matrículas del estudiante están canceladas
        $sqlSolvente = "SELECT COUNT(*) AS numFilas 
                        FROM mensualidad
                        WHERE idEstudiante = ? 
                              AND estado = 'CANCELADA' 
                              AND YEAR(mesMensualidad) = YEAR(CURDATE())";
        $stmtSolvente = $conexion->prepare($sqlSolvente);
        $stmtSolvente->bind_param("s", $idEstudiante);
        $stmtSolvente->execute();
        $resultSolvente = $stmtSolvente->get_result();
        $numFilas = $resultSolvente->fetch_assoc()["numFilas"];

        if ($numFilas > 0) {
            // El estudiante está solvente
            echo json_encode(["solvente" => true]);
            exit;
        }

        // Si no cumple ninguna de las condiciones anteriores, entonces puede realizar una nueva matrícula
        echo json_encode(["mensaje" => "Puede realizar una nueva matrícula"]);
    } else {
        echo json_encode(["error" => "Solicitud no válida"]);
    }
}

function obtenerProximoRecibo($conexion)
{
    $sql = "SELECT MAX(numeroPago) AS maxRecibo FROM mensualidad";

    $result = $conexion->query($sql);
    $maxRecibo = ($result->num_rows > 0) ? $result->fetch_assoc()['maxRecibo'] : 0;

    return $maxRecibo + 1;
}


function tieneHermanos($conexion, $idEstudiante)
{
    // Obtener el valor del campo tieneHermanos
    $sqlTieneHermanos = "SELECT hermanos FROM estudiante WHERE idEstudiante = ?";
    $stmtTieneHermanos = $conexion->prepare($sqlTieneHermanos);
    $stmtTieneHermanos->bind_param("s", $idEstudiante);
    $stmtTieneHermanos->execute();
    $resultTieneHermanos = $stmtTieneHermanos->get_result();
    
    if ($resultTieneHermanos->num_rows > 0) {
        $rowTieneHermanos = $resultTieneHermanos->fetch_assoc();
        return $rowTieneHermanos['hermanos'] == 1;
    }

    return false;
}

if ($opcion == 'realizarPagoCuota') {

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $idPago = isset($_REQUEST["idPago"]) ? $_REQUEST["idPago"] : "";
        $fechaPago = isset($_REQUEST["fechaPago"]) ? $_REQUEST["fechaPago"] : "";
        $estado = isset($_REQUEST["estado"]) ? $_REQUEST["estado"] : "";
        $valor = isset($_REQUEST["valor"]) ? $_REQUEST["valor"] : "";
        $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : "";

        $conexion->query("START TRANSACTION");
        $numResivo = obtenerProximoRecibo($conexion);
        $resultado = $conexion->prepare("UPDATE mensualidad SET  fechaCancelacion=?, estado=? ,cuota=?,bitacora=? WHERE idMensualidad=?");
        $resultado->bind_param('ssiss', $fechaPago, $estado, $valor,$usu,$idPago);

        if ($resultado->execute()) {
            // Obtener el próximo correlativo de la tabla mensualida

            $conexion->commit();
            $response = ["SI", "Datos Actualizados"];
        } else {
            $conexion->rollback();
            $response = ["NO", "Error de Almacenamiento"];
        }
    }
}

if ($opcion == 'realizarMatricula') {

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : "";
        $idEstudiante = isset($_REQUEST["idEstudiante"]) ? $_REQUEST["idEstudiante"] : "";
        $tipoMensualidad = "MATRICULA";  // o el tipo que corresponda
        $fechaActual = date("Y-m-d");
        $conexion->query("START TRANSACTION");
                $queryConfiguracion = $conexion->query("SELECT precioMatricula FROM configuracion");
                $valorMatricula = ($queryConfiguracion->fetch_assoc()['precioMatricula']);

                $resultadoMensualidad = $conexion->prepare("INSERT INTO mensualidad(idEstudiante, tipoPago, cuota, estado,mesMensualidad,bitacora) VALUES (?, ?, ?, 'PENDIENTE',?,?)");
                $resultadoMensualidad->bind_param('sssss', $idEstudiante, $tipoMensualidad, $valorMatricula,$fechaActual,$usu  );

        if ($resultadoMensualidad->execute()) {
            $conexion->commit();
            $response = ["SI", "Datos Actualizados"];
        } else {
            $conexion->rollback();
            $response = ["NO", "Error de Almacenamiento"];
        }
    }
}
if ($opcion == 'realizarPagoMatricula') {

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $idPago = isset($_REQUEST["idPago"]) ? $_REQUEST["idPago"] : "";
        $idEstudiante = isset($_REQUEST["idEstudiante"]) ? $_REQUEST["idEstudiante"] : "";
        $fechaPago = isset($_REQUEST["fechaPago"]) ? $_REQUEST["fechaPago"] : "";
        $estado = isset($_REQUEST["estado"]) ? $_REQUEST["estado"] : "";
        $valor = isset($_REQUEST["valor"]) ? $_REQUEST["valor"] : "";
        $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : "";
        $conexion->query("START TRANSACTION");
        $resultado = $conexion->prepare("UPDATE mensualidad SET  fechaCancelacion=?, estado=? ,cuota=?,bitacora=? WHERE idMensualidad=?");
        $resultado->bind_param('ssiss', $fechaPago, $estado, $valor,$usu,$idPago);

        if ($resultado->execute()) {
            // Obtener el próximo correlativo de la tabla mensualidad
            $proximoRecibo = obtenerProximoRecibo($conexion);

            // Insertar pagos de cuotas pendientes para los meses restantes hasta diciembre del año actual
            $mesActual = date('m');
            $cuotasRestantes = 12 - $mesActual + 1;

            $fechaActual = new DateTime();
            $primerDiaMesActual = new DateTime($fechaActual->format('Y-m-01'));
            $intervalo = $fechaActual->diff($primerDiaMesActual);

            $proximoMes = ($intervalo->days <= 15) ? $primerDiaMesActual->format('Y-m-d') : $primerDiaMesActual->modify('+1 month')->format('Y-m-d');

            $sqlCuotas = "INSERT INTO mensualidad (idEstudiante, tipoPago, estado, mesMensualidad, numeroPago,bitacora)
                          VALUES (?, 'CUOTA', 'PENDIENTE', ?, ?, ?)";

            for ($i = 1; $i <= $cuotasRestantes; $i++) {
                $stmtCuotas = $conexion->prepare($sqlCuotas);
                $stmtCuotas->bind_param('ssis', $idEstudiante, $proximoMes, $proximoRecibo,$usu);
                $stmtCuotas->execute();

                // Calcular el próximo mes
                $fechaPago = new DateTime($proximoMes);
                $fechaPago->modify('+1 month');
                $proximoMes = $fechaPago->format('Y-m-d');
                $proximoRecibo++; // Incrementar el número de recibo
            }

            $conexion->commit();
            $response = ["SI", "Datos Actualizados"];
        } else {
            $conexion->rollback();
            $response = ["NO", "Error de Almacenamiento"];
        }
    }
}
?>