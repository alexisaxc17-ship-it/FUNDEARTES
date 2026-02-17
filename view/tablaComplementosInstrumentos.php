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
// Parte de marca
$usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : '';
$bandera = isset($_REQUEST["bandera"]) ? $_REQUEST["bandera"] : '';
$baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : '';
$nombreMarca = isset($_REQUEST["nombreMarca"]) ? $_REQUEST["nombreMarca"] : '';


$id = isset($_REQUEST["id"]) ? str_replace(" ", "+", $_REQUEST["id"]) : '';


if (isset($_REQUEST['id']) && $baccion == "") {
    require "../config/conexion.php";

    $id = $desencriptar(str_replace(" ", "+", $_REQUEST["id"]));

    $sql = "SELECT * from marca WHERE idMarca=?"; // SQL with parameters

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param('s', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($fila = $result->fetch_assoc()) {
        $nombreMarca = $fila['nombreMarca'];
        $estado = $fila['estado'];
    }
}
// parte de categoria

$banderaCategoria = isset($_REQUEST["banderaCategoria"]) ? $_REQUEST["banderaCategoria"] : '';
$baccionCategoria = isset($_REQUEST["baccionCategoria"]) ? $_REQUEST["baccionCategoria"] : '';
$nombreCategoria = isset($_REQUEST["nombreCategoria"]) ? $_REQUEST["nombreCategoria"] : '';
$idcategoria = isset($_REQUEST["idcategoria"]) ? str_replace(" ", "+", $_REQUEST["idcategoria"]) : '';
if (isset($_REQUEST['idcategoria']) && $baccionCategoria == "") {
    require "../config/conexion.php";

    $idcategoria = $desencriptar(str_replace(" ", "+", $_REQUEST["idcategoria"]));

    $sql = "SELECT * from categoria WHERE idCategoria=?"; // SQL with parameters

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param('s', $idcategoria);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($fila = $result->fetch_assoc()) {

        $nombreCategoria = $fila['nombreCategoria'];
        $estado = $fila['estado'];
    }
}

?>


<script>
    function editarRecibo(id) {
        location.href = "tablaComplementosInstrumentos.php?id=" + id;
    }

    function editarReciboCategoria(idcategoria) {
        location.href = "tablaComplementosInstrumentos.php?idcategoria=" + idcategoria;
    }

    function mostrarMensaje(titulo, texto, tipo, pagina, tiempo) {
        Swal.fire(titulo, texto, tipo);
        if (tipo != "error") //success, error, info
            setTimeout("location.href='" + pagina + "'", tiempo);
    }
</script>
<div class="right_col" role="main">
    <div class="row" style="display: inline-block;">
        <div class="tile_count">
            <h3>COMPLEMENTOS</h3>
        </div>
    </div>
    <div class="row">
        <div class="x_panel">
            <div class="x_title">
                <h2><img src="../img/sistema/guitarra.png" width="50" height="50" /> &nbsp&nbspCATEGORIA Y MARCA DE
                    INSTRUMENTO</h2>
                <ul class="nav navbar-right panel_toolbox">
                    <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                    </li>
                </ul>
                <div class="clearfix"></div>
            </div>
            <div class="col-md-6 col-sm-6">
                <div class="x_panel">
                    <div class="x_title">
                        <h2 class="col-md-10 col-sm-8 form-group has-feedback"><img src="../img/sistema/categorias.png"
                                width="50" height="50" /> &nbsp&nbspCATEGORIAS</h2>
                        <div class="col-md-1 col-sm-3 mx-auto form-group has-feedback">
                            <a class="dropdown-item" style="background-color: transparent !important; border: none;"
                                href="#" onclick="abrirEnNuevaPestana('../fpdf/reporteCategoria.php')" data-toggle="modal"
                                data-placement="top" title="Imprimir reporte de categorías">
                                <img src="../img/sistema/imprimir.png" width="40" height="40" />
                            </a>
                        </div>





                        <ul  class="nav navbar-right panel_toolbox">
                            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                            </li>
                        </ul>

                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <div class="col-md-12 col-sm-12">
                            <form class="p-4" method="POST" id="datos" name="datos" id="datos">
                                <input type="hidden" name="banderaCategoria" id="banderaCategoria">
                                <input type="hidden" name="usu" id="usu" value="<?php echo $rowUsu['idUsuario']; ?>">
                                <input type="hidden" name="baccionCategoria" id="baccionCategoria"
                                    value="<?php echo $idcategoria; ?>">
                                <div class="md-3" style="width: 140px;">
                                    <?php

                                    if ($idcategoria == "") { ?>
                                    <?php } else { ?>
                                        <label class="form-label">Código :
                                            <?php echo $idcategoria; ?>
                                        </label>


                                    <?php }

                                    ?>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Nombre: </label>
                                    <input type="text" class="form-control" id="nombreCategoria" name="nombreCategoria"
                                        required minlength="3" value="<?php echo $nombreCategoria; ?>">
                                </div>
                                <div class="d-grid">
                                    <div class="col-md-12" style="display: flex; justify-content: center;">
                                        <div class="form-group">
                                            <button type="button" class="btn btn-success" onclick="validarCategoria()">
                                                <?php if (empty($idcategoria)) { ?> Guardar
                                                <?php } else { ?>
                                                    Actualizar
                                                <?php } ?>
                                            </button><button type="button" class="btn btn-light"
                                                onclick="document.location.href='tablaComplementosInstrumentos.php';">Cancelar</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <div class="x_title">
                                <h2><img src="../img/sistema/lista.png" width="50" height="50" /> &nbsp&nbspREGISTROS
                                </h2>

                                <div class="clearfix"></div>
                            </div>
                            <div class="card-box table-responsive">
                                <!--  <div id="datatable_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap no-footer">-->
                                <div id="datatable-fixed-header_wrapper"
                                    class="dataTables_wrapper container-fluid dt-bootstrap no-footer">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <!--  <table id="datatable" style="background-color:#fff; " class="table table-striped table-bordered dataTable no-footer" style="width: 100%;" role="grid" aria-describedby="datatable_info">-->
                                            <table id="datatable-fixed-header" style="background-color:#fff; "
                                                class="table table-striped table-bordered dataTable no-footer"
                                                style="width:100%" role="grid"
                                                aria-describedby="datatable-fixed-header_info">
                                                <thead>
                                                    <tr role="row">
                                                        <th class="sorting_asc" tabindex="0" aria-controls="datatable"
                                                            rowspan="1" colspan="1" aria-sort="ascending"
                                                            aria-label="Name: activate to sort column descending">Código
                                                        </th>
                                                        <th class="sorting" tabindex="0" aria-controls="datatable"
                                                            rowspan="1" colspan="1"
                                                            aria-label="Position: activate to sort column ascending">
                                                            Nombre</th>
                                                        <th class="sorting" tabindex="0" aria-controls="datatable"
                                                            rowspan="1" colspan="1"
                                                            aria-label="Office: activate to sort column ascending">
                                                            Estado</th>
                                                        <th class="sorting" tabindex="0" aria-controls="datatable"
                                                            rowspan="1" colspan="1"
                                                            aria-label="Age: activate to sort column ascending">Acción
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    include "../config/conexion.php";
                                                    $sql = "SELECT * FROM categoria ";
                                                    $stmt = $conexion->prepare($sql);
                                                    $stmt->execute();
                                                    $result = $stmt->get_result();
                                                    while ($fila = $result->fetch_assoc()) {
                                                        ?>
                                                        <tr scope="row">
                                                            <th scope="row" style="text-align: center;">
                                                                <font style="vertical-align: inherit;">
                                                                    <font style="vertical-align: inherit;">
                                                                        <?php echo $fila['idCategoria']; ?>
                                                                    </font>
                                                                </font>
                                                            </th>
                                                            <td style="text-align: center;">
                                                                <font style="vertical-align: inherit;">
                                                                    <font style="vertical-align: inherit;">
                                                                        <?php echo $fila['nombreCategoria']; ?>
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
                                                                    <div class="btn-group" role="group"
                                                                        aria-label="Acciones">
                                                                        <button type="button" class="btn btn-success btn-sm"
                                                                            style=" background-color: transparent !important; border: none;"
                                                                            data-toggle="tooltip" data-placement="top"
                                                                            title="Editar"
                                                                            onclick="editarReciboCategoria('<?php echo $encriptar($fila['idCategoria']) ?>')"><img
                                                                                src="../img/sistema/editar.png" width="25"
                                                                                height="25" /></button>

                                                                        <?php
                                                                        $sentencia1 = $conexion->prepare("SELECT m.idCategoria,m.nombreCategoria FROM categoria as m WHERE EXISTS (SELECT * FROM instrumento as i WHERE ? = i.idCategoria);");
                                                                        $sentencia1->bind_param('s', $fila['idCategoria']);
                                                                        $sentencia1->execute();
                                                                        $resultado1 = $sentencia1->get_result();
                                                                        if ($resultado1->fetch_assoc() == 0) {
                                                                            if (strcmp(strval($fila['estado']), "ACTIVO") == 0) { ?>
                                                                                <button type="button" id="btnBaja"
                                                                                    style=" background-color: transparent !important; border: none;"
                                                                                    data-toggle="tooltip" data-placement="top"
                                                                                    title="Inactivar" name="btnBaja"
                                                                                    class="btn btn-info btn-sm"
                                                                                    onclick="bajaCategoria('<?php echo ($fila['idCategoria']) ?>')"><img
                                                                                        src="../img/sistema/flecha-hacia-abajo.png"
                                                                                        width="25" height="25" /></button>
                                                                            <?php }
                                                                            if (strcmp(strval($fila['estado']), "INACTIVO") == 0) { ?>
                                                                                <button type="button" id="btnAlta"
                                                                                    style=" background-color: transparent !important; border: none;"
                                                                                    data-toggle="tooltip" data-placement="top"
                                                                                    title="Activar" name="btnAlta"
                                                                                    class="btn btn-info btn-sm"
                                                                                    onclick="altaCategoria('<?php echo ($fila['idCategoria']) ?>')"><img
                                                                                        src="../img/sistema/flecha-arriba.png"
                                                                                        width="25" height="25" /></button>

                                                                                <button type="button" id="btn-eliminar"
                                                                                    style=" background-color: transparent !important; border: none;"
                                                                                    data-toggle="tooltip" data-placement="top"
                                                                                    title="Eliminar" name="btn-eliminar"
                                                                                    class="btn btn-danger btn-sm"
                                                                                    onclick="confirmacionDelete('<?php echo ($fila['idCategoria']) ?>','<?php echo ($fila['nombreCategoria']) ?>')"><img
                                                                                        src="../img/sistema/eliminar.png" width="25"
                                                                                        height="25" /></button>
                                                                            <?php }
                                                                        } else {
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
                </div>
            </div>
            <div class="col-md-6 col-sm-6">
                <div class="x_panel">
                    <div class="x_title">
                    <h2 class="col-md-10 col-sm-8 form-group has-feedback"><img src="../img/sistema/etiqueta.png" width="50" height="50" /> &nbsp&nbspMARCAS</h2>
                        
                    <div class="col-md-1 col-sm-3 mx-auto form-group has-feedback">
                            <a class="dropdown-item" style="background-color: transparent !important; border: none;"
                                href="#" onclick="abrirEnNuevaPestana('../fpdf/reporteMarca.php')" data-toggle="modal"
                                data-placement="top" title="Imprimir Reporte de marcas">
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
                        <div class="col-md-12 col-sm-12">
                            <form class="p-4" method="POST" id="datos" name="datos" id="datos">
                                <input type="hidden" name="usu" id="usu" value="<?php echo $rowUsu['idUsuario']; ?>">

                                <input type="hidden" name="bandera" id="bandera">
                                <input type="hidden" name="baccion" id="baccion" value="<?php echo $id; ?>">
                                <div class="md-3" style="width: 140px;">
                                    <?php

                                    if ($id == "") { ?>
                                    <?php } else { ?>
                                        <label style="vertical-align: inherit;" class="form-label">Código :
                                            <?php echo $id; ?>
                                        </label>


                                    <?php }

                                    ?>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Nombre: </label>
                                    <input type="text" class="form-control" id="nombreMarca" name="nombreMarca" required
                                        minlength="3" value="<?php echo $nombreMarca; ?>">
                                </div>
                                <div class="d-grid">
                                    <div class="col-md-12" style="display: flex; justify-content: center;">
                                        <div class="form-group">
                                            <button type="button" class="btn btn-success" onclick="validar()">
                                                <?php if (empty($id)) { ?> Guardar
                                                <?php } else { ?>
                                                    Actualizar
                                                <?php } ?>
                                            </button><button type="button" class="btn btn-light"
                                                onclick="document.location.href='tablaComplementosInstrumentos.php';">Cancelar</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <div class="x_title">
                                <h2><img src="../img/sistema/lista.png" width="50" height="50" /> &nbsp&nbspREGISTROS
                                </h2>

                                <div class="clearfix"></div>
                            </div>
                            <div class="card-box table-responsive">

                                <div id="datatable_wrapper"
                                    class="dataTables_wrapper container-fluid dt-bootstrap no-footer">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <table id="datatable" style="background-color:#fff; "
                                                class="table table-striped table-bordered dataTable no-footer"
                                                style="width: 100%;" role="grid" aria-describedby="datatable_info">
                                                <thead>
                                                    <tr role="row">
                                                        <th class="sorting_asc" tabindex="0" aria-controls="datatable"
                                                            rowspan="1" colspan="1" aria-sort="ascending"
                                                            aria-label="Name: activate to sort column descending">Código
                                                        </th>
                                                        <th class="sorting" tabindex="0" aria-controls="datatable"
                                                            rowspan="1" colspan="1"
                                                            aria-label="Position: activate to sort column ascending">
                                                            Nombre</th>
                                                        <th class="sorting" tabindex="0" aria-controls="datatable"
                                                            rowspan="1" colspan="1"
                                                            aria-label="Office: activate to sort column ascending">
                                                            Estado</th>
                                                        <th class="sorting" tabindex="0" aria-controls="datatable"
                                                            rowspan="1" colspan="1"
                                                            aria-label="Age: activate to sort column ascending">Acción
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    include "../config/conexion.php";
                                                    $sql = "SELECT * FROM marca ";
                                                    $stmt = $conexion->prepare($sql);
                                                    $stmt->execute();
                                                    $result = $stmt->get_result();
                                                    while ($fila = $result->fetch_assoc()) {
                                                        ?>
                                                        <tr scope="row">
                                                            <th scope="row" style="text-align: center;">
                                                                <font style="vertical-align: inherit;">
                                                                    <font style="vertical-align: inherit;">
                                                                        <?php echo $fila['idMarca']; ?>
                                                                    </font>
                                                                </font>
                                                            </th>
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
                                                                    <div class="btn-group" role="group"
                                                                        aria-label="Acciones">
                                                                        <button type="button" class="btn btn-success btn-sm"
                                                                            style=" background-color: transparent !important; border: none;"
                                                                            data-toggle="tooltip" data-placement="top"
                                                                            title="Editar"
                                                                            onclick="editarRecibo('<?php echo $encriptar($fila['idMarca']) ?>')"><img
                                                                                src="../img/sistema/editar.png" width="25"
                                                                                height="25" /></button>

                                                                        <?php
                                                                        $sentencia1 = $conexion->prepare("SELECT m.idMarca,m.nombreMarca FROM marca as m WHERE EXISTS (SELECT * FROM instrumento as i WHERE ? = i.idMarca);");
                                                                        $sentencia1->bind_param('s', $fila['idMarca']);
                                                                        $sentencia1->execute();
                                                                        $resultado1 = $sentencia1->get_result();
                                                                        if ($resultado1->fetch_assoc() == 0) {
                                                                            if (strcmp(strval($fila['estado']), "ACTIVO") == 0) { ?>
                                                                                <button type="button" id="btnBaja"
                                                                                    style=" background-color: transparent !important; border: none;"
                                                                                    data-toggle="tooltip" data-placement="top"
                                                                                    title="Inactivar" name="btnBaja"
                                                                                    class="btn btn-info btn-sm"
                                                                                    onclick="bajaMarca('<?php echo ($fila['idMarca']) ?>')"><img
                                                                                        src="../img/sistema/flecha-hacia-abajo.png"
                                                                                        width="25" height="25" /></button>
                                                                            <?php }
                                                                            if (strcmp(strval($fila['estado']), "INACTIVO") == 0) { ?><button
                                                                                    type="button" id="btnAlta"
                                                                                    style=" background-color: transparent !important; border: none;"
                                                                                    data-toggle="tooltip" data-placement="top"
                                                                                    title="Activar" name="btnAlta"
                                                                                    class="btn btn-info btn-sm"
                                                                                    onclick="altaMarca('<?php echo ($fila['idMarca']) ?>')"><img
                                                                                        src="../img/sistema/flecha-arriba.png"
                                                                                        width="25" height="25" /></button>

                                                                                <button type="button" id="btn-eliminar"
                                                                                    style=" background-color: transparent !important; border: none;"
                                                                                    data-toggle="tooltip" data-placement="top"
                                                                                    title="Eliminar" name="btn-eliminar"
                                                                                    class="btn btn-danger btn-sm"
                                                                                    onclick="confirmacionDelete1('<?php echo ($fila['idMarca']) ?>','<?php echo ($fila['nombreMarca']) ?>')"><img
                                                                                        src="../img/sistema/eliminar.png" width="25"
                                                                                        height="25" /></button>
                                                                            <?php }
                                                                        } else {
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
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function abrirEnNuevaPestana(url) {
        var nuevaPestana = window.open(url, '_blank');
        nuevaPestana.focus();
    }
</script>
<script src="../assets/JSMComplementosInstrumentos.js"></script>
<?php include("../templates/menuPie.php") ?>