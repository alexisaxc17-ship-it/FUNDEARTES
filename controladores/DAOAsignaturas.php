<?php
$opcion = isset($_REQUEST["opcion"]) ? $_REQUEST["opcion"] : "";

if ($opcion == 'obtener') {
    include "../config/conexion.php";

    // Obtener el ID del estudiante (ajusta esto según tu lógica)
    $idEstudiante = isset($_REQUEST["baction"]) ? $_REQUEST["baction"] : "";

    // Consulta SQL para obtener las asignaturas
    if (empty($idEstudiante)) {
        // Si no hay un ID de estudiante, obtener todas las asignaturas disponibles
        $sql = "SELECT idAsignatura, nombreAsignatura FROM asignatura WHERE estado='ACTIVO'";
        $stmt = $conexion->prepare($sql);
    } else {
        // Si hay un ID de estudiante, obtener las asignaturas asociadas a ese estudiante
        $sql = "SELECT a.idAsignatura, a.nombreAsignatura FROM asignatura a
                JOIN detalleasignaturas da ON a.idAsignatura = da.idAsignatura
                WHERE da.idEstudiante = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("s", $idEstudiante);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $asignaturasDelEstudiante = array();

    while ($fila = $result->fetch_assoc()) {
        $asignaturasDelEstudiante[] = array(
            'id' => $fila['idAsignatura'],
            'nombre' => $fila['nombreAsignatura']
        );
    }

    // Devolver las asignaturas como respuesta JSON
    header('Content-Type: application/json');
    echo json_encode($asignaturasDelEstudiante);

    $stmt->close();
    $conexion->close();
}

if ($opcion == 'registro') {

    $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : '';

    $nombreAsignatura = isset($_REQUEST["nombreAsignatura"]) ? $_REQUEST["nombreAsignatura"] : "";
    $baccionAsignatura = isset($_REQUEST["baccionAsignatura"]) ? $_REQUEST["baccionAsignatura"] : "";



    if (empty($baccionAsignatura)) {

        if (empty($nombreAsignatura)) {
            $response = ["NO", "Rellene los campos antes de continuar"];
        } else {
            if (buscarNombre($nombreAsignatura, $baccionAsignatura) == 1) {
                $response = ["NO", "No se puede repetir asignatura"];
            } else if (strlen($nombreAsignatura) <= 2) {
                $response = ["NO", "El nombre tiene que tener por lo menos 3 caracteres"];
            } else if (preg_match('/[0-9]/', $nombreAsignatura)) {
                $response = ["NO", "El nombre de la asignatura no debe contener números"];
            } else {
                include "../config/conexion.php";
                $conexion->query("START TRANSACTION");

                $nombreAsignatura = strtoupper($nombreAsignatura);
                $codigo = genera_codigo($nombreAsignatura);
                $estado = "ACTIVO";

                $resultado = $conexion->prepare("INSERT INTO asignatura(idAsignatura,nombreAsignatura,estado,bitacora) VALUES(?,?,?,?)");

                $resultado->bind_param('ssss', $codigo, $nombreAsignatura, $estado,$usu);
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
        if (empty($nombreAsignatura)) {
            $response = ["NO", "Rellene los campos antes de decontinuar"];
        } else {
            if (strlen($nombreAsignatura) <= 2) {
                $response = ["NO", "El nombre tiene que tener por lo menos 3 caracteres"];
            } else if (preg_match('/[0-9]/', $nombreAsignatura)) {
                $response = ["NO", "El nombre de la asignatura no debe contener números"];
            } else {
                if (buscarNombre($nombreAsignatura, $baccionAsignatura) == 0) {
                    if (buscarNombre($nombreAsignatura, '') == 1) {
                        $response = ["NO", "se puede repetir nombre"];
                    } else {
                        include "../config/conexion.php";
                        $conexion->query("START TRANSACTION");


                        $nombre = strtoupper($nombreAsignatura);
                        $resultado = $conexion->prepare("UPDATE asignatura set nombreAsignatura=?, bitacora=? where idAsignatura=?");

                        $resultado->bind_param('sss', $nombre,$usu, $baccionAsignatura);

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


                    $nombre = strtoupper($nombreAsignatura);
                    $resultado = $conexion->prepare("UPDATE asignatura set nombreAsignatura=?, bitacora=? where idAsignatura=?");

                    $resultado->bind_param('sss', $nombre,$usu, $baccionAsignatura);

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
if ($opcion == 'eliminarAsignatura') {

    $baccionAsignatura = isset($_REQUEST["baccionAsignatura"]) ? $_REQUEST["baccionAsignatura"] : "";

    if (empty($baccionAsignatura)) {

        $response = ["NO", "No entra"];
    } else {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $resultado = $conexion->prepare("DELETE FROM asignatura where idAsignatura=?");

        $resultado->bind_param('s', $baccionAsignatura);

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
if ($opcion == 'bajaAsignatura') {
    $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : '';

    $baccionAsignatura = isset($_REQUEST["baccionAsignatura"]) ? $_REQUEST["baccionAsignatura"] : "";

    if (empty($baccionAsignatura)) {

        $response = ["NO", "No entra"];
    } else {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $resultado = $conexion->prepare("UPDATE asignatura SET estado='INACTIVO',bitacora=? where idAsignatura = ?;");

        $resultado->bind_param('ss',$usu, $baccionAsignatura);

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
if ($opcion == 'altaAsignatura') {
    $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : '';

    $baccionAsignatura = isset($_REQUEST["baccionAsignatura"]) ? $_REQUEST["baccionAsignatura"] : "";

    if (empty($baccionAsignatura)) {

        $response = ["NO", "No entra"];
    } else {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $resultado = $conexion->prepare("UPDATE asignatura SET estado='ACTIVO',bitacora=? where idAsignatura = ?;");

        $resultado->bind_param('ss',$usu, $baccionAsignatura);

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


function buscarNombre($nombreAsignatura, $baccionAsignatura)
{

    if (empty($baccionAsignatura)) {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $sql = "SELECT * from asignatura  where nombreAsignatura='$nombreAsignatura'";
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
        $sql = "SELECT * from asignatura  where idAsignatura='$baccionAsignatura' and nombreAsignatura='$nombreAsignatura' ";
        $result = mysqli_query($conexion, $sql);
        if (mysqli_num_rows($result) > 0) {
            //si mayor que 0 no habido cambios en los nombres debe deja insertar

            return 1;
            $conexion->commit();
        }
    }
}
