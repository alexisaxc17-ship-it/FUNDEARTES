<?php
include("../config/conexion.php");
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
} else {
    $iduser = $_SESSION['id_usuario'];
    $sql = "SELECT
	rol.NombreRol, 
	rol.Nivel AS Nivel, 
	usuario.*, 
	empleado.*
FROM
	usuario
	INNER JOIN
	rol
	ON 
		usuario.idRol = rol.idRol
	INNER JOIN
	empleado
	ON 
		usuario.idEmpleado = empleado.idEmpleado WHERE idUsuario='$iduser'";
    $resultado = $conexion->query($sql);
    $rowUsu = $resultado->fetch_assoc();
    if ($rowUsu['verificado'] == '1' && strcmp($rowUsu['estado'],"ACTIVO") == 0 ) { 
        
        if ($rowUsu['Nivel'] != '1' && $rowUsu['Nivel'] != '3') {
            // Si el usuario no es administrador, redirigir a una página de acceso denegado o mostrar un mensaje de error
            header("Location: index.php"); // Redirigir a una página de acceso denegado
            exit; // Asegurarse de que el script se detenga aquí
        } else {
            if ($rowUsu['Nivel'] === '1') {
                include("../templates/MenuSuperior1.php");
            } else if ($rowUsu['Nivel'] === '3') {
                include("../templates/MenuSuperior3.php");
            }
        }
 
    } else {?>
        <script>
            location.href = '../controladores/salir.php';
        </script> <?php exit;
    }
}


date_default_timezone_set('America/El_Salvador');


$bandera = isset($_REQUEST["bandera"]) ? $_REQUEST["bandera"] : '';
$baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : ''; // opcion a realizar
$rol = isset($_REQUEST["rol"]) ? $_REQUEST["rol"] : '';
$nombres = isset($_REQUEST["nombresEmpleado"]) ? $_REQUEST["nombresEmpleado"] : '';
$apellidos = isset($_REQUEST["apellidosEmpleado"]) ? $_REQUEST["apellidosEmpleado"] : '';
$foto = isset($_REQUEST["imagenPrevisualizacion"]) ? $_REQUEST["imagenPrevisualizacion"] : '';
$fechaNac = isset($_REQUEST["fechaNacimiento"]) ? $_REQUEST["fechaNacimiento"] : '';
$correo = isset($_REQUEST["correoEmpleado"]) ? $_REQUEST["correoEmpleado"] : '';
$direccion = isset($_REQUEST["direccionEmpleado"]) ? $_REQUEST["direccionEmpleado"] : '';
$cargo = isset($_REQUEST["cargoEmpleado"]) ? $_REQUEST["cargoEmpleado"] : '';


// seleccion de empleado
$idEmpleado = isset($_REQUEST["idEmpleado"]) ? str_replace(" ", "+", $_REQUEST["idEmpleado"]) : ''; // empleado seleccionado desde la tabla empleados o de la lista de empleados disponibles
if (isset($_REQUEST['idEmpleado'])) {

    require "../config/conexion.php";

    $idEmpleado = $desencriptar(str_replace(" ", "+", $_REQUEST["idEmpleado"]));

    $sql = "SELECT
        empleado.*, 
        CONCAT( nombresEmpleado,' ',apellidosEmpleado ) as nombreCompleto,
        cargo.nombreCargo as cargo
        FROM
        empleado
        INNER JOIN
        cargo
        ON 
            empleado.idCargo = cargo.idCargo WHERE idEmpleado=?"; // SQL with parameters

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param('s', $idEmpleado);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($fila = $result->fetch_assoc()) {
        $nombres = $fila['nombresEmpleado'];
        $apellidos = $fila['apellidosEmpleado'];
        $correo = $fila['correoElectronico'];
        $cargo = $fila['idCargo'];
        $foto = $fila['foto'];
        $nombreCompleto = $fila['nombreCompleto'];
        $nombreSeparado = explode(" ", $nombres);
        $apellidoSeparado = explode(" ", $apellidos);
    }
}

//busqueda y obtencion de datos del usuario
$id = isset($_REQUEST["id"]) ? str_replace(" ", "+", $_REQUEST["id"]) : ''; // id del usuario
if (isset($_REQUEST['id']) && $baccion == "") {

    require "../config/conexion.php";

    $id = $desencriptar(str_replace(" ", "+", $_REQUEST["id"]));

    $sql = "SELECT
	usuario.*, 
	rol.NombreRol,CONCAT( nombresEmpleado,' ',apellidosEmpleado ) as nombreCompleto,empleado.*
FROM
	usuario
	INNER JOIN
	rol
	ON 
		usuario.idRol = rol.idRol
	INNER JOIN
	empleado
	ON 
		usuario.idEmpleado = empleado.idEmpleado
         WHERE idUsuario=?"; // SQL with parameters

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param('s', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($fila = $result->fetch_assoc()) {

        $nombres = $fila['nombresEmpleado'];
        $apellidos = $fila['apellidosEmpleado'];
        $usuario = $fila['usuario'];
        $rol = $fila['idRol'];
        $contraseña = $desencriptar(str_replace(" ", "+", $fila['contraseña']));
        $empleado = $fila['idEmpleado'];
        $correo = $fila['correo'];
        $estado = $fila['estado'];
        $nombreSeparado = explode(" ", $nombres);
        $apellidoSeparado = explode(" ", $apellidos);
        $nombreCompleto = $fila['nombreCompleto'];
        $foto = $fila['foto'];
    }
}

?>
<div class="right_col" role="main">
    <div class="">



    <div class="x_panel">
                <div class="x_title">
                    <h2><img src="../img/sistema/lista.png" width="50" height="50" /> &nbsp&nbspRegistros</h2>
                    <ul class="nav navbar-right panel_toolbox">
                        <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                        </li>
                    </ul>
                    <div class="clearfix"></div>
                </div>

                <div class="x_content">
                    <div class="card-box table-responsive">

                        <!--  <div id="datatable_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap no-footer">-->
                        <div id="datatable-fixed-header_wrapper"
                            class="dataTables_wrapper container-fluid dt-bootstrap no-footer">
                            <div class="row">
                                <div class="col-md-12">
                                    <!--  <table id="datatable" style="background-color:#fff; " class="table table-striped table-bordered dataTable no-footer" style="width: 100%;" role="grid" aria-describedby="datatable_info">-->
                                    <table id="datatable-fixed-header" style="background-color:#fff; "
                                        class="table table-striped table-bordered dataTable no-footer"
                                        style="width:100%" role="grid" aria-describedby="datatable-fixed-header_info">

                                        <thead>
                                            <tr role="row">
                                                <th style='text-align: center;' class="sorting_asc" tabindex="0"
                                                    aria-controls="datatable" rowspan="1" colspan="1"
                                                    aria-sort="ascending"
                                                    aria-label="Name: activate to sort column descending">Código</th>
                                                <th style='text-align: center;' class="sorting" tabindex="0"
                                                    aria-controls="datatable" rowspan="1" colspan="1"
                                                    aria-label="Position: activate to sort column ascending">Fecha del
                                                    prestamo </th>
                                                <th style='text-align: center;' class="sorting" tabindex="0"
                                                    aria-controls="datatable" rowspan="1" colspan="1"
                                                    aria-label="Email: activate to sort column ascending">Fecha del
                                                    devolucion</th>

                                                <th style='text-align: center;' class="sorting" tabindex="0"
                                                    aria-controls="datatable" rowspan="1" colspan="1"
                                                    aria-label="Age: activate to sort column ascending">Estado</th>
                                                <th style='text-align: center;' class="sorting" tabindex="0"
                                                    aria-controls="datatable" rowspan="1" colspan="1"
                                                    aria-label="Age: activate to sort column ascending">Acción</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            
                                            <?php
                                            include "../config/conexion.php";
                                            date_default_timezone_set('America/El_Salvador');
                                            $fecha = date("Y-m-d");
                                            $sql = "SELECT
                                            prestamoinstrumento.*,
                                            CONCAT(fechaPrestamo, ', ', horaEntrega) AS uuu,
                                            CONCAT(idPrestamo, ', ', fechaPrestamo, ', ', horaEntrega) AS entrega,
                                            CONCAT(fechadevolucion, ', ', horaDevolucion) AS devolucion,
                                            CONCAT(idPrestamo, ', ', fechaPrestamo, ', ', horaEntrega, ', ', fechadevolucion, ', ', horaDevolucion) AS devolu 
                                        FROM
                                            prestamoinstrumento
                                        WHERE
                                            (fechaPrestamo = ?) OR
                                            (estado = 'Prestado' AND fechaPrestamo != ?)
                                        ORDER BY
                                        estado='Prestado' DESC;
                                        
                                            ";



                                            $stmt = $conexion->prepare($sql);
                                            $stmt->bind_param('ss',$fecha,$fecha);
                                            $stmt->execute();
                                            $result = $stmt->get_result();
                                            while ($fila = $result->fetch_assoc()) {
                                                ?>
                                                <tr scope="row">
                                                    <th scope="row" style="text-align: center;">
                                                        <font style="vertical-align: inherit;">
                                                            <font style="vertical-align: inherit;">
                                                                <?php echo $fila['idPrestamo']; ?>
                                                            </font>
                                                        </font>
                                                    </th>
                                                    <td style="text-align: center;">
                                                        <font style="vertical-align: inherit;">
                                                            <font style="vertical-align: inherit;">
                                                                <?php echo $fila['uuu']; ?>
                                                            </font>
                                                        </font>
                                                    </td>

                                                    <td style="text-align: center;">
                                                        <font style="vertical-align: inherit;">
                                                            <font style="vertical-align: inherit;">
                                                                <?php echo $fila['devolucion']; ?>
                                                            </font>
                                                        </font>
                                                    </td>

                                                    <td style="text-align: center;">
                                                        <font style="vertical-align: inherit;">
                                                            <font style="vertical-align: inherit;">
                                                                <?php echo $fila['estado']; ?>
                                                            </font>
                                                        </font>
                                                    </td>

                                                    <td style="text-align: center;">


                                                        <?php


                                                        if (
                                                            strcmp(strval($fila['estado']), "Prestado") == 0
                                                        ) { ?>
                                                            <button type="button" id="btn-eliminar"
                                                                style=" background-color: transparent !important; border: none;"
                                                                data-toggle="tooltip" data-placement="top" title="Eliminar"
                                                                name="btn-eliminar" class="btn btn-danger btn-sm"
                                                                onclick="confirmacionDelete('<?php echo ($fila['idPrestamo']) ?>','<?php echo ($fila['idPrestamo']) ?>')"><img
                                                                    src="../img/sistema/eliminar.png" width="25"
                                                                    height="25" /></button>
                                                            <button type="button" class="btn btn-success btn-sm"
                                                                style=" background-color: transparent !important; border: none;"
                                                                data-toggle="modal" data-placement="top" title="Ver"
                                                                data-target="#verChildresn<?php echo ($fila['idPrestamo']) ?>"><img
                                                                    src="../img/sistema/detalles.png" width="25"
                                                                    height="25" />|</button>
                                                            <?php include("../Modals/modalDevolucion.php") ?>

                                                        <?php } else { ?>

                                                            <button type="button" class="btn btn-success btn-sm"
                                                                style=" background-color: transparent !important; border: none;"
                                                                data-toggle="modal" data-placement="top" title="Ver"
                                                                data-target="#verChildresn<?php echo ($fila['idPrestamo']) ?>"><img
                                                                    src="../img/sistema/detalles.png" width="25"
                                                                    height="25" />|</button>
                                                            <?php include("../Modals/modelEntregado.php") ?>
                                                        <?php }


                                                        ?>







                                                    </td>


                                                </tr>

                                                <?php

                                            } ?>

                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>



            </div>


            <div class="x_panel">
                <div class="x_title">
                    <h2>Ayuda</h2>
                    <ul class="nav navbar-right panel_toolbox">
                        <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                        </li>

                    </ul>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <div class="alert alert-success alert-dismissible " role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Cerca"><span
                                aria-hidden="true">
                                <font style="vertical-align: inherit;">
                                    <font style="vertical-align: inherit;">×</font>
                                </font>
                            </span>
                        </button>
                        <strong>
                            <font style="vertical-align: inherit;">
                                <font style="vertical-align: inherit;">Se muestra una tabla con los préstamos pendientes y los del día. </font>
                            </font>
                        </strong>
                        <font style="vertical-align: inherit;">
                            <font style="vertical-align: inherit;">Tiene la opción de eliminar el préstamo en caso de equivocación y de entregar el préstamo; todo esto está en el campo de acción. Pero ten en cuenta que si entregas el préstamo,
                             ya no podrás deshacerlo ni eliminarlo.
                            </font>
                        </font>
                    </div>
                    <div class="clearfix"></div>
                    <div class="clearfix"></div>

                </div>
            </div>

            <!-- boton de retorno-->

        </div>

        <script src="../assets/JSPrestamo.js"></script>

        <?php include("../templates/menuPie.php") ?>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>