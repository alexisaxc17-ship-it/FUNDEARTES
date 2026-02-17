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
    if ($rowUsu['Nivel'] != '1'&& $rowUsu['Nivel'] != '2'&& $rowUsu['Nivel'] != '3') {
        // Si el usuario no es administrador, redirigir a una página de acceso denegado o mostrar un mensaje de error
        header("Location: index.php"); // Redirigir a una página de acceso denegado
        exit; // Asegurarse de que el script se detenga aquí
    } else {
        if ($rowUsu['Nivel'] === '1') {
            include("../templates/MenuSuperior1.php");
        }else  if ($rowUsu['Nivel'] === '2') {
            include("../templates/MenuSuperior2.php");
        }else if ($rowUsu['Nivel'] === '3') {
            include("../templates/MenuSuperior3.php");
        }
    }
}

date_default_timezone_set('America/El_Salvador');

// campos para empleado
$bandera = isset($_REQUEST["bandera"]) ? $_REQUEST["bandera"] : '';
$baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : '';


$fechaMantenimiento = isset($_REQUEST["fechaMantenimiento"]) ? $_REQUEST["fechaMantenimiento"] : '';
$detalleMantenimiento = isset($_REQUEST["detalleMantenimiento"]) ? $_REQUEST["detalleMantenimiento"] : '';
$idInventario = isset($_REQUEST["idInventario"]) ? $_REQUEST["idInventario"] : '';

//buscar adquisicion
$id = isset($_REQUEST["id"]) ? str_replace(" ", "+", $_REQUEST["id"]) : '';

if (isset($_REQUEST['id']) && $baccion == "") {
    require "../config/conexion.php";

    $id = $desencriptar(str_replace(" ", "+", $_REQUEST["id"]));

    $sql = "SELECT * from mantenimiento WHERE idMantenimiento=?"; // SQL with parameters

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param('s', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($fila = $result->fetch_assoc()) {

        $fechaMantenimiento = $fila['fechaMantenimiento'];
        $detalleMantenimiento = $fila['detalleMantenimiento'];
        $idInventario = $fila['idInventario'];
    }
}
?>

<script>
    // empleado
    function editarRecibo(id) {
        location.href = "mantenimiento.php?id=" + id;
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
                <h3>NUEVO MANTENIMIENTO DE INSTRUMENTOS</h3>
            </div>
        </div>
        <div class="clearfix"></div>

        <div class="row">
            <div class="col-md-12 col-sm-12">

                <div class="x_panel">
                    <div class="x_title">
                        <h2><img src="../img/sistema/reporte.png" width="50" height="50" /> &nbsp&nbspDatos del mantenimiento</h2>

                        <div class="clearfix"></div>
                    </div>

                    <div class="x_content">
                        <form class="forms-sample" id="datosGenerales" name="datosGenerales" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="bandera" id="bandera">
                            <input type="hidden" name="baccion" id="baccion" value="<?php echo $id; ?>">
                            
 <div class="clearfix"></div>
                            <div class="col-md-12 col-sm-12">
                                <div class="clearfix"></div>
                            </div>
                            <div class="col-md-12 col-sm-12">
                                <div class="clearfix"></div>
                            </div>
                            <div class="col-md-12 col-sm-12">
                                <div class="clearfix"></div>
                            </div>

                            <div class="col-md-5 col-sm-5 form-group has-feedback">

                            </div>

                            <div class="col-md-3 col-sm-4">
                                <label class="control-label col-md-9" for="first-name" style="margin-top: 10px;">Instrumento<span class="required">*</span>
                                </label>
                            </div>

                           
                            
                              <?php if (empty($id)) { ?> 
                            <div class="col-md-12 col-sm-4 form-group has-feedback"  style="display: flex; justify-content: center; ">
                                <select class=" col-md-6 col-sm-4 form-control"  id="idInventario" name="idInventario">
                                    <option value="0">Seleccione:</option>
                                    <?php
                                    include "../config/conexion.php";


                                    $sql = "SELECT
                                    CONCAT( 'Código:', inventario.idInventario, ', Nombre del instrumento: ', instrumento.nombreInstruemento, ', Marca:', marca.nombreMarca, ', Categória: ', categoria.nombreCategoria ) AS nom,
                                    idInventario
                                    
                                FROM
                                    instrumento
                                    INNER JOIN
                                    categoria
                                    ON 
                                        instrumento.idCategoria = categoria.idCategoria
                                    INNER JOIN
                                    marca
                                    ON 
                                        instrumento.idMarca = marca.idMarca
                                    INNER JOIN
                                    inventario
                                    ON 
                                        instrumento.idInstrumento = inventario.idInstrumento
                                WHERE
                                    inventario .estado = 'MANTENIMIENTO'
                                ORDER BY
                                    instrumento.nombreInstruemento ASC";
                                    $stmt = $conexion->prepare($sql);

                                    $stmt->execute();
                                    $result = $stmt->get_result();

                                    while ($fila = $result->fetch_assoc()) {
                                        if ($fila['idInventario'] == $idInventario) {
                                            echo '<option  value="' . $fila['idInventario'] . '" selected >' . $fila['nom'] . '</option>';
                                        } else {
                                            echo '<option value="' . $fila['idInventario'] . '">' . $fila['nom'] . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div> <?php } else { ?>
                                <div class="col-md-12 col-sm-4 form-group has-feedback"  style="display: flex; justify-content: center; ">
                                <select class=" col-md-6 col-sm-4 form-control"  id="idInventario" name="idInventario">
                                    <option value="0">Seleccione:</option>
                                    <?php
                                    include "../config/conexion.php";


                                    $sql = "SELECT
                                   CONCAT( 'Código: ', inventario.idInventario, ', Nombre del instrumento: ', instrumento.nombreInstruemento, ', Marca:', marca.nombreMarca, ', Categória: ', categoria.nombreCategoria ) AS nom,
                                    idInventario
                                    
                                FROM
                                    instrumento
                                    INNER JOIN
                                    categoria
                                    ON 
                                        instrumento.idCategoria = categoria.idCategoria
                                    INNER JOIN
                                    marca
                                    ON 
                                        instrumento.idMarca = marca.idMarca
                                    INNER JOIN
                                    inventario
                                    ON 
                                        instrumento.idInstrumento = inventario.idInstrumento
                               ";
                                    $stmt = $conexion->prepare($sql);

                                    $stmt->execute();
                                    $result = $stmt->get_result();

                                    while ($fila = $result->fetch_assoc()) {
                                        if ($fila['idInventario'] == $idInventario) {
                                            echo '<option  value="' . $fila['idInventario'] . '" selected >' . $fila['nom'] . '</option>';
                                        } else {
                                            echo '<option value="' . $fila['idInventario'] . '">' . $fila['nom'] . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div> <?php  } ?></button>

                            
                            
                            
                         
                            







                         
                             <div class="clearfix"></div>
                            <div class="col-md-12 col-sm-12">
                                <div class="clearfix"></div>
                            </div>
                            <div class="col-md-12 col-sm-12">
                                <div class="clearfix"></div>
                            </div>
                            <div class="col-md-12 col-sm-12">
                                <div class="clearfix"></div>
                            </div>

                            <div class="col-md-5 col-sm-5 form-group has-feedback">

                            </div>

                            <div class="col-md-4 col-sm-4">
                                <label class="control-label col-md-9" for="first-name" style="margin-top: 10px;">Fecha<span class="required">*</span>
                                </label>
                            </div>
                            <div class="col-md-4 col-sm-4 form-group has-feedback">

                            </div>

                            <div class="col-md-4 col-sm-4  form-group has-feedback">
                                <input type="date" class="form-control" name="fechaMantenimiento" id="fechaMantenimiento" onchange="valida(this.value)" value="<?php echo $fechaMantenimiento; ?>">
                                <div class="clearfix"></div>
                            </div>

                            <div class="clearfix"></div>
                            <div class="col-md-12 col-sm-12">
                                <div class="clearfix"></div>
                            </div>
                            <div class="col-md-12 col-sm-12">
                                <div class="clearfix"></div>
                            </div>
                            <div class="col-md-12 col-sm-12">
                                <div class="clearfix"></div>
                            </div>

                            <div class="col-md-5 col-sm-5 form-group has-feedback">

                            </div>

                            <div class="col-md-4 col-sm-4">
                                <label class="control-label col-md-9" for="first-name" style="margin-top: 10px;">Detalles<span class="required">*</span>
                                </label>
                            </div>
                            <div class="col-md-4 col-sm-4 form-group has-feedback">

                            </div>

                            <div class="col-md-4 col-sm-4  form-group has-feedback">
                                <textarea class="form-control" name="detalleMantenimiento" id="detalleMantenimiento" style=" resize:none;" rows="2"><?php echo $detalleMantenimiento; ?></textarea>

                            </div>


                            <div class="clearfix"></div>


                            <div class="ln_solid"></div>

                        </form>
                    </div>



                    <div class="form-group row">
                        <div class="col-md-12" style="display: flex; justify-content: center;">
                            <button type="button" class="btn btn-success" data-toggle="tooltip" data-placement="top" title="Guardar" onclick="validar()"><?php if (empty($id)) { ?> Guardar <?php } else { ?>
                                    Actualizar <?php  } ?></button>
                            <button type="button" class="btn btn-light" onclick="document.location.href='mantenimiento.php';">Cancelar</button>


                        </div>
                        <button type="button" class="btn btn-success" data-toggle="tooltip" data-placement="top" title="Regresar a Inicio" style="position: relative; left:20px;"><img src="../img/sistema/flecha.png" width="30" height="30" onclick="document.location.href='index.php';">
                        </button>


                    </div>

                </div>

                <!-- tabla-->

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
                            <div id="datatable-fixed-header_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap no-footer">
                                <div class="row">
                                    <div class="col-md-12">
                                        <!--  <table id="datatable" style="background-color:#fff; " class="table table-striped table-bordered dataTable no-footer" style="width: 100%;" role="grid" aria-describedby="datatable_info">-->
                                        <table id="datatable-fixed-header" style="background-color:#fff; " class="table table-striped table-bordered dataTable no-footer" style="width:100%" role="grid" aria-describedby="datatable-fixed-header_info">

                                            <thead>
                                                <tr role="row">
                                                    <th style='text-align: center;' class="sorting_asc" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-sort="ascending" aria-label="Name: activate to sort column descending">Codigo</th>
                                                    <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Position: activate to sort column ascending"> Instrumento</th>
                                                    <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Email: activate to sort column ascending">Fecha</th>
                                                    <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Email: activate to sort column ascending">Detalles</th>
                                                    <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Age: activate to sort column ascending">Acción</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                include "../config/conexion.php";


                                                $sql = "SELECT
                                                m.idMantenimiento,
                                   CONCAT( 'Código: ', i.idInventario, ', Nombre del instrumento: ', instrumento.nombreInstruemento, ', Marca:', marca.nombreMarca, ', Categória: ', categoria.nombreCategoria ) AS nom,
                                                instrumento.fotoIsntrumento,
                                                m.fechaMantenimiento,
                                                m.detalleMantenimiento,
                                                m.idInventario

                                            FROM
                                                mantenimiento m
                                               
                                                INNER JOIN inventario i ON m.idInventario = i.idInventario
                                                INNER JOIN instrumento ON i.idInstrumento = instrumento.idInstrumento
                                                INNER JOIN marca ON instrumento.idMarca = marca.idMarca
                                                INNER JOIN categoria ON instrumento.idCategoria = categoria.idCategoria;
                                            ";
                                                $stmt = $conexion->prepare($sql);
                                                $stmt->execute();
                                                $result = $stmt->get_result();
                                                while ($fila = $result->fetch_assoc()) {
                                                ?>
                                                    <tr scope="row">
                                                        <th scope="row" style="text-align: center;">
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;"><?php echo $fila['idMantenimiento']; ?></font>
                                                            </font>
                                                        </th>
                                                        <td style="text-align: center;">
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;"><?php echo $fila['nom']; ?></font>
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

                                                            <button type="button" id="btn-eliminar" style=" background-color: transparent !important; border: none;" data-toggle="tooltip" data-placement="top" title="Eliminar" name="btn-eliminar" class="btn btn-danger btn-sm" onclick="confirmacionDelete('<?php echo ($fila['idMantenimiento']) ?>','<?php echo ($fila['idMantenimiento']) ?>')"><img src="../img/sistema/eliminar.png" width="25" height="25" /></button>


                                                            <button type="button" class="btn btn-success btn-sm" style=" background-color: transparent !important; border: none;" data-toggle="tooltip" data-placement="top" title="Editar" onclick="editarRecibo('<?php echo $encriptar($fila['idMantenimiento']) ?>')"><img src="../img/sistema/editar.png" width="25" height="25" />|</button>

                                                            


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

            <script src="../assets/JSMantenimiento.js"></script>
            <?php include("../templates/menuPie.php") ?>