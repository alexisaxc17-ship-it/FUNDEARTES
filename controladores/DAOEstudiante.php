<?php
$opcion = isset($_REQUEST["opcion"]) ? $_REQUEST["opcion"] : "";

if ($opcion == 'buscar') {

    $dui = isset($_REQUEST["dui"]) ? $_REQUEST["dui"] : "";


    include "../config/conexion.php";

    $sql = "SELECT * FROM estudiante where idEstudiante=?";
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


date_default_timezone_set('America/El_Salvador');

if ($opcion == 'registro') {

    $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : '';
    $baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : '';

    // campos segun base de datos

    $nombres = isset($_REQUEST["nombres"]) ? $_REQUEST["nombres"] : '';
    $apellidos = isset($_REQUEST["apellidos"]) ? $_REQUEST["apellidos"] : '';
    $fechaNac = isset($_REQUEST["fechaNac"]) ? $_REQUEST["fechaNac"] : '';
    $foto = isset($_FILES["foto"]) ? $_FILES["foto"] : '';
    $fotoPartida = isset($_FILES["fotoPartida"]) ? $_FILES["fotoPartida"] : '';
    $urlFoto = isset($_REQUEST["urlFoto"]) ? $_REQUEST["urlFoto"] : '';
    $urlFotoPartida = isset($_REQUEST["urlFotoPartida"]) ? $_REQUEST["urlFotoPartida"] : '';
    $lugarTrabajo = isset($_REQUEST["lugarTrabajo"]) ? $_REQUEST["lugarTrabajo"] : '';
    $direccion = isset($_REQUEST["direccion"]) ? $_REQUEST["direccion"] : '';
    $estadoCivil = isset($_REQUEST["estadoCivil"]) ? $_REQUEST["estadoCivil"] : '';
    $detallePadecimientos = isset($_REQUEST["detallePadecimientos"]) ? $_REQUEST["detallePadecimientos"] : '';
    $estado = isset($_REQUEST["estado"]) ? $_REQUEST["estado"] : '';
    $folio = isset($_REQUEST["folio"]) ? $_REQUEST["folio"] : '';
    $tomo = isset($_REQUEST["tomo"]) ? $_REQUEST["tomo"] : '';
    $libro = isset($_REQUEST["libro"]) ? $_REQUEST["libro"] : '';
    $certificado = isset($_REQUEST["certificado"]) ? $_REQUEST["certificado"] : '';
    $hermanos = isset($_REQUEST["hermanos"]) ? $_REQUEST["hermanos"] : '';
    $partida = isset($_REQUEST["presentaPartida"]) ? $_REQUEST["presentaPartida"] : '';
    $ahora = date("Y-m-d");

    //Datos Responsable y familiares
    $convivenciaFamiliar = isset($_REQUEST["convivenciaFamiliar"]) ? $_REQUEST["convivenciaFamiliar"] : '';
    $nombreMadre = isset($_REQUEST["nombreMadre"]) ? $_REQUEST["nombreMadre"] : '';
    $nombrePadre = isset($_REQUEST["nombrePadre"]) ? $_REQUEST["nombrePadre"] : '';
    $nombreResponsable = isset($_REQUEST["nombreResponsable"]) ? $_REQUEST["nombreResponsable"] : '';
    $telefonoResponsable = isset($_REQUEST["telefonoResponsable"]) ? $_REQUEST["telefonoResponsable"] : '';

    //mayor de edad
    $dui = isset($_REQUEST["dui"]) ? $_REQUEST["dui"] : '';
    $correo = isset($_REQUEST["correo"]) ? $_REQUEST["correo"] : '';

    //asignaturas
    $asignaturasSeleccionadasJSON = isset($_REQUEST["asignaturas"]) ? $_REQUEST["asignaturas"] : '[]';

    // Decodificar la cadena JSON a un array de PHP
    $asignaturasSeleccionadas = json_decode($asignaturasSeleccionadasJSON, true);
    $numeroAsignaturasSeleccionadas = count($asignaturasSeleccionadas);


    if (empty($baccion)) {

        if (empty($foto) || empty($nombres) || empty($apellidos)) {
            $response = ["NO", "Rellene los campos (*) antes de continuar"];
        } else if (validacionNombre($nombres) == false) {
            $response = ["NO", "El nombre no es valido"];
        } else if (validacionNombre($apellidos) == false) {
            $response = ["NO", "El apelliido no es valido guardar"];
        } else if (!empty($dui) && validarExistenciaDui($dui, $baccion) == 1) {  //metodo retorna 1 si existe dui
            $response = ["NO", "El DUI ingresado ya existe"];
        } else  if (sizeof($asignaturasSeleccionadas) < 1) {
            $response = ["NO", "Asignaturas no Selecionadas"];
        } else  if (sizeof($asignaturasSeleccionadas) > 3) {
            $response = ["NO", "Asignaturas estan limitadas a 3"];
        } elseif ($partida == "FALSE") {

            $nombres = strtoupper($nombres);
            $apellidos = strtoupper($apellidos);
            $idEstudiante = genera_codigo($apellidos);
            $estado = "ACTIVO";


            //movimientos de la foto del estudiante

            $imgNombre = 'est_' . $idEstudiante . '_' . md5(date('d-m-Y H:i:s')) . '.jpg';
            $urlcorta = '/assets/fotos/estudiantes/fotos/' . $imgNombre;
            $url = $_SERVER['DOCUMENT_ROOT'] . '/fundeartes.sistemascsc.com' . $urlcorta;
            try {
                $subir_imagen = subir_imagen($foto, $url);
            } catch (Exception $e) {
                die();
            }



            // AGREGAR ESTUDIANTE
            include "../config/conexion.php";

            $conexion->query("START TRANSACTION");

            $resultado = $conexion->prepare("INSERT INTO estudiante(idEstudiante, nombreEstudiante, apellidoEstudiante, fechaNacimiento, foto, lugarTrabajo, detallesEnfermedad, direccion, estadoCivil, nombrePadre, nombreMadre, nombreResponsable, telefonoResponsable, convivenciaFamiliar, correoEstudiante, dui, folio, libro, certificado, tomo,hermanos, presentaPartida,estado,fechaMatricula,bitacora) 
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
            $resultado->bind_param(
                'sssssssssssssssssssssssss',

                $idEstudiante,
                $nombres,
                $apellidos,
                $fechaNac,
                $urlcorta,
                $lugarTrabajo,
                $detallePadecimientos,
                $direccion,
                $estadoCivil,
                $nombrePadre,
                $nombreMadre,
                $nombreResponsable,
                $telefonoResponsable,
                $convivenciaFamiliar,
                $correo,
                $dui,
                $folio,
                $libro,
                $certificado,
                $tomo,
                $hermanos,
                $partida,
                $estado,
                $ahora,
                $usu
            );

            if ($resultado->execute()) {
                $conexion->commit();
                // Insertar registros en la tabla detalleasignatura
                include "../config/conexion.php";

                $conexion->query("START TRANSACTION");

                foreach ($asignaturasSeleccionadas as $asignatura) {
                    $idAsignatura = $asignatura['id'];
                    $resultadoDetalle = $conexion->prepare("INSERT INTO detalleasignaturas(idEstudiante, idAsignatura) VALUES (?, ?)");
                    $resultadoDetalle->bind_param('ss', $idEstudiante, $idAsignatura);

                    if ($resultadoDetalle->execute()) {
                        $conexion->commit();
                        $response = ["SI", "Datos Guardados"];
                    } else {
                        $conexion->rollback();
                        $response = ["NO", "Error de Almacenamiento"];
                    }
                }

                // Insertar una fila en la tabla de mensualidades
                $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : '';

                $tipoMensualidad = "MATRICULA";  // o el tipo que corresponda
                $queryConfiguracion = $conexion->query("SELECT precioMatricula FROM configuracion");
                $valorMatricula = ($queryConfiguracion->fetch_assoc()['precioMatricula']);
                $proximoRecibo = obtenerProximoRecibo($conexion);
                $fechaActual = date("Y-m-d");
  // por ejemplo, un mes después de la fecha de registro

                $resultadoMensualidad = $conexion->prepare("INSERT INTO mensualidad(idEstudiante, tipoPago, cuota, estado,numeroPago,mesMensualidad,bitacora) VALUES (?, ?, ?, 'PENDIENTE',?,?,?)");
                $resultadoMensualidad->bind_param('ssssss', $idEstudiante, $tipoMensualidad, $valorMatricula,$proximoRecibo,$fechaActual,$usu);

                if ($resultadoMensualidad->execute()) {
                    $conexion->commit();
                    $response = ["SI", "Datos Guardados"];
                } else {
                    $conexion->rollback();
                    $response = ["NO", "Error al agregar mensualidad"];
                }


                // Commit después de haber insertado todos los detalles de asignatur          

                $response = ["SI", "Datos Guardados"];
            } else {
                $conexion->rollback();
                $response = ["NO", "Error de Almacenamiento"];
            }
        } else {

            if (empty($fotoPartida)) {
                $response = ["NO", "debe seleccionar foto de la partida de nacimiento"];
            } else {

                $nombres = strtoupper($nombres);
                $apellidos = strtoupper($apellidos);
                $idEstudiante = genera_codigo($apellidos);
                $estado = "ACTIVO";


                //movimientos de la foto del estudiante

                $imgNombre = 'est_' . $idEstudiante . '_' . md5(date('d-m-Y H:i:s')) . '.jpg';
                $urlcorta = '/assets/fotos/estudiantes/fotos/' . $imgNombre;
                $url = $_SERVER['DOCUMENT_ROOT'] . '/fundeartes.sistemascsc.com' . $urlcorta;
                try {
                    $subir_imagen = subir_imagen($foto, $url);
                } catch (Exception $e) {
                    die();
                }

                //movimientos de la foto de la partida de nacimiento en caso de que presente partida 

                $imgNombreP = 'parN_' . $idEstudiante . '_' . md5(date('d-m-Y H:i:s')) . '.jpg';
                $urlcortaP = '/assets/fotos/estudiantes/partidas/' . $imgNombreP;
                $urlP = $_SERVER['DOCUMENT_ROOT'] . '/fundeartes.sistemascsc.com' . $urlcortaP;
                try {
                    $subir_imagenP = subir_imagen($fotoPartida, $urlP);
                } catch (Exception $e) {
                    die();
                }

                // AGREGAR ESTUDIANTE
                include "../config/conexion.php";

                $conexion->query("START TRANSACTION");

                $resultado = $conexion->prepare("INSERT INTO estudiante(idEstudiante, nombreEstudiante, apellidoEstudiante, fechaNacimiento, foto, lugarTrabajo, detallesEnfermedad, direccion, estadoCivil, nombrePadre, nombreMadre, nombreResponsable, telefonoResponsable, 
                convivenciaFamiliar, correoEstudiante, dui, folio, libro, certificado, tomo,hermanos, presentaPartida, fotoPartida,estado,fechaMatricula,bitacora) 
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
                $resultado->bind_param(
                    'ssssssssssssssssssssssssss',

                    $idEstudiante,
                    $nombres,
                    $apellidos,
                    $fechaNac,
                    $urlcorta,
                    $lugarTrabajo,
                    $detallePadecimientos,
                    $direccion,
                    $estadoCivil,
                    $nombrePadre,
                    $nombreMadre,
                    $nombreResponsable,
                    $telefonoResponsable,
                    $convivenciaFamiliar,
                    $correo,
                    $dui,
                    $folio,
                    $libro,
                    $certificado,
                    $tomo,
                    $hermanos,
                    $partida,
                    $urlcortaP,
                    $estado,
                    $ahora,
                    $usu
                );

                if ($resultado->execute()) {
                    $conexion->commit();
                    // Insertar registros en la tabla detalleasignatura
                    include "../config/conexion.php";

                    $conexion->query("START TRANSACTION");

                    foreach ($asignaturasSeleccionadas as $asignatura) {
                        $idAsignatura = $asignatura['id'];
                        $resultadoDetalle = $conexion->prepare("INSERT INTO detalleasignaturas(idEstudiante, idAsignatura) VALUES (?, ?)");
                        $resultadoDetalle->bind_param('ss', $idEstudiante, $idAsignatura);

                        if ($resultadoDetalle->execute()) {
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
 // Insertar una fila en la tabla de mensualidades
 $tipoMensualidad = "MATRICULA";  // o el tipo que corresponda
 $queryConfiguracion = $conexion->query("SELECT precioMatricula FROM configuracion");
 $valorMatricula = ($queryConfiguracion->fetch_assoc()['precioMatricula']);
 $proximoRecibo = obtenerProximoRecibo($conexion);
 $fechaActual = date("Y-m-d");
 // por ejemplo, un mes después de la fecha de registro

 $resultadoMensualidad = $conexion->prepare("INSERT INTO mensualidad(idEstudiante, tipoPago, cuota, estado,numeroPago,mesMensualidad,bitacora) VALUES (?, ?, ?, 'PENDIENTE',?,?,?)");
 $resultadoMensualidad->bind_param('ssssss', $idEstudiante, $tipoMensualidad, $valorMatricula,$proximoRecibo,$fechaActual,$usu);

 if ($resultadoMensualidad->execute()) {
     $conexion->commit();
     $response = ["SI", "Datos Guardados"];
 } else {
     $conexion->rollback();
     $response = ["NO", "Error al agregar mensualidad"];
 }


        }
    } else {

        if (empty($nombres) || empty($apellidos)) {
            $response = ["NO", "Rellene los campos (*) antes de continuar"];
        } else if (validacionNombre($nombres) == false) {
            $response = ["NO", "El nombre no es valido"];
        } else if (validacionNombre($apellidos) == false) {
            $response = ["NO", "El apelliido no es valido guardar"];
        } else  if (sizeof($asignaturasSeleccionadas) < 1) {
            $response = ["NO", "Asignaturas no Selecionadas"];
        } else  if (sizeof($asignaturasSeleccionadas) > 3) {
            $response = ["NO", "Asignaturas estan limitadas a 3"];
        } else {

            if (!empty($dui) && validarExistenciaDui($dui, $baccion) == 0) { //metodo retorna 1 si no hay cambios en el dui actual en pantalla = a dui en base

                if (!empty($dui) && validarExistenciaDui($dui, '') == 1) {
                    $response = ["NO", "El DUI ingresado ya existe"];
                } else {

                    if ($partida == "FALSE") {

                        $nombres = strtoupper($nombres);
                        $apellidos = strtoupper($apellidos);

                        //movimientos de la foto del estudiante

                        if (empty($foto)) {
                            $urlcorta = $urlFoto;
                        } else {
                            $imgNombre = 'est' . $baccion . '_' . md5(date('d-m-Y H:i:s')) . '.jpg';
                            $urlcorta = '/assets/fotos/estudiantes/fotos/' . $imgNombre;
                            $url = $_SERVER['DOCUMENT_ROOT'] . '/fundeartes.sistemascsc.com' . $urlcorta;
                            try {
                                $subir_imagen = subir_imagen($foto, $url);
                            } catch (Exception $e) {
                                die();
                            }
                        }

                        // AGREGAR ESTUDIANTE
                        include "../config/conexion.php";

                        $conexion->query("START TRANSACTION");

                        $resultado = $conexion->prepare("UPDATE estudiante SET nombreEstudiante=?,apellidoEstudiante=?,fechaNacimiento=?,foto=?,
                        lugarTrabajo=?,detallesEnfermedad=?,direccion=?,estadoCivil=?,nombrePadre=?,nombreMadre=?,nombreResponsable=?,
                        telefonoResponsable=?,convivenciaFamiliar=?,correoEstudiante=?,dui=?,folio=?,libro=?,
                        certificado=?,hermanos=?,tomo=?,presentaPartida=?,bitacora=? WHERE idEstudiante=?");
                        $resultado->bind_param(
                            'sssssssssssssssssssssss',

                            $nombres,
                            $apellidos,
                            $fechaNac,
                            $urlcorta,
                            $lugarTrabajo,
                            $detallePadecimientos,
                            $direccion,
                            $estadoCivil,
                            $nombrePadre,
                            $nombreMadre,
                            $nombreResponsable,
                            $telefonoResponsable,
                            $convivenciaFamiliar,
                            $correo,
                            $dui,
                            $folio,
                            $libro,
                            $certificado,
                            $hermanos,
                            $tomo,
                            $partida,
                            $usu,
                            $baccion

                        );

                        if ($resultado->execute()) {
                            $conexion->commit();
                            // Insertar registros en la tabla detalleasignatura
                            include "../config/conexion.php";
                            $conexion->query("DELETE FROM detalleasignaturas WHERE idEstudiante='$baccion'");

                            $conexion->query("START TRANSACTION");

                            foreach ($asignaturasSeleccionadas as $asignatura) {
                                $idAsignatura = $asignatura['id'];
                                $resultadoDetalle = $conexion->prepare("INSERT INTO detalleasignaturas(idEstudiante, idAsignatura) VALUES (?, ?)");
                                $resultadoDetalle->bind_param('ss', $baccion, $idAsignatura);

                                if ($resultadoDetalle->execute()) {
                                    $conexion->commit();
                                    $response = ["SI", "Datos Guardados"];
                                } else {
                                    $conexion->rollback();
                                    $response = ["NO", "Error de Almacenamiento"];
                                }
                            }


                            // Commit después de haber insertado todos los detalles de asignatur          

                            $response = ["SI", "Datos Guardados"];
                        } else {
                            $conexion->rollback();
                            $response = ["NO", "Error de Almacenamiento"];
                        }
                    } else {

                        $nombres = strtoupper($nombres);
                        $apellidos = strtoupper($apellidos);



                        //movimientos de la foto del estudiante

                        if (empty($foto)) {
                            $urlcorta = $urlFoto;
                        } else {
                            $imgNombre = 'est' . $baccion . '_' . md5(date('d-m-Y H:i:s')) . '.jpg';
                            $urlcorta = '/assets/fotos/estudiantes/fotos/' . $imgNombre;
                            $url = $_SERVER['DOCUMENT_ROOT'] . '/fundeartes.sistemascsc.com' . $urlcorta;
                            try {
                                $subir_imagen = subir_imagen($foto, $url);
                            } catch (Exception $e) {
                                die();
                            }
                        }

                        if (empty($fotoPartida)) {
                            $urlcortaP = $urlFotoPartida;
                        } else {
                            $imgNombreP = 'parN' . $baccion . '_' . md5(date('d-m-Y H:i:s')) . '.jpg';
                            $urlcortaP = '/assets/fotos/estudiantes/partidas/' . $imgNombreP;
                            $urlP = $_SERVER['DOCUMENT_ROOT'] . '/fundeartes.sistemascsc.com' . $urlcortaP;
                            try {
                                $subir_imagenP = subir_imagen($fotoPartida, $urlP);
                            } catch (Exception $e) {
                                die();
                            }
                        }



                        // AGREGAR ESTUDIANTE
                        include "../config/conexion.php";

                        $conexion->query("START TRANSACTION");

                        $resultado = $conexion->prepare("UPDATE estudiante SET nombreEstudiante=?,apellidoEstudiante=?,fechaNacimiento=?,foto=?,
                        lugarTrabajo=?,detallesEnfermedad=?,direccion=?,estadoCivil=?,nombrePadre=?,nombreMadre=?,nombreResponsable=?,
                        telefonoResponsable=?,convivenciaFamiliar=?,correoEstudiante=?,dui=?,folio=?,libro=?,
                        certificado=?,hermanos=?,tomo=?,presentaPartida=?,fotoPartida=?,bitacora=? WHERE idEstudiante=?");

                        $resultado->bind_param(
                            'ssssssssssssssssssssssss',

                            $nombres,
                            $apellidos,
                            $fechaNac,
                            $urlcorta,
                            $lugarTrabajo,
                            $detallePadecimientos,
                            $direccion,
                            $estadoCivil,
                            $nombrePadre,
                            $nombreMadre,
                            $nombreResponsable,
                            $telefonoResponsable,
                            $convivenciaFamiliar,
                            $correo,
                            $dui,
                            $folio,
                            $libro,
                            $certificado,

                            $hermanos,
                            $tomo,
                            $partida,
                            $urlcortaP,
                            $usu,
                            $baccion
                        );

                        if ($resultado->execute()) {
                            $conexion->commit();
                            // Insertar registros en la tabla detalleasignatura
                            include "../config/conexion.php";
                            $conexion->query("DELETE FROM detalleasignaturas WHERE idEstudiante='$baccion'");

                            $conexion->query("START TRANSACTION");

                            foreach ($asignaturasSeleccionadas as $asignatura) {
                                $idAsignatura = $asignatura['id'];
                                $resultadoDetalle = $conexion->prepare("INSERT INTO detalleasignaturas(idEstudiante, idAsignatura) VALUES (?, ?)");
                                $resultadoDetalle->bind_param('ss', $baccion, $idAsignatura);

                                if ($resultadoDetalle->execute()) {
                                    $conexion->commit();
                                    $response = ["SI", "Datos Guardados"];
                                } else {
                                    $conexion->rollback();
                                    $response = ["NO", "Error de Almacenamiento"];
                                }
                            }


                            // Commit después de haber insertado todos los detalles de asignatur          

                            $response = ["SI", "Datos Guardados"];
                        } else {
                            $conexion->rollback();
                            $response = ["NO", "Error de Almacenamiento"];
                        }
                    }
                }
            } else {

                if ($partida == "FALSE") {

                    $nombres = strtoupper($nombres);
                    $apellidos = strtoupper($apellidos);

                    //movimientos de la foto del estudiante

                    if (empty($foto)) {
                        $urlcorta = $urlFoto;
                    } else {
                        $imgNombre = 'est' . $baccion . '_' . md5(date('d-m-Y H:i:s')) . '.jpg';
                        $urlcorta = '/assets/fotos/estudiantes/fotos/' . $imgNombre;
                        $url = $_SERVER['DOCUMENT_ROOT'] . '/fundeartes.sistemascsc.com' . $urlcorta;
                        try {
                            $subir_imagen = subir_imagen($foto, $url);
                        } catch (Exception $e) {
                            die();
                        }
                    }



                    // AGREGAR ESTUDIANTE
                    include "../config/conexion.php";

                    $conexion->query("START TRANSACTION");

                    $resultado = $conexion->prepare("UPDATE estudiante SET nombreEstudiante=?,apellidoEstudiante=?,fechaNacimiento=?,foto=?,
                        lugarTrabajo=?,detallesEnfermedad=?,direccion=?,estadoCivil=?,nombrePadre=?,nombreMadre=?,nombreResponsable=?,
                        telefonoResponsable=?,convivenciaFamiliar=?,correoEstudiante=?,dui=?,folio=?,libro=?,
                        certificado=?,hermanos=?,tomo=?,presentaPartida=?,bitacora=? WHERE idEstudiante=?");
                    $resultado->bind_param(
                        'sssssssssssssssssssssss',

                        $nombres,
                        $apellidos,
                        $fechaNac,
                        $urlcorta,
                        $lugarTrabajo,
                        $detallePadecimientos,
                        $direccion,
                        $estadoCivil,
                        $nombrePadre,
                        $nombreMadre,
                        $nombreResponsable,
                        $telefonoResponsable,
                        $convivenciaFamiliar,
                        $correo,
                        $dui,
                        $folio,
                        $libro,
                        $certificado,

                        $hermanos,
                        $tomo,
                        $partida,
                        $usu,
                        $baccion

                    );

                    if ($resultado->execute()) {
                        $conexion->commit();
                        // Insertar registros en la tabla detalleasignatura
                        include "../config/conexion.php";
                        $conexion->query("DELETE FROM detalleasignaturas WHERE idEstudiante='$baccion'");

                        $conexion->query("START TRANSACTION");

                        foreach ($asignaturasSeleccionadas as $asignatura) {
                            $idAsignatura = $asignatura['id'];
                            $resultadoDetalle = $conexion->prepare("INSERT INTO detalleasignaturas(idEstudiante, idAsignatura) VALUES (?, ?)");
                            $resultadoDetalle->bind_param('ss', $baccion, $idAsignatura);

                            if ($resultadoDetalle->execute()) {
                                $conexion->commit();
                                $response = ["SI", "Datos Guardados"];
                            } else {
                                $conexion->rollback();
                                $response = ["NO", "Error de Almacenamiento"];
                            }
                        }


                        // Commit después de haber insertado todos los detalles de asignatur          

                        $response = ["SI", "Datos Guardados"];
                    } else {
                        $conexion->rollback();
                        $response = ["NO", "Error de Almacenamiento"];
                    }
                } else {


                    $nombres = strtoupper($nombres);
                    $apellidos = strtoupper($apellidos);



                    //movimientos de la foto del estudiante

                    if (empty($foto)) {
                        $urlcorta = $urlFoto;
                    } else {
                        $imgNombre = 'est' . $baccion . '_' . md5(date('d-m-Y H:i:s')) . '.jpg';
                        $urlcorta = '/assets/fotos/estudiantes/fotos/' . $imgNombre;
                        $url = $_SERVER['DOCUMENT_ROOT'] . '/fundeartes.sistemascsc.com' . $urlcorta;
                        try {
                            $subir_imagen = subir_imagen($foto, $url);
                        } catch (Exception $e) {
                            die();
                        }
                    }

                    if (empty($fotoPartida)) {
                        $urlcortaP = $urlFotoPartida;
                    } else {
                        $imgNombreP = 'est' . $baccion . '_' . md5(date('d-m-Y H:i:s')) . '.jpg';
                        $urlcortaP = '/assets/fotos/estudiantes/partidas/' . $imgNombreP;
                        $urlP = $_SERVER['DOCUMENT_ROOT'] . '/fundeartes.sistemascsc.com' . $urlcortaP;
                        try {
                            $subir_imagenP = subir_imagen($fotoPartida, $urlP);
                        } catch (Exception $e) {
                            die();
                        }
                    }



                    // AGREGAR ESTUDIANTE
                    include "../config/conexion.php";

                    $conexion->query("START TRANSACTION");

                    $resultado = $conexion->prepare("UPDATE estudiante SET nombreEstudiante=?,apellidoEstudiante=?,fechaNacimiento=?,foto=?,
                    lugarTrabajo=?,detallesEnfermedad=?,direccion=?,estadoCivil=?,nombrePadre=?,nombreMadre=?,nombreResponsable=?,
                    telefonoResponsable=?,convivenciaFamiliar=?,correoEstudiante=?,dui=?,folio=?,libro=?,
                    certificado=?,hermanos=?,tomo=?,presentaPartida=?,fotoPartida=?,bitacora=? WHERE idEstudiante=?");

                    $resultado->bind_param(
                        'ssssssssssssssssssssssss',

                        $nombres,
                        $apellidos,
                        $fechaNac,
                        $urlcorta,
                        $lugarTrabajo,
                        $detallePadecimientos,
                        $direccion,
                        $estadoCivil,
                        $nombrePadre,
                        $nombreMadre,
                        $nombreResponsable,
                        $telefonoResponsable,
                        $convivenciaFamiliar,
                        $correo,
                        $dui,
                        $folio,
                        $libro,
                        $certificado,

                        $hermanos,
                        $tomo,
                        $partida,
                        $urlcortaP,
                        $usu,
                        $baccion
                    );

                    if ($resultado->execute()) {
                        $conexion->commit();
                        // Insertar registros en la tabla detalleasignatura
                        include "../config/conexion.php";
                        $conexion->query("START TRANSACTION");
                        $conexion->query("DELETE FROM detalleasignaturas WHERE idEstudiante='$baccion'");

                        $conexion->query("START TRANSACTION");

                        foreach ($asignaturasSeleccionadas as $asignatura) {
                            $idAsignatura = $asignatura['id'];
                            $resultadoDetalle = $conexion->prepare("INSERT INTO detalleasignaturas(idEstudiante, idAsignatura) VALUES (?, ?)");
                            $resultadoDetalle->bind_param('ss', $baccion, $idAsignatura);

                            if ($resultadoDetalle->execute()) {
                                $conexion->commit();
                                $response = ["SI", "Datos Guardados"];
                            } else {
                                $conexion->rollback();
                                $response = ["NO", "Error de Almacenamiento"];
                            }
                        }


                        // Commit después de haber insertado todos los detalles de asignatur          

                        $response = ["SI", "Datos Guardados"];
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



function subir_imagen(array $data, string $ruta)
{
    $url_temp = $data['tmp_name'];
    $destino = $ruta;
    $move = move_uploaded_file($url_temp, $destino);
    return $move;
}

function validacionNombre($txtString)
{

    if (strpos($txtString, " ")) {
        $separador = " ";
        $codigo = "";
        $separada = explode($separador, $txtString);

        if (sizeof($separada) > 2) {

            return  false;
        } else {
            return  true;
        }
    } else {
        return  false;
    }
}

function validarExistenciaDui($txtDui, $baccion)
{

    if (empty($baccion)) { //en caso de nuevo registro
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $sql = "SELECT * from estudiante  where dui='$txtDui'";
        $result = mysqli_query($conexion, $sql);
        if (mysqli_num_rows($result) > 0) {
            return 1; //existe dui
        } else {
            return 0;
        }
    } else { //en caso de editar registro

        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");
        $sql = "SELECT * from estudiante  where idEstudiante='$baccion' and dui='$txtDui' ";
        $result = mysqli_query($conexion, $sql);
        if (mysqli_num_rows($result) > 0) {
            //si mayor que 0 no habido cambios en los nombres debe deja insertar

            return 1;
        }
    }
}

if ($opcion == 'estado') {
    $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : '';

    $id = isset($_REQUEST["baccionE"]) ? ($_REQUEST["baccionE"]) : '';
    $estadoActual = isset($_REQUEST["estadoActual"]) ? $_REQUEST["estadoActual"] : '';

    if (empty($estadoActual) || empty($id)) {
        $response = ["NO", "Error al Actualizar Estado"];
    } else {

        if (strcmp($estadoActual, "ACTIVO") == 0) {

            include "../config/conexion.php";
            $conexion->query("START TRANSACTION");

            $resultado = $conexion->prepare("UPDATE estudiante SET estado='INACTIVO',bitacora=? where idEstudiante=?");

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
            $resultado = $conexion->prepare("UPDATE estudiante SET estado='ACTIVO',bitacora=? where idEstudiante=?");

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





if ($opcion == 'eliminar') {

    $baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : "";

    if (empty($baccion)) {
        $response = ["NO", "No entra"];
    } else {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $resultado = $conexion->prepare("DELETE FROM estudiante where idEstudiante=?");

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


if ($opcion == 'registroTelefono') {

    $usu = isset($_REQUEST["usu"]) ? ($_REQUEST["usu"]) : '';

    $idEstudiante = $_REQUEST["idEstudiante"];
    $numero = $_REQUEST["numeroTelefono"];

    if (empty($idEstudiante) || empty($numero)) {
        $response = ["NO", "Rellene los campos (*) antes de continuar"];
    } else {

        $id = null;
        // AGREGAR Telefono a estudiante
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $resultado = $conexion->prepare("INSERT INTO telefonos(idTelefono,idEstudiantes, numero,bitacora) VALUES (?,?,?,?)");
        $resultado->bind_param('ssss', $id, $idEstudiante, $numero,$usu);

        if ($resultado->execute()) {
            $conexion->commit();
            $response = ["SI", "Contacto Gurdados Correctamente"];
        } else {
            $conexion->rollback();
            $response = ["NO", "Error de Almacenamiento"];
        }
    }
    echo json_encode($response);
}
if ($opcion == 'editarTelefono') {

    $usu = isset($_REQUEST["usu"]) ? ($_REQUEST["usu"]) : '';

    $id = $_REQUEST["idTelefono"];
    $numero = $_REQUEST["numeroTelefono"];

    if (empty($id) || empty($numero)) {
        $response = ["NO", "Rellene los campos (*) antes de continuar"];
    } else {
        // AGREGAR ESTUDIANTE
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $resultado = $conexion->prepare("UPDATE  telefonos SET numero=?,bitacora=? WHERE idTelefono=?;");
        $resultado->bind_param('sss', $numero,$usu, $id);

        if ($resultado->execute()) {
            $conexion->commit();
            $response = ["SI", "Contacto Actualizados Correctamente"];
        } else {
            $conexion->rollback();
            $response = ["NO", "Error de Almacenamiento"];
        }
    }
    echo json_encode($response);
}
if ($opcion == 'eliminarTelefono') {

    $id = $_REQUEST["idTelefono"];

    include "../config/conexion.php";
    $conexion->query("START TRANSACTION");

    $resultado = $conexion->prepare("DELETE FROM telefonos where idTelefono=?");

    $resultado->bind_param('s', $id);

    if ($resultado->execute()) {
        $conexion->commit();
        $response = ["SI", "Datos ELIMINADOS"];
    } else {
        $conexion->rollback();
        $response = ["NO", "Error de Almacenamiento"];
    }

    echo json_encode($response);
}
function obtenerProximoRecibo($conexion)
{
    $sql = "SELECT MAX(numeroPago) AS maxRecibo FROM mensualidad";

    $result = $conexion->query($sql);
    $maxRecibo = ($result->num_rows > 0) ? $result->fetch_assoc()['maxRecibo'] : 0;

    return $maxRecibo + 1;
}