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
    if ($rowUsu['verificado'] == '1' && strcmp($rowUsu['estado'], "ACTIVO") == 0) {

        if ($rowUsu['Nivel'] != '1' && $rowUsu['Nivel'] != '2') {
            // Si el usuario no es administrador, redirigir a una página de acceso denegado o mostrar un mensaje de error
            header("Location: index.php"); // Redirigir a una página de acceso denegado
            exit; // Asegurarse de que el script se detenga aquí
        } else {
            if ($rowUsu['Nivel'] === '1') {
                include("../templates/MenuSuperior1.php");
            } else  if ($rowUsu['Nivel'] === '2') {
                include("../templates/MenuSuperior2.php");
            }
        }
    } else { ?>
        <script>
            location.href = '../controladores/salir.php';
        </script> <?php exit;
                }
            }


            date_default_timezone_set('America/El_Salvador');


            // campos para empleado
            $bandera = isset($_REQUEST["bandera"]) ? $_REQUEST["bandera"] : '';
            $baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : '';
            $dui = isset($_REQUEST["dui"]) ? $_REQUEST["dui"] : '';
            $nombres = isset($_REQUEST["nombres"]) ? $_REQUEST["nombres"] : '';
            $apellidos = isset($_REQUEST["apellidos"]) ? $_REQUEST["apellidos"] : '';
            $foto = isset($_REQUEST["foto"]) ? $_REQUEST["foto"] : '';
            $correo = isset($_REQUEST["correo"]) ? $_REQUEST["correo"] : '';
            $telefono = isset($_REQUEST["telefono"]) ? $_REQUEST["telefono"] : '';
            //buscar empleado
            $id = isset($_REQUEST["id"]) ? str_replace(" ", "+", $_REQUEST["id"]) : '';

            //obtener datos del empleado

            if (isset($_REQUEST['id']) && $baccion == "") {

                require "../config/conexion.php";

                $id = $desencriptar(str_replace(" ", "+", $_REQUEST["id"]));
                $sql = "SELECT * from donantes WHERE idDonante=?"; // SQL with parameters

                $stmt = $conexion->prepare($sql);
                $stmt->bind_param('s', $id);
                $stmt->execute();
                $result = $stmt->get_result();
                while ($fila = $result->fetch_assoc()) {

                    $dui = $fila['dui'];
                    $nombres = $fila['nombres'];
                    $apellidos = $fila['apellidos'];
                    $correo = $fila['correo'];
                    $telefono = $fila['telefono'];
                    $foto = $fila['foto'];
                }
            }
                    ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3>DONANTES</h3>
            </div>
        </div>
        <div class="clearfix"></div>

        <div class="row">
            <div class="col-md-12 col-sm-12">

                <div class="x_panel">
                    <div class="x_title">
                        <h2><img src="../img/sistema/usuario.png" width="50" height="50" /> &nbsp&nbspDATOS PERSONALES</h2>
                        <ul class="nav navbar-right panel_toolbox">
                            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                            </li>
                        </ul>
                        <div class="clearfix"></div>
                    </div>

                    <div class="x_content">
                        <form class="forms-sample" id="datosGenerales" name="datosGenerales" method="POST" enctype="multipart/form-data">

                            <input type="hidden" name="baccion" id="baccion" value="<?php echo $id; ?>">
                            <input type="hidden" name="urlFoto" id="urlFoto" value="<?php echo $foto; ?>">
                            <input type="hidden" name="correoD" id="correoD" value="<?php echo $correo; ?>">


                            <div class="col-md-2 col-sm-2" style="display: flex; justify-content: center;">

                                <div class="image view view-first" style="width: 180px; display: block; height:175px;">
                                    <div class="profile_img" style="width: 180px; display: block; height:175px;">
                                        <div id="crop-avatar">
                                            <img class="img-responsive img-circle" src="..<?php if ($id == '') {
                                                                                                echo "/img/sistema/emp.png";
                                                                                            } else {
                                                                                                echo $foto;
                                                                                            } ?>" id="imagenPrevisualizacion" alt="Sin imagen" title="cambiar el avatar" style="width: 180px; display: block; height:175px;">
                                            <div class="mask no-caption" style="width: 180px; display: block; height:1750px;">
                                                <div class="tools tools-bottom" style="opacity: .4;">

                                                    <label class=" btn-upload" title="Subir Fotografia">
                                                        <input type="file" class="sr-only" id="inputImage" name="inputImage" accept="image/*">
                                                        <span class="docs-tooltip" data-toggle="tooltip" title="" data-original-title="Subir Fotografia">
                                                            <span class="fa fa-upload"></span>
                                                        </span>
                                                    </label>
                                                    <label class=" btn-upload" title="Tomar Fotografia">
                                                        <input type="button" id="abrirModal" class="sr-only" data-toggle="modal" data-target="#camaraModal">
                                                        <span class="docs-tooltip" data-toggle="tooltip" title="" data-original-title="Tomar Fotografia">
                                                            <span class="fa fa-camera"></span>
                                                        </span>
                                                    </label>


                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-5 col-sm-5">
                                <label class="control-label col-md-3" for="Nombres">Nombres<span class="required">*</span>
                                </label>


                            </div>
                            <div class="col-md-5 col-sm-5">
                                <label class="control-label col-md-3" for="Apellidos">Apellidos<span class="required">*</span>
                                </label>
                            </div>

                            <div class="col-md-5 col-sm-5  form-group has-feedback">

                                <input type="text" class="form-control has-feedback-left" name="nombres" id="nombres" placeholder="Juan Jose" value="<?php echo $nombres; ?>">
                                <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
                            </div>

                            <div class="col-md-5 col-sm-5  form-group has-feedback">
                                <input type="text" class="form-control" id="apellidos" name="apellidos" placeholder="Perez Martinez" value="<?php echo $apellidos; ?>">
                                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                            </div>
                            <br>
                            <div class="col-md-4 col-sm-4">
                                <label class="control-label col-md-6" for="first-name" style="margin-top: 10px;">Correo Electrinico <span class="required">*</span>
                                </label>
                            </div>
                            <div class="col-md-3 col-sm-3">
                                <label class="control-label col-md-12" for="first-name" style="margin-top: 10px;">Documento Unico de Idendidad<span class="required">*</span>
                                </label>
                            </div>
                            <div class="col-md-3 col-sm-3">
                                <label class="control-label col-md-8" for="first-name" style="margin-top: 10px;">Telefono<span class="required">*</span>
                                </label>
                            </div>

                            <div class="col-md-4 col-sm-4  form-group has-feedback">
                                <input type="email" class="form-control has-feedback-left" name="correo" id="correo" onkeyup="cambioDeCorreo()" placeholder="juanperez@ues.edu.sv" value="<?php echo $correo; ?>">
                                <span class="fa fa-envelope form-control-feedback left" aria-hidden="true"></span>
                            </div>
                            <div class="col-md-3 col-sm-3  form-group has-feedback">
                                <input type="text" class="form-control has-feedback-left" data-inputmask="'mask' : '99999999-9'" name="dui" id="dui" placeholder="89451289-8" value="<?php echo $dui; ?>">
                                <span class="fa fa-list-alt form-control-feedback left" aria-hidden="true"></span>



                            </div>
                            <div class="col-md-3">
                                <input type="text" class="form-control" id="telefono" name="telefono" data-inputmask="'mask' : '(503)+ 9999-9999'" value="<?php echo $telefono; ?>" placeholder="(503)+7845-6325">
                                <span class=" fa fa-phone form-control-feedback right" aria-hidden="true"></span>
                            </div>
                            <div class="ln_solid"></div>

                        </form>

                        <div class="form-group row">
                            <div class="col-md-12" style="display: flex; justify-content: center;">
                                <button type="button" class="btn btn-success" data-toggle="tooltip" data-placement="top" title="Guardar" onclick="validar()"><?php if (empty($id)) { ?> Guardar <?php } else { ?>
                                        Actualizar <?php  } ?></button>
                                <button type="button" class="btn btn-light" onclick="document.location.href='registroDonante.php';">Cancelar</button>
                            </div>
                            <button type="button" class="btn btn-success" data-toggle="tooltip" data-placement="top" title="Regresar a Inicio" style="position: relative; left:20px;"><img src="../img/sistema/flecha.png" width="30" height="30" onclick="document.location.href='index.php';">
                            </button>


                        </div>
                    </div>


                    <!-- tabla-->



                    <!-- boton de retorno-->

                </div>
                <div class="x_panel">
                    <div class="x_title">
                        <h2><img src="../img/sistema/lista.png" width="50" height="50" /> &nbsp&nbspREGISTROS</h2>
                        <div class="col-md-1 col-sm-3 mx-auto form-group has-feedback">
                            <a class="dropdown-item" style="background-color: transparent !important; border: none;"
                                href="#" onclick="abrirEnNuevaPestana('../fpdf/reporteDonantes.php')" data-toggle="modal"
                                data-placement="top" title="Imprimir reporte de donates">
                                <img src="../img/sistema/imprimir.png" width="40" height="40" />
                            </a>
                        </div>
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
                                                    <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Position: activate to sort column ascending">Nombre Completo</th>
                                                    <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Email: activate to sort column ascending">Correo Electronico</th>
                                                    <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Age: activate to sort column ascending">Estado</th>
                                                    <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Age: activate to sort column ascending">Acción</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                include "../config/conexion.php";


                                                $sql = "SELECT
                                                        donantes.*, 
                                                        CONCAT( nombres,' ',apellidos) as nombreCompleto
                                                        FROM
                                                        donantes";
                                                $stmt = $conexion->prepare($sql);
                                                $stmt->execute();
                                                $result = $stmt->get_result();
                                                while ($fila = $result->fetch_assoc()) {
                                                ?>

                                                    <tr scope="row">
                                                        <th scope="row" style="text-align: center;  vertical-align: middle;">
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;"><?php echo $fila['idDonante']; ?></font>
                                                            </font>
                                                        </th>
                                                        <td style="text-align: center;  vertical-align: middle;">
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;"><?php echo $fila['nombreCompleto']; ?></font>
                                                            </font>
                                                        </td>
                                                        <td style="text-align: center;  vertical-align: middle;">
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;"><?php echo $fila['correo']; ?></font>
                                                            </font>
                                                        </td>
                                                        <td style="text-align: center;  vertical-align: middle;">
                                                            <?php if (strcmp(strval($fila['estado']), "INACTIVO") == 0) { ?>

                                                                <span class="badge badge-danger">
                                                                    <font style="vertical-align: inherit; font-size:12px;">
                                                                        <font style="vertical-align: inherit;"><?php echo $fila['estado']; ?></font>
                                                                    </font>
                                                                </span>

                                                            <?php } else { ?>

                                                                <span class="badge badge-success">
                                                                    <font style="vertical-align: inherit; font-size:12px;">
                                                                        <font style="vertical-align: inherit;"><?php echo $fila['estado']; ?></font>
                                                                    </font>
                                                                </span>
                                                            <?php  } ?>

                                                        </td>


                                                        <td style="width: 40px;  vertical-align: middle;">
                                                            <div class="d-flex justify-content-between">
                                                                <div class="btn-group" role="group" aria-label="Acciones">

                                                                    <button type="button" class="btn btn-success btn-sm" style=" background-color: transparent !important; border: none;" data-toggle="tooltip" data-placement="top" title="Editar" onclick="editarRecibo('<?php echo $encriptar($fila['idDonante']) ?>')"><img src="../img/sistema/editar.png" width="25" height="25" /></button>

                                                                    <?php
                                                                    $sentencia1 = $conexion->prepare("SELECT don.idDonante,don.estado FROM donantes as don WHERE EXISTS (SELECT * FROM adquisicion as adq WHERE ? = adq.idDonante) ");
                                                                    $sentencia1->bind_param('s', $fila['idDonante']);
                                                                    $sentencia1->execute();
                                                                    $resultado1 = $sentencia1->get_result();

                                                                    if ($rowUsu['Nivel'] === '1') {

                                                                        if ($resultado1->fetch_assoc() == 0) {

                                                                            if (strcmp(strval($fila['estado']), "ACTIVO") == 0) { ?>
                                                                                <button type="button" id="btnBaja" style=" background-color: transparent !important; border: none;" data-toggle="tooltip" data-placement="top" title="Inactivar" name="btnBaja" class="btn btn-info btn-sm" onclick="bajaEstado('<?php echo ($fila['idDonante']) ?>')"><img src="../img/sistema/flecha-hacia-abajo.png" width="25" height="25" /></button>

                                                                            <?php  }
                                                                            if (strcmp(strval($fila['estado']), "INACTIVO") == 0) { ?>

                                                                                <button type="button" id="btnAlta" style=" background-color: transparent !important; border: none;" data-toggle="tooltip" data-placement="top" title="Activar" name="btnAlta" class="btn btn-info btn-sm" onclick="altaEstado('<?php echo ($fila['idDonante']) ?>')"><img src="../img/sistema/flecha-arriba.png" width="25" height="25" /></button>
                                                                                <button type="button" id="btn-eliminar" style=" background-color: transparent !important; border: none;" data-toggle="tooltip" data-placement="top" title="Eliminar" name="btn-eliminar" class="btn btn-danger btn-sm" onclick="confirmacionDelete('<?php echo ($fila['idDonante']) ?>','<?php echo ($fila['nombres']) ?>')"><img src="../img/sistema/eliminar.png" width="25" height="25" /></button>

                                                                    <?php }
                                                                        }
                                                                    } ?>





                                                                </div>
                                                                
                                                            </div>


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
                        <h2>AYUDA</h2>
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



                <script>
    function abrirEnNuevaPestana(url) {
        var nuevaPestana = window.open(url, '_blank');
        nuevaPestana.focus();
    }
</script>
                <?php include("../Modals/capFoto.php") ?>
                <script src="../assets/JSDonante.js"></script>
                <?php include("../templates/menuPie.php") ?>