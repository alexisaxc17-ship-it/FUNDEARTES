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



$usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : '';
$banderaAula = isset($_REQUEST["banderaAula"]) ? $_REQUEST["banderaAula"] : '';
$baccionAula = isset($_REQUEST["baccionAula"]) ? $_REQUEST["baccionAula"] : '';
$nombreAula = isset($_REQUEST["nombreAula"]) ? $_REQUEST["nombreAula"] : '';
$capacidadAula = isset($_REQUEST["capacidadAula"]) ? $_REQUEST["capacidadAula"] : '';

$idAula = isset($_REQUEST["idAula"]) ? str_replace(" ", "+", $_REQUEST["idAula"]) : '';
if (isset($_REQUEST['idAula']) && $baccionAula == "") {
    require "../config/conexion.php";

    $idAula = $desencriptar(str_replace(" ", "+", $_REQUEST["idAula"]));

    $sql = "SELECT * from aula WHERE idAula=?"; // SQL with parameters

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param('s', $idAula);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($fila = $result->fetch_assoc()) {

        $nombreAula = $fila['nombreAula'];
        $capacidadAula = $fila['Capacidad'];
        $estado = $fila['estado'];
    }
}

?>


<script>
    function editarRecibo(id) {
        location.href = "registroAula.php?id=" + id;
    }

    function editarReciboAula(idAula) {
        location.href = "registroAula.php?idAula=" + idAula;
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
            <h2><img src="../img/sistema/aula.png" width="50" height="50" /> &nbsp&nbspAULAS</h2>
        </div>
    </div>
    <div class="row">
        <div class="x_panel">
            <div class="col-md-12 col-sm-12" style="display: flex; justify-content: center; margin-top: 10px; ">
                <div class="x_content">
                    <div class="col-md-4 col-sm-12" style="display: flex; justify-content: center; margin-top: 10px; ">


                    </div>
                    <div class="col-md-12 col-sm-12" style="display: flex; justify-content: center; margin-top: 10px; ">
                        <form class="col-md-4" method="POST" id="datos" name="datos" id="datos">

                            <input type="hidden" name="usu" id="usu" value="<?php echo $rowUsu['idUsuario']; ?>">
                            <input type="hidden" name="banderaAula" id="banderaAula">
                            <input type="hidden" name="baccionAula" id="baccionAula" value="<?php echo $idAula; ?>">



                            <div class="md-12">

                                <?php

                                if ($idAula == "") { ?>
                                <?php } else { ?>
                                    <label class="form-label" style="color: black;">Código :
                                        <?php echo $idAula; ?>
                                    </label>
                                <?php }

                                ?>

                            </div>

                            <div class="mb-12">
                                <label class="form-label">Nombre: </label>
                                <input type="text" class="form-control" id="nombreAula" name="nombreAula" required
                                    minlength="3" value="<?php echo $nombreAula; ?>">
                            </div>

                            <div class="mb-12">
                                <label class="form-label" style=" margin-top: 20px;">Capacidad: </label>
                                <select class="form-control" id="capacidadAula" name="capacidadAula"
                                    value="<?php echo $capacidadAula; ?>">

                                    <option value="0">Seleccionar capacidad de asignatura</option>
                                    <?php
                                    for ($i = 1; $i <= 2; $i++) {
                                        if ($i == $capacidadAula) {
                                            echo "<option value='" . $i . "' selected >$i</option>";
                                        } else {
                                            echo "<option value='" . $i . "' >$i</option>";
                                        }
                                    }
                                    ?>

                                </select>
                            </div>

                            <div class="d-grid">
                                <div class="col-md-12" style="display: flex; justify-content: center;">

                                    <div class="form-group" style="margin-top: 20px;">
                                        <button type="button" class="btn btn-success" onclick="validarAula()">
                                            <?php if (empty($idAula)) { ?> Guardar
                                            <?php } else { ?>
                                                Actualizar
                                            <?php } ?>
                                        </button>

                                        <button data-toggle="tooltip" data-placement="top" title="Cancelar"
                                            type="button" class="btn btn-light"
                                            onclick="document.location.href='registroAula.php';">Cancelar</button>

                                    </div>
                                </div>


                            </div>
                        </form>

                    </div>

                    <div class="x_title">
                        <h2><img src="../img/sistema/lista.png" width="50" height="50" /> &nbsp&nbspREGISTROS</h2>
                        <ul class="nav navbar-right panel_toolbox">
                            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                            </li>

                        </ul>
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
                                        style="width:100%" role="grid" aria-describedby="datatable-fixed-header_info">

                                        <thead>
                                            <tr role="row">
                                                <th style='text-align: center;' class="sorting_asc" tabindex="0"
                                                    aria-controls="datatable" rowspan="1" colspan="1"
                                                    aria-sort="ascending"
                                                    aria-label="Name: activate to sort column descending">Código</th>
                                                <th style='text-align: center;' class="sorting" tabindex="0"
                                                    aria-controls="datatable" rowspan="1" colspan="1"
                                                    aria-label="Position: activate to sort column ascending">Aula</th>
                                                <th style='text-align: center;' class="sorting" tabindex="0"
                                                    aria-controls="datatable" rowspan="1" colspan="1"
                                                    aria-label="Position: activate to sort column ascending">Capacidad
                                                    de asignatura</th>
                                                <th style='text-align: center;' class="sorting" tabindex="0"
                                                    aria-controls="datatable" rowspan="1" colspan="1"
                                                    aria-label="Office: activate to sort column ascending">Estado</th>
                                                <th style='text-align: center;' class="sorting" tabindex="0"
                                                    aria-controls="datatable" rowspan="1" colspan="1"
                                                    aria-label="Age: activate to sort column ascending">Acción</th>
                                            </tr>
                                        </thead>


                                        <tbody>
                                            <?php
                                            include "../config/conexion.php";


                                            $sql = "SELECT * FROM aula ";
                                            $stmt = $conexion->prepare($sql);
                                            $stmt->execute();
                                            $result = $stmt->get_result();
                                            while ($fila = $result->fetch_assoc()) {
                                                ?>
                                                <tr scope="row">
                                                    <th scope="row" style="text-align: center;">
                                                        <font style="vertical-align: inherit;">
                                                            <font style="vertical-align: inherit;">
                                                                <?php echo $fila['idAula']; ?>
                                                            </font>
                                                        </font>
                                                    </th>
                                                    <td style="text-align: center;">
                                                        <font style="vertical-align: inherit;">
                                                            <font style="vertical-align: inherit;">
                                                                <?php echo $fila['nombreAula']; ?>
                                                            </font>
                                                        </font>
                                                    </td>
                                                    <td style="text-align: center;">
                                                        <font style="vertical-align: inherit;">
                                                            <font style="vertical-align: inherit;">
                                                                <?php echo $fila['Capacidad']; ?>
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

                                                                <button type="button"
                                                                    style=" background-color: transparent !important; border: none;"
                                                                    class="btn btn-success btn-sm"
                                                                    onclick="editarReciboAula('<?php echo $encriptar($fila['idAula']) ?>')"><img
                                                                        data-toggle="tooltip" data-placement="top"
                                                                        title="Editar" src="../img/sistema/editar.png"
                                                                        width="25" height="25" /></button>
                                                                <?php

                                                                $sentencia1 = $conexion->prepare("SELECT a.idAula,a.nombreAula,a.Capacidad FROM aula as a WHERE EXISTS (SELECT * FROM horarios as h WHERE ? = h.idAula);");
                                                                $sentencia1->bind_param('s', $fila['idAula']);
                                                                $sentencia1->execute();
                                                                $resultado1 = $sentencia1->get_result();


                                                                if ($resultado1->fetch_assoc() == 0) {

                                                                    if (strcmp(strval($fila['estado']), "ACTIVO") == 0) { ?>
                                                                        <button type="button" id="btnBaja"
                                                                            style=" background-color: transparent !important; border: none;"
                                                                            name="btnBaja" class="btn btn-info btn-sm"
                                                                            onclick="bajaAula('<?php echo ($fila['idAula']) ?>')"><img
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Dar baja"
                                                                                src="../img/sistema/flecha-hacia-abajo.png"
                                                                                width="25" height="25" /></button>

                                                                    <?php }
                                                                    if (strcmp(strval($fila['estado']), "INACTIVO") == 0) { ?>
                                                                        <button type="button" id="btn-eliminar"
                                                                            style=" background-color: transparent !important; border: none;"
                                                                            data-toggle="tooltip" data-placement="top"
                                                                            title="Eliminar" name="btn-eliminar"
                                                                            class="btn btn-danger btn-sm"
                                                                            onclick="confirmacionDelete('<?php echo ($fila['idAula']) ?>','<?php echo ($fila['nombreAula']) ?>')"><img
                                                                                src="../img/sistema/eliminar.png" width="25"
                                                                                height="25"   /></button>
                                                                        <button type="button" id="btnBaja"
                                                                            style=" background-color: transparent !important; border: none;"
                                                                            name="btnBaja" class="btn btn-info btn-sm"
                                                                            onclick="altaAula('<?php echo ($fila['idAula']) ?>')"><img
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Dar alta"
                                                                                src="../img/sistema/flecha-arriba.png" width="25"
                                                                                height="25" /></button>

                                                                    <?php }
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

        <script src="../assets/JSAulas.js"></script>
        <?php include("../templates/menuPie.php") ?>