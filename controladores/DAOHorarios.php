<?php
$opcion = isset($_REQUEST["opcion"]) ? $_REQUEST["opcion"] : "";
if ($opcion == 'buscar') {

    $idHorario = isset($_REQUEST["idHorario"]) ? $_REQUEST["idHorario"] : "";


    include "../config/conexion.php";

    $sql = "SELECT idHorario,dia,horaInicio,horaFin,idAsisgnatura,estado,idAula,idEmpleado FROM horarios where idHorario=?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $idHorario);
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

    $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : '';
    $diaHorario = isset($_REQUEST["diaHorario"]) ? $_REQUEST["diaHorario"] : "";
    $horaInicio = isset($_REQUEST["horaInicio"]) ? $_REQUEST["horaInicio"] : "";
    $horaFin = isset($_REQUEST["horaFin"]) ? $_REQUEST["horaFin"] : "";
    $idAsignatura = isset($_REQUEST["idAsignatura"]) ? $_REQUEST["idAsignatura"] : "";
    $idAula = isset($_REQUEST["idAula"]) ? $_REQUEST["idAula"] : "";
    $idEmpleado = isset($_REQUEST["idEmpleado"]) ? $_REQUEST["idEmpleado"] : "";
    $baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : "";



    if (empty($baccion)) {

        if (empty($diaHorario) || empty($horaInicio) || empty($horaFin) || empty($idAsignatura) || empty($idAula) || empty($idEmpleado)) {
            $response = ["NO", "Rellene los campos antes de continuar"];
        } else {
            if (verificarHoraInicio($diaHorario, $horaInicio, $horaFin, $idAula) == 1) {
                $response = ["NO", "Hay horarios existentes en esa hora y el dia"];
            } else if (verificarEmpleado($diaHorario, $horaInicio, $horaFin, $idEmpleado) == 1) {
                $response = ["NO", "El empleado ya tiene un horario registrado"];
            } else if (verificarHoraFin($diaHorario,$horaFin,$idAula) == 1) {
                $response = ["NO", "Hay horarios existentes en esa hora y el dia"];
            } else if (strlen($diaHorario) <= 2) {
                $response = ["NO", "El dia tiene que tener por lo menos 3 caracteres"];
            } else if (preg_match('/[0-9]/', $diaHorario)) {
                $response = ["NO", "El dia horario no debe contener números"];
            } else {
                include "../config/conexion.php";
                $conexion->query("START TRANSACTION");

                $diaHorario = strtoupper($diaHorario);
                $horaInicio = strtoupper($horaInicio);
                $horaFin = strtoupper($horaFin);
                $idAsignatura = strtoupper($idAsignatura);
                $estado = "ACTIVO";
                $idAula = strtoupper($idAula);
                $idEmpleado = strtoupper($idEmpleado);

                $resultado = $conexion->prepare("INSERT INTO horarios(dia,horaInicio,horaFin,idAsisgnatura,estado,idAula,idEmpleado,bitacora) VALUES(?,?,?,?,?,?,?,?)");

                $resultado->bind_param('ssssssss', $diaHorario, $horaInicio, $horaFin, $idAsignatura, $estado, $idAula, $idEmpleado,$usu);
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
        if (empty($diaHorario) || empty($horaInicio) || empty($horaFin) || empty($idAsignatura) || empty($idAula) || empty($idEmpleado)) {
            $response = ["NO", "Rellene los campos antes de decontinuar"];
        } else {
            if (verificarHoraInicio($diaHorario, $horaInicio, $horaFin, $idAula) == 1) {
                $response = ["NO", "Hay horarios existentes en esa hora y el dia"];
            } else if (verificarEmpleado($diaHorario, $horaInicio, $horaFin, $idEmpleado) == 1) {
                $response = ["NO", "El empleado ya tiene un horario registrado"];
            } else if (verificarHoraFin($diaHorario,$horaFin,$idAula) == 1) {
                $response = ["NO", "Hay horarios existentes en esa hora y el dia"];
            } else if (strlen($diaHorario) <= 2) {
                $response = ["NO", "El dia tiene que tener por lo menos 3 caracteres"];
            } else if (preg_match('/[0-9]/', $diaHorario)) {
                $response = ["NO", "El dia horario no debe contener números"];
            } else {
                include "../config/conexion.php";
                $conexion->query("START TRANSACTION");

                $idHorario = $baccion;
                $diaHorario = strtoupper($diaHorario);
                $horaInicio = strtoupper($horaInicio);
                $horaFin = strtoupper($horaFin);
                $idAsignatura = strtoupper($idAsignatura);
                $idAula = strtoupper($idAula);
                $idEmpleado = strtoupper($idEmpleado);
                $resultado = $conexion->prepare("UPDATE horarios set dia=?,horaInicio=?,horaFin=?,idAsisgnatura=?,idAula=?,idEmpleado=?,bitacora=? where idHorario=?");

                $resultado->bind_param('sssssssi', $diaHorario, $horaInicio, $horaFin, $idAsignatura, $idAula, $idEmpleado,$usu, $idHorario);

                if ($resultado->execute()) {
                    $conexion->commit();
                    $response = ["SI", "Datos Actualizados"];
                } else {
                    $conexion->rollback();
                    $response = ["NO", "Error de Almacenamiento"];
                }
                //    }

            }
        }
    }

    echo json_encode($response);
}

if ($opcion == 'eliminarHorario') {

    $baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : "";

    if (empty($baccion)) {

        $response = ["NO", "No entra"];
    } else {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $resultado = $conexion->prepare("DELETE FROM horarios where idHorario=?");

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
if ($opcion == 'bajaHorario') {
    $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : '';
    $baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : "";

    if (empty($baccion)) {

        $response = ["NO", "No entra"];
    } else {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $resultado = $conexion->prepare("UPDATE horarios SET estado='INACTIVO',bitacora=? where idHorario = ?;");

        $resultado->bind_param('ss', $usu,$baccion);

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
if ($opcion == 'altaHorario') {
    $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : '';
    $baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : "";

    if (empty($baccion)) {

        $response = ["NO", "No entra"];
    } else {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $resultado = $conexion->prepare("UPDATE horarios SET estado='ACTIVO',bitacora=? where idHorario = ?;");

        $resultado->bind_param('ss', $usu,$baccion);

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


//funcion para verificar si el empleado ya tiene un horario registrado
function verificarEmpleado($diaHorario, $horaInicio, $horaFin,$idEmpleado)
{

    include "../config/conexion.php";
    $conexion->query("START TRANSACTION");

    $sql = "SELECT * FROM horarios
    where dia='$diaHorario' AND CAST(horaInicio as time) >= '$horaInicio' 
       AND CAST(horaInicio as time) < '$horaFin' AND idEmpleado='$idEmpleado'";

    $result = mysqli_query($conexion, $sql);
    if (mysqli_num_rows($result) > 0) {
        return 1;
        $conexion->rollback();
    } else {
        return 0;
        $conexion->commit();
    }
}

//Para verificar si el aula esta ocupada en la hora que se esta ponioendo y tambian ya verifica otro parametro el de la hora final
function verificarHoraInicio($diaHorario, $horaInicio, $horaFin, $idAula)
{

    include "../config/conexion.php";
    $conexion->query("START TRANSACTION");

    $sql = "SELECT * FROM horarios
    where dia='$diaHorario' AND CAST(horaInicio as time) >= '$horaInicio' 
       AND CAST(horaInicio as time) < '$horaFin' AND idAula='$idAula'";

    $result = mysqli_query($conexion, $sql);
    if (mysqli_num_rows($result) > 0) {
        return 1;
        $conexion->rollback();
    } else {
        return 0;
        $conexion->commit();
    }
}

//Para verificar si el Aula esta ocupada en la hora que se esta poniendo
function verificarHoraFin($diaHorario,$horaFin,$idAula)
{

    include "../config/conexion.php";
    $conexion->query("START TRANSACTION");

    $sql = "SELECT * FROM horarios
    where dia='$diaHorario' AND CAST(horaInicio as time) < '$horaFin' 
       AND CAST(horaFin as time) > '$horaFin' AND idAula='$idAula'";

    $result = mysqli_query($conexion, $sql);
    if (mysqli_num_rows($result) > 0) {
        return 1;
        $conexion->rollback();
    } else {
        return 0;
        $conexion->commit();
    }
}

