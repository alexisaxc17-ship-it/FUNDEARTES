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
        
        if ($rowUsu['Nivel'] != '1' && $rowUsu['Nivel'] != '2'&& $rowUsu['Nivel'] != '3') {
            // Si el usuario no es administrador, redirigir a una página de acceso denegado o mostrar un mensaje de error
            header("Location: index.php"); // Redirigir a una página de acceso denegado
            exit; // Asegurarse de que el script se detenga aquí
        } else {
            if ($rowUsu['Nivel'] === '1') {
                include("../templates/MenuSuperior1.php");
            } else  if ($rowUsu['Nivel'] === '2') {
                include("../templates/MenuSuperior2.php");
            }else if ($rowUsu['Nivel'] === '3') {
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

// campos para empleado
$bandera = isset($_REQUEST["bandera"]) ? $_REQUEST["bandera"] : '';
$baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : '';


$fechaAdquisicion = isset($_REQUEST["fechaAdquisicion"]) ? $_REQUEST["fechaAdquisicion"] : '';
$forma = isset($_REQUEST["formaAdquisicion"]) ? $_REQUEST["formaAdquisicion"] : '';
$cantidad = isset($_REQUEST["cantidad"]) ? $_REQUEST["cantidad"] : '';

//buscar adquisicion
$id = isset($_REQUEST["id"]) ? str_replace(" ", "+", $_REQUEST["id"]) : '';

if (isset($_REQUEST['id']) && $baccion == "") {
    require "../config/conexion.php";

    $id = $desencriptar(str_replace(" ", "+", $_REQUEST["id"]));

    $sql = "SELECT * from adquisicion WHERE idAdquisicio=?"; // SQL with parameters

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param('s', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($fila = $result->fetch_assoc()) {

        $fechaAdquisicion = $fila['fechaAdquisicion'];
        $forma = $fila['formaAdquisicion'];
        $cantidad = $fila['cantidad'];
    }
}
?>

<script>
    // empleado
    function editarRecibo(id) {
        location.href = "adquisicionTabla.php?id=" + id;
    }



    function mostrarMensaje(titulo, texto, tipo, pagina, tiempo) {
        Swal.fire(titulo, texto, tipo);
        if (tipo != "error") //success, error, info
            setTimeout("location.href='" + pagina + "'", tiempo);
    }
</script>




<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3>INVENTARIO</h3>
            </div>
        </div>
        <div class="clearfix"></div>

        <div class="row">
            <div class="col-md-12 col-sm-12">



                <!-- tabla-->



                <div class="x_content">
                    <div class="card-box table-responsive">

                        <!--  <div id="datatable_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap no-footer">-->
                        <div id="datatable-fixed-header_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap no-footer">
                            <div class="row">
                                <div class="col-md-12">
                                    <!--  <table id="datatable" style="background-color:#fff; " class="table table-striped table-bordered dataTable no-footer" style="width: 100%;" role="grid" aria-describedby="datatable_info">-->
                                    <table id="datatable-fixed-header" style="background-color:#fff; " class="table table-striped table-bordered dataTable no-footer" style="width:100%" role="grid" aria-describedby="datatable-fixed-header_info">

                                        <thead>
                                            <tr role="row">
                                                <th style='text-align: center;' class="sorting_asc" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-sort="ascending" aria-label="Name: activate to sort column descending">Código</th>
                                                <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Position: activate to sort column ascending">Nombre</th>
                                                <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Email: activate to sort column ascending">Marca</th>
                                                <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Email: activate to sort column ascending">Categória</th>
                                                <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Age: activate to sort column ascending">Adquisición US$</th>
                                                <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Age: activate to sort column ascending">Documento Adquisición</th>
                                                <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Age: activate to sort column ascending">Año de Recepción</th>
                                                
                                                <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Age: activate to sort column ascending">Detalles</th>
                                                <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Age: activate to sort column ascending">Estado del Bien</th>
                                                <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Age: activate to sort column ascending">Último año de Mantenimiento</th>
                                                <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Age: activate to sort column ascending">Detalles del mantenimiento</th>
                                                <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Age: activate to sort column ascending">Acción</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            include "../config/conexion.php";


                                            $sql = "SELECT
                                            inventario.idInventario as tt,
                                   CONCAT( 'Código: ', inventario.idInventario, ', Nombre del instrumento: ', instrumento.nombreInstruemento, ', Marca:', marca.nombreMarca, ', Categória: ', categoria.nombreCategoria ) AS nom,
                                                instrumento.fotoIsntrumento,
                                                inventario.idInventario,
                                                instrumento.nombreInstruemento,
                                                marca.nombreMarca,
                                                categoria.nombreCategoria,
                                                inventario.adquisicionUs,
                                                adquisicion.formaAdquisicion,
                                                adquisicion.fechaAdquisicion,
                                                mantenimiento.fechaMantenimiento,
                                                inventario.estadoDelBien,
                                                mantenimiento.detalleMantenimiento,
                                                mantenimiento.idMantenimiento,
                                                mantenimiento.idInventario,
                                                inventario.detalle
                                            FROM
                                                inventario
                                                LEFT JOIN adquisicion ON inventario.idAdquisicion = adquisicion.idAdquisicio
                                                LEFT JOIN instrumento ON inventario.idInstrumento = instrumento.idInstrumento
                                                LEFT JOIN marca ON instrumento.idMarca = marca.idMarca
                                                LEFT JOIN categoria ON instrumento.idCategoria = categoria.idCategoria
                                                LEFT JOIN ( SELECT idInventario, MAX( fechaMantenimiento ) AS ultimaMantenimiento FROM mantenimiento GROUP BY idInventario ) AS ultima_mantenimiento ON inventario.idInventario = ultima_mantenimiento.idInventario
                                                LEFT JOIN mantenimiento ON inventario.idInventario = mantenimiento.idInventario 
                                                AND mantenimiento.fechaMantenimiento = ultima_mantenimiento.ultimaMantenimiento 
                                            WHERE
                                                inventario.estado = 'ACTIVO' 
                                            ORDER BY
                                                mantenimiento.fechaMantenimiento ASC
                                            
                                                
                                            ";
                                            $stmt = $conexion->prepare($sql);
                                            $stmt->execute();
                                            $result = $stmt->get_result();
                                            while ($fila = $result->fetch_assoc()) {
                                            ?>
                                                <tr scope="row">
                                                    <th scope="row" style="text-align: center;">
                                                        <font style="vertical-align: inherit;">
                                                            <font style="vertical-align: inherit;"><?php echo $fila['tt']; ?></font>
                                                        </font>
                                                    </th>
                                                    <td style="text-align: center;">
                                                        <font style="vertical-align: inherit;">
                                                            <font style="vertical-align: inherit;"><?php echo $fila['nombreInstruemento']; ?></font>
                                                        </font>
                                                    </td>
                                                    <td style="text-align: center;">
                                                        <font style="vertical-align: inherit;">
                                                            <font style="vertical-align: inherit;"><?php echo $fila['nombreMarca']; ?></font>
                                                        </font>
                                                    </td>
                                                    <td style="text-align: center;">
                                                        <font style="vertical-align: inherit;">
                                                            <font style="vertical-align: inherit;"><?php echo $fila['nombreCategoria']; ?></font>
                                                        </font>
                                                    </td>
                                                    <td style="text-align: center;">
                                                        <font style="vertical-align: inherit;">
                                                            <font style="vertical-align: inherit;"><?php echo $fila['adquisicionUs']; ?></font>
                                                        </font>
                                                    </td>
                                                    <td style="text-align: center;">
                                                        <font style="vertical-align: inherit;">
                                                            <font style="vertical-align: inherit;"><?php echo $fila['formaAdquisicion']; ?></font>
                                                        </font>
                                                    </td>
                                                    <td style="text-align: center;">
                                                        <font style="vertical-align: inherit;">
                                                            <font style="vertical-align: inherit;"><?php echo $fila['fechaAdquisicion']; ?></font>
                                                        </font>
                                                    </td>
                                                    <td style="text-align: center;">
                                                        <font style="vertical-align: inherit;">
                                                            <font style="vertical-align: inherit;"><?php echo $fila['detalle']; ?></font>
                                                        </font>
                                                    </td>
                                                    <td style="text-align: center;">
                                                        <font style="vertical-align: inherit;">
                                                            <font style="vertical-align: inherit;"><?php echo $fila['estadoDelBien']; ?></font>
                                                        </font>
                                                    </td>
                                                    
                                                    <td style="text-align: center;">
                                                        <font style="vertical-align: inherit;">
                                                            <font style="vertical-align: inherit;"><?php echo $fila['fechaMantenimiento']; ?></font>
                                                        </font>
                                                    </td>
                                                    <td style="text-align: center;">
                                                        <font style="vertical-align: inherit;">
                                                            <font style="vertical-align: inherit;"><?php echo $fila['detalleMantenimiento']; ?></font>
                                                        </font>
                                                    </td>

                                                    <td style="text-align: center;">

                                                        <button type="button" id="btnmantenimiento" style=" background-color: transparent !important; border: none;" data-toggle="tooltip" data-placement="top" title="Mantenimiento" name="btnBaja" class="btn btn-info btn-sm" onclick="mantenimiento('<?php echo ($fila['tt']) ?>')"><img src="../img/sistema/reparar.png" width="30" height="30" /></button>

                                                        <button type="button" class="btn btn-success btn-sm" style=" background-color: transparent !important; border: none;" data-toggle="modal" data-placement="top" title="Ver" data-target="#verChildresn<?php echo ($fila['idMantenimiento']) ?>"><img src="../img/sistema/detalles.png" width="25" height="25" />|</button>
                                                        <?php include("../Modals/modalVerManteniminetos.php") ?>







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
                            <button type="button" class="close" data-dismiss="alert" aria-label="Cerca"><span aria-hidden="true">
                                    <font style="vertical-align: inherit;">
                                        <font style="vertical-align: inherit;">×</font>
                                    </font>
                                </span>
                            </button>
                            <strong>
                                <font style="vertical-align: inherit;">
                                    <font style="vertical-align: inherit;">Campos con * </font>
                                </font>
                            </strong>
                            <font style="vertical-align: inherit;">
                                <font style="vertical-align: inherit;">son obligatorios
                                </font>
                            </font>
                        </div>
                        <div class="clearfix"></div>
                        <div class="clearfix"></div>

                    </div>
                </div>

                <!-- boton de retorno-->

            </div>

            <script src="../assets/JSADetalles.js"></script>
            <?php include("../templates/menuPie.php") ?>