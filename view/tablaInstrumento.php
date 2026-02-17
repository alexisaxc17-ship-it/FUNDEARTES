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
            } else if ($rowUsu['Nivel'] === '2') {
                include("../templates/MenuSuperior2.php");
            }
        }
    } else { ?>
        <script>
            location.href = '../controladores/salir.php';
        </script>
        <?php exit;
    }
}

date_default_timezone_set('America/El_Salvador');

// campos para el editar
$usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : '';
$bandera = isset($_REQUEST["bandera"]) ? $_REQUEST["bandera"] : '';
$baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : '';
$nombreInstruemento = isset($_REQUEST["nombreInstruemento"]) ? $_REQUEST["nombreInstruemento"] : '';
$fotoIsntrumento = isset($_REQUEST["imagenPrevisualizacion"]) ? $_REQUEST["imagenPrevisualizacion"] : '';
$idMarca = isset($_REQUEST["idMarca"]) ? $_REQUEST["idMarca"] : '';
$idCategoria = isset($_REQUEST["idCategoria"]) ? $_REQUEST["idCategoria"] : '';

//buscar
$idInstrumento = isset($_REQUEST["id"]) ? str_replace(" ", "+", $_REQUEST["id"]) : '';

if (isset($_REQUEST['id']) && $baccion == "") {
    require "../config/conexion.php";

    $idInstrumento = $desencriptar(str_replace(" ", "+", $_REQUEST["id"]));

    $sql = "SELECT * from instrumento WHERE idInstrumento=?"; // SQL with parameters

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param('s', $idInstrumento);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($fila = $result->fetch_assoc()) {

        $nombreInstruemento = $fila['nombreInstruemento'];
        $idCategoria = $fila['idCategoria'];
        $idMarca = $fila['idMarca'];
        $estado = $fila['estado'];
        $fotoIsntrumento = $fila['fotoIsntrumento'];
    }
}
?>

<script>
    function editarRecibo(idInstrumento) {
        location.href = "tablaInstrumento.php?id=" + idInstrumento;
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
                <h3>INSTRUMENTO</h3>
            </div>
        </div>
        <div class="clearfix"></div>

        <div class="row justify-content-center mt-5">
            <div class="col-md-12 col-sm-12">

                <div class="x_panel">
                    <div class="x_title">
                        <h2><img src="../img/sistema/instrumento-musical.png" width="50" height="50" /> &nbsp&nbspNUEVO
                        </h2>
                        <ul class="nav navbar-right panel_toolbox">
                            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                            </li>
                        </ul>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <form class="forms-sample" id="datosGenerales" name="datosGenerales" method="POST">
                            <input type="hidden" name="bandera" id="bandera">
                            <input type="hidden" name="usu" id="usu" value="<?php echo $rowUsu['idUsuario']; ?>">
                            <input type="hidden" name="baccion" id="baccion" value="<?php echo $idInstrumento; ?>">
                            <input type="hidden" name="urlFoto" id="urlFoto" value="<?php echo $fotoIsntrumento; ?>">
                            <div class="col-md-2 col-sm-2">

                                <div class="image view view-first"
                                    style="width: 200px; display: block; height:200px; margin-left: 50px;">
                                    <div class="profile_img">
                                        <div id="crop-avatar">
                                            <img class="img-responsive img-circle" src="..<?php if ($idInstrumento == '') {
                                                echo "/img/sistema/rrrr.png";
                                            } else {
                                                echo $fotoIsntrumento;
                                            } ?>"
                                                id="imagenPrevisualizacion" alt="Sin imagen" title="cambiar el avatar"
                                                style="width: 200px; display: block; height:200px; border-radius: 20px;">
                                            <div class="mask no-caption"
                                                style="width: 200px; display: block; height:200px;">
                                                <div class="tools tools-bottom" style="opacity: .4;">

                                                    <label class=" btn-upload" title="Upload image file">
                                                        <input type="file" class="sr-only" id="inputImage"
                                                            name="inputImage" accept="image/*">
                                                        <span class="docs-tooltip" data-toggle="tooltip" title=""
                                                            data-original-title="Import image with Blob URLs">
                                                            <span class="fa fa-upload"></span>
                                                        </span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="col-md-1 col-sm-3 form-group has-feedback">

                            </div>


                            <div class="col-md-5 col-sm-5">

                                <label class="control-label col-md-4" for="nombreInstruemento">Nombre:<span
                                        class="required">*</span>
                                </label>

                                <div class="col-md-7 col-sm-7  form-group has-feedback">
                                    <input type="text" class="form-control has-feedback-left" name="nombreInstruemento"
                                        id="nombreInstruemento" placeholder="VIOLIN"
                                        value="<?php echo $nombreInstruemento; ?>">
                                    <span class="fa fa-bell form-control-feedback left" aria-hidden="true"></span>
                                </div>



                            </div>


                            <div class="col-md-4 col-sm-3 form-group has-feedback">

                            </div>
                            <div class="col-md-4 col-sm-3 form-group has-feedback">

                            </div>
                            <div class="col-md-4 col-sm-3 form-group has-feedback">

                            </div>
                            <div class="col-md-4 col-sm-3 form-group has-feedback">

                            </div>
                            <div class="col-md-4 col-sm-3 form-group has-feedback">

                            </div>
                            <div class="col-md-1 col-sm-3 form-group has-feedback">

                            </div>

                            <div class="col-md-5 col-sm-5">

                                <label class="control-label col-md-4" for="nombreInstruemento"> categoria:<span
                                        class="required">*</span>
                                </label>

                                <div class="col-md-7 col-sm-7  form-group has-feedback">
                                    <select class="form-control" id="idCategoria" name="idCategoria">
                                        <option value="0">Seleccione:</option>
                                        <?php
                                        include "../config/conexion.php";


                                        $sql = "SELECT * from categoria WHERE estado='ACTIVO'";
                                        $stmt = $conexion->prepare($sql);

                                        $stmt->execute();
                                        $result = $stmt->get_result();

                                        while ($fila = $result->fetch_assoc()) {
                                            if ($fila['idCategoria'] == $idCategoria) {
                                                echo '<option  value="' . $fila['idCategoria'] . '" selected >' . $fila['nombreCategoria'] . '</option>';
                                            } else {
                                                echo '<option value="' . $fila['idCategoria'] . '">' . $fila['nombreCategoria'] . '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>



                            </div>
                            <div class="col-md-4 col-sm-3 form-group has-feedback">

                            </div>
                            <div class="col-md-4 col-sm-3 form-group has-feedback">

                            </div>
                            <div class="col-md-4 col-sm-3 form-group has-feedback">

                            </div>
                            <div class="col-md-4 col-sm-3 form-group has-feedback">

                            </div>
                            <div class="col-md-4 col-sm-3 form-group has-feedback">

                            </div>
                            <div class="col-md-1 col-sm-3 form-group has-feedback">

                            </div>



                            <div class="col-md-5 col-sm-5">

                                <label class="control-label col-md-4" for="nombreInstruemento">marca:<span
                                        class="required">*</span>
                                </label>

                                <div class="col-md-7 col-sm-7  form-group has-feedback">
                                    <select class="form-control col-md-12" id="idMarca" name="idMarca">
                                        <option value="0">Seleccione:</option>
                                        <?php
                                        include "../config/conexion.php";


                                        $sql = "SELECT * from marca WHERE estado='ACTIVO'";
                                        $stmt = $conexion->prepare($sql);

                                        $stmt->execute();
                                        $result = $stmt->get_result();

                                        while ($fila = $result->fetch_assoc()) {
                                            if ($fila['idMarca'] == $idMarca) {
                                                echo '<option  value="' . $fila['idMarca'] . '" selected >' . $fila['nombreMarca'] . '</option>';
                                            } else {
                                                echo '<option value="' . $fila['idMarca'] . '">' . $fila['nombreMarca'] . '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>



                            </div>
                            <div class="clearfix"></div>
                            <div class="col-md-12 col-sm-12">

                            </div>
                            <div class="col-md-12 col-sm-12">
                                <div class="clearfix"></div>
                            </div>
                            <div class="col-md-12 col-sm-12">
                                <div class="clearfix"></div>
                            </div>

                            <div class="clearfix"></div>


                            <div class="ln_solid"></div>
                            <div class="form-group row">
                                <button type="button btn-info" class="btn btn-info"
                                    style="position: absolute; left:0;"><img src="../img/sistema/flecha.png" width="30"
                                        height="30" />
                                </button>
                                <div class="col-md-12" style="display: flex; justify-content: center;">
                                    <button type="button" class="btn btn-success" onclick="validar()">
                                        <?php if (empty($idInstrumento)) { ?> Guardar
                                        <?php } else { ?>
                                            Actualizar
                                        <?php } ?>
                                    </button>
                                    <button type="button" class="btn btn-light"
                                        onclick="document.location.href='tablaInstrumento.php';">Cancelar</button>


                                </div>

                            </div>
                        </form>
                    </div>




                </div>

                <!-- tabla-->
                <div class="x_panel" style="margin-top: 10px;">
                    <div class="x_title">
                        <h2><img src="../img/sistema/lista.png" width="50" height="50" /> &nbsp&nbspREGISTROS</h2>


                        <div class="col-md-1 col-sm-3 mx-auto form-group has-feedback">
                            <a class="dropdown-item" style="background-color: transparent !important; border: none;"
                                href="#" onclick="abrirEnNuevaPestana('../fpdf/reporteInstrumentos.php')"
                                data-toggle="modal" data-placement="top" title="Imprimir reporte de instrumentos">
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
                            <div id="datatable-fixed-header_wrapper"
                                class="dataTables_wrapper container-fluid dt-bootstrap no-footer">
                                <div class="row">
                                    <div class="col-md-12">
                                        <!--  <table id="datatable" style="background-color:#fff; " class="table table-striped table-bordered dataTable no-footer" style="width: 100%;" role="grid" aria-describedby="datatable_info">-->
                                        <table id="datatable-fixed-header" style="background-color:#fff; "
                                            class="table table-striped table-bordered dataTable no-footer"
                                            style="width:100%" role="grid"
                                            aria-describedby="datatable-fixed-header_info">

                                            <thead>
                                                <tr role="row">
                                                    <th style='text-align: center;' class="sorting_asc" tabindex="0"
                                                        aria-controls="datatable" rowspan="1" colspan="1"
                                                        aria-sort="ascending"
                                                        aria-label="Name: activate to sort column descending">Codigo
                                                    </th>
                                                    <th style='text-align: center;' class="sorting" tabindex="0"
                                                        aria-controls="datatable" rowspan="1" colspan="1"
                                                        aria-label="Position: activate to sort column ascending">Nombre
                                                    </th>
                                                    <th style='text-align: center;' class="sorting" tabindex="0"
                                                        aria-controls="datatable" rowspan="1" colspan="1"
                                                        aria-label="Email: activate to sort column ascending">Categoría
                                                    </th>
                                                    <th style='text-align: center;' class="sorting" tabindex="0"
                                                        aria-controls="datatable" rowspan="1" colspan="1"
                                                        aria-label="Age: activate to sort column ascending">Marca</th>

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


                                                $sql = "SELECT
                                                instrumento.nombreInstruemento as nombreInstrumeto, 
                                                categoria.nombreCategoria as nombreCategoria, 
                                                marca.nombreMarca as nombreMarca, 
                                                instrumento.estado as estado, 
                                                instrumento.idInstrumento as idInstrumento,
                                                fotoIsntrumento
                                            FROM
                                                categoria
                                                INNER JOIN
                                                instrumento
                                                ON 
                                                    categoria.idCategoria = instrumento.idCategoria
                                                INNER JOIN
                                                marca
                                                ON 
                                                    instrumento.idMarca = marca.idMarca";
                                                $stmt = $conexion->prepare($sql);
                                                $stmt->execute();
                                                $result = $stmt->get_result();
                                                while ($fila = $result->fetch_assoc()) {
                                                    ?>
                                                    <tr scope="row">
                                                        <th scope="row" style="text-align: center;">
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;">
                                                                    <?php echo $fila['idInstrumento']; ?>
                                                                </font>
                                                            </font>
                                                        </th>
                                                        <td style="text-align: center;">
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;">
                                                                    <?php echo $fila['nombreInstrumeto']; ?>
                                                                </font>
                                                            </font>
                                                        </td>
                                                        <td style="text-align: center;">
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;">
                                                                    <?php echo $fila['nombreCategoria']; ?>
                                                                </font>
                                                            </font>
                                                        </td>
                                                        <td style="text-align: center;">
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;">
                                                                    <?php echo $fila['nombreMarca']; ?>
                                                                </font>
                                                            </font>
                                                        </td>
                                                        <td style="text-align: center;  vertical-align: middle;">
                                                            <?php if (strcmp(strval($fila['estado']), "INACTIVO") == 0) { ?>

                                                                <span class="badge badge-danger">
                                                                    <font style="vertical-align: inherit; font-size:12px;">
                                                                        <font style="vertical-align: inherit;">
                                                                            <?php echo $fila['estado']; ?>
                                                                        </font>
                                                                    </font>
                                                                </span>

                                                            <?php } else { ?>

                                                                <span class="badge badge-success">
                                                                    <font style="vertical-align: inherit; font-size:12px;">
                                                                        <font style="vertical-align: inherit;">
                                                                            <?php echo $fila['estado']; ?>
                                                                        </font>
                                                                    </font>
                                                                </span>
                                                            <?php } ?>



                                                        </td>
                                                        <td style="width: 40px;  vertical-align: middle;">
                                                            <div class="d-flex justify-content-between">
                                                                <div class="btn-group" role="group" aria-label="Acciones">

                                                                    <button type="button" class="btn btn-success btn-sm"
                                                                        style=" background-color: transparent !important; border: none;"
                                                                        data-toggle="tooltip" data-placement="top"
                                                                        title="Editar"
                                                                        onclick="editarRecibo('<?php echo $encriptar($fila['idInstrumento']) ?>')"><img
                                                                            src="../img/sistema/editar.png" width="25"
                                                                            height="25" /></button>
                                                                    <button type="button" class="btn btn-success btn-sm"
                                                                        style=" background-color: transparent !important; border: none;"
                                                                        data-toggle="modal" data-placement="top" title="Ver"
                                                                        data-target="#verChildresn<?php echo ($fila['idInstrumento']) ?>"><img
                                                                            src="../img/sistema/detalles.png" width="25"
                                                                            height="25" /></button>

                                                                    <?php
                                                                    $sentencia1 = $conexion->prepare("SELECT emp.idInstrumento,emp.estado FROM instrumento as emp WHERE EXISTS (SELECT * FROM inventario as asig WHERE ? = asig.idInstrumento)");
                                                                    $sentencia1->bind_param('s', $fila['idInstrumento']);
                                                                    $sentencia1->execute();
                                                                    $resultado1 = $sentencia1->get_result();


                                                                    if ($resultado1->fetch_assoc() == 0) {

                                                                        if (strcmp(strval($fila['estado']), "ACTIVO") == 0) { ?>
                                                                            <button type="button" id="btnBaja"
                                                                                style=" background-color: transparent !important; border: none;"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Inactivar" name="btnBaja"
                                                                                class="btn btn-info btn-sm"
                                                                                onclick="bajaEstado('<?php echo ($fila['idInstrumento']) ?>')"><img
                                                                                    src="../img/sistema/flecha-hacia-abajo.png"
                                                                                    width="25" height="25" /></button>

                                                                        <?php }
                                                                        if (strcmp(strval($fila['estado']), "INACTIVO") == 0) { ?>
                                                                            <button type="button" id="btnAlta"
                                                                                style=" background-color: transparent !important; border: none;"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Activar" name="btnAlta"
                                                                                class="btn btn-info btn-sm"
                                                                                onclick="altaEstado('<?php echo ($fila['idInstrumento']) ?>')"><img
                                                                                    src="../img/sistema/flecha-arriba.png"
                                                                                    width="25" height="25" /></button>
                                                                            <button type="button" id="btn-eliminar"
                                                                                style=" background-color: transparent !important; border: none;"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Eliminar" name="btn-eliminar"
                                                                                class="btn btn-danger btn-sm"
                                                                                onclick="confirmacionDelete('<?php echo ($fila['idInstrumento']) ?>','<?php echo ($fila['nombreInstrumeto']) ?>')"><img
                                                                                    src="../img/sistema/eliminar.png" width="25"
                                                                                    height="25" /></button>


                                                                        <?php }
                                                                    } else {
                                                                    } ?>
                                                                </div>
                                                            </div>
                                                            <?php include("../Modals/modalVerInstrumento.php") ?>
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
            <script>
                function abrirEnNuevaPestana(url) {
                    var nuevaPestana = window.open(url, '_blank');
                    nuevaPestana.focus();
                }
            </script>
            <script src="../assets/JSEInstrumento.js"></script>
            <?php include("../templates/menuPie.php") ?>