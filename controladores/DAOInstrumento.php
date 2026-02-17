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


    $nombreInstruemento = isset($_REQUEST["nombreInstruemento"]) ? $_REQUEST["nombreInstruemento"] : "";
    $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : "";
    $idCategoria = isset($_REQUEST["idCategoria"]) ? $_REQUEST["idCategoria"] : "";
    $idMarca = isset($_REQUEST["idMarca"]) ? $_REQUEST["idMarca"] : "";
    $baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : "";
    $urlFoto = isset($_REQUEST["urlFoto"]) ? $_REQUEST["urlFoto"] : ""; //foto actual del empleado
    $foto = isset($_FILES['foto']) ? $_FILES['foto'] : '';


    if (empty($baccion)) {

        if (empty($nombreInstruemento)) {
            $response = ["NO", "El campo nombre es requerido"];
        } else if (buscarNombre($nombreInstruemento, $baccion, $idMarca) == 1) {
            $response = ["NO", "No se puede repetir este nombre con la misma marca "];
        } else if (strlen($nombreInstruemento) <= 2) {
            $response = ["NO", "El nombre tiene que tener por lo menos 3 caracteres "];
        } else if (empty($idCategoria) || strcmp($idCategoria, 0) == 0) {
            $response = ["NO", "Debe seleccionar una categoria"];
        } else if (empty($idMarca) || strcmp($idMarca, 0) == 0) {
            $response = ["NO", "Debe seleccionar una marca"];
        } else if (empty($foto) ) {
            $response = ["NO", "Seleccione Imagen"];
        } else  {


            $nombre = strtoupper($nombreInstruemento);
            $codigo = genera_codigo($nombre);
            $estado = "ACTIVO";

            $imgNombre = 'inc_' . $codigo . '_' . md5(date('d-m-Y H:i:s')) . '.jpg';
            $urlcorta = '/assets/fotos/instrumentos/' . $imgNombre;
            $url = $_SERVER['DOCUMENT_ROOT'] . '/fundeartes.sistemascsc.com' . $urlcorta;
            try {
                $subir_imagen = subir_imagen($foto, $url);
            } catch (Exception $e) {
                die();
            }

            include "../config/conexion.php";

            $conexion->query("START TRANSACTION");

            $resultado = $conexion->prepare("INSERT INTO instrumento(idInstrumento,nombreInstruemento,fotoIsntrumento,instrumento.idMarca,instrumento.idCategoria,estado,bitacora) VALUES (?,?,?,?,?,?,?)");
            $resultado->bind_param('sssssss', $codigo, $nombre,$urlcorta,$idMarca,$idCategoria,$estado,$usu);

            if ($resultado->execute()) {
                $conexion->commit();
                $response = ["SI", "Datos Guardados"];
            } else {
                $conexion->rollback();
                $response = ["NO", "Error de Almacenamiento"];
            }
        }
    } else {

        // MODIFICAR INSTRUMENTO
        if (empty($nombreInstruemento)) {
            $response = ["NO", "Rer"];
        } else {
            if (buscarNombre($nombreInstruemento, $baccion,$idMarca) == 0) {
                if (buscarNombre($nombreInstruemento, '',$idMarca) == 1) {
                    $response = ["NO", "se puede repetir instrumento de la misma marca"];
                } else {

                    if (empty($foto)){
                        $urlcorta=$urlFoto;
                      }else{
                          $imgNombre = 'inc_' .$baccion. '_' . md5(date('d-m-Y H:i:s')) . '.jpg';
                          $urlcorta = '/assets/fotos/instrumentos/' . $imgNombre;
                          $url = $_SERVER['DOCUMENT_ROOT'] . '/fundeartes.sistemascsc.com' . $urlcorta;
                          try {
                              $subir_imagen = subir_imagen($foto, $url);
                          } catch (Exception $e) {
                              die();
                          }
                      }
                    include "../config/conexion.php";
                    $conexion->query("START TRANSACTION");


                    $nombre = strtoupper($nombreInstruemento);
                    $resultado = $conexion->prepare("UPDATE instrumento set nombreInstruemento=?,idMarca=?,idCategoria=?, fotoIsntrumento=?, bitacora=? where idInstrumento=?");

                    $resultado->bind_param('ssssss', $nombre, $idMarca, $idCategoria,$urlcorta,$usu,$baccion);

                    if ($resultado->execute()) {
                        $conexion->commit();
                        $response = ["SI", "Datos Actualizados"];
                    } else {
                        $conexion->rollback();
                        $response = ["NO", "Error de Almacenamiento"];
                    }
                }
            } else {


                if (empty($foto)){
                    $urlcorta=$urlFoto;
                  }else{
                      $imgNombre = 'inc_' .$baccion. '_' . md5(date('d-m-Y H:i:s')) . '.jpg';
                      $urlcorta = '/assets/fotos/instrumentos/' . $imgNombre;
                      $url = $_SERVER['DOCUMENT_ROOT'] . '/fundeartes.sistemascsc.com' . $urlcorta;
                      try {
                          $subir_imagen = subir_imagen($foto, $url);
                      } catch (Exception $e) {
                          die();
                      }
                  }



                include "../config/conexion.php";
                $conexion->query("START TRANSACTION");


                $nombre = strtoupper($nombreInstruemento);
                $resultado = $conexion->prepare("UPDATE instrumento set nombreInstruemento=?,idMarca=?,idCategoria=?,fotoIsntrumento=?, bitacora=? where idInstrumento=?");

                $resultado->bind_param('ssssss', $nombre, $idMarca, $idCategoria,$urlcorta,$usu,$baccion);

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

function subir_imagen(array $data, string $ruta)
{
    $url_temp = $data['tmp_name'];
    $destino = $ruta;
    $move = move_uploaded_file($url_temp, $destino);
    return $move;
}










if ($opcion == 'estado') {
    $usu = isset($_REQUEST["usu"]) ? ($_REQUEST["usu"]) : '';

    $id = isset($_REQUEST["baccion"]) ? ($_REQUEST["baccion"]) : '';
    $estadoActual = isset($_REQUEST["estadoActual"]) ? $_REQUEST["estadoActual"] : '';

    if (empty($estadoActual) || empty($id)) {
        $response = ["NO", "Error al Actualizar Estado"];
    } else {

        if (strcmp($estadoActual, "ACTIVO") == 0) {

            include "../config/conexion.php";
            $conexion->query("START TRANSACTION");

            $resultado = $conexion->prepare("UPDATE instrumento SET estado='INACTIVO',bitacora=? where idInstrumento=?");

            $resultado->bind_param('ss',$usu, $id);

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
            $resultado = $conexion->prepare("UPDATE instrumento SET estado='ACTIVO',bitacora=? where idInstrumento=?");

            $resultado->bind_param('ss',$usu, $id);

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

        $resultado = $conexion->prepare("DELETE FROM instrumento where idInstrumento=?");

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




function buscarNombre($nombre, $baccion,$idMarca)
{

    if (empty($baccion)) {
        include "../config/conexion.php";
        $conexion->query("START TRANSACTION");

        $sql = "SELECT * from instrumento  where nombreInstruemento='$nombre' AND idMarca='$idMarca'   ";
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
        $sql = "SELECT * from instrumento  where idInstrumento='$baccion' and nombreInstruemento='$nombre' and idMarca='$idMarca'  ";
        $result = mysqli_query($conexion, $sql);
        if (mysqli_num_rows($result) > 0) {
            //si mayor que 0 no habido cambios en los nombres debe deja insertar

            return 1;
            $conexion->commit();
        }
    }
}
