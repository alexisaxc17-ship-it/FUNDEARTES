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

        if ($rowUsu['Nivel'] != '1') {
            // Si el usuario no es administrador, redirigir a una página de acceso denegado o mostrar un mensaje de error
            header("Location: index.php"); // Redirigir a una página de acceso denegado
            exit; // Asegurarse de que el script se detenga aquí
        } else {
            if ($rowUsu['Nivel'] === '1') {
                include("../templates/MenuSuperior1.php");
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




$id = isset($_REQUEST["id"]) ? str_replace(" ", "+", $_REQUEST["id"]) : '';


if (isset($_REQUEST['id']) && $baccionRol == "") {
    require "../config/conexion.php";

    $id = $desencriptar(str_replace(" ", "+", $_REQUEST["id"]));

    $sql = "SELECT * from rol WHERE idRol=?"; // SQL with parameters

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param('s', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($fila = $result->fetch_assoc()) {
        $NombreRol = $fila['NombreRol'];
        $Nivel = $fila['Nivel'];
        $estado = $fila['estado'];
    }
}
// parte de Rol



$usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : '';
$banderaRol = isset($_REQUEST["banderaRol"]) ? $_REQUEST["banderaRol"] : '';
$baccionRol = isset($_REQUEST["baccionRol"]) ? $_REQUEST["baccionRol"] : '';
$NombreRol = isset($_REQUEST["NombreRol"]) ? $_REQUEST["NombreRol"] : '';
$Nivel = isset($_REQUEST["Nivel"]) ? $_REQUEST["Nivel"] : '';
$idRol = isset($_REQUEST["idRol"]) ? str_replace(" ", "+", $_REQUEST["idRol"]) : '';

if (isset($_REQUEST['idRol']) && $baccionRol == "") {
    require "../config/conexion.php";

    $idRol = $desencriptar(str_replace(" ", "+", $_REQUEST["idRol"]));

    $sql = "SELECT * from rol WHERE idRol=?"; // SQL with parameters

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param('s', $idRol);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($fila = $result->fetch_assoc()) {

        $NombreRol = $fila['NombreRol'];
        $Nivel = $fila['Nivel'];
        $estado = $fila['estado'];
    }
}

?>


<script>
    function editarRecibo(id) {
        location.href = "registroRol.php?id=" + id;
    }

    function editarReciboRol(idRol) {
        location.href = "registroRol.php?idRol=" + idRol;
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
            <h2><img src="../img/sistema/gerente.png" width="50" height="50" /> &nbsp&nbspROL USUARIOS</h2>
        </div>
    </div>
    <div class="row">
        <div class="x_panel">
            <div class="x_title">
                <h2><img src="../img/sistema/tarjeta.png" width="50" height="50" /> &nbsp&nbspDATOS</h2>
                <div class="clearfix"></div>
            </div>
            <div class="col-md-12 col-sm-12">
                <div class="x_content">
                    <div class="col-md-4 col-sm-12" style="display: flex; justify-content: center; margin-top: 10px; ">


                    </div>
                    <div class="col-md-12 col-sm-12" style="display: flex; justify-content: center; margin-top: 10px; ">
                        <form class="col-md-4" method="POST" id="datos" name="datos" id="datos">
                            <input type="hidden" name="usu" id="usu" value="<?php echo $rowUsu['idUsuario']; ?>">
                            <input type="hidden" name="banderaRol" id="banderaRol">
                            <input type="hidden" name="baccionRol" id="baccionRol" value="<?php echo $idRol; ?>">

                            <div class="md-12" style="width: 140px;">

                                <?php

                                if ($idRol == "") { ?>
                                <?php } else { ?>
                                    <label class="form-label">Código :
                                        <?php echo $idRol; ?>
                                    </label>

                                <?php }

                                ?>




                            </div>

                            <div class="mb-12">
                                <label class="form-label">Nombre: </label>
                                <input type="text" class="form-control" id="NombreRol" name="NombreRol" required
                                    minlength="4" value="<?php echo $NombreRol; ?>">
                            </div>

                            <div class="mb-12" style='margin-top:20px;'>
                                <select class="form-control" id="Nivel" name="Nivel" value="<?php echo $Nivel; ?>">

                                    <option value="0">Seleccione nivel de acceso</option>
                                    <?php
                                    for ($i = 1; $i <= 3; $i++) {
                                        if ($i == $Nivel) {
                                            echo "<option value='" . $i . "' selected >$i</option>";
                                        } else {
                                            echo "<option value='" . $i . "' >$i</option>";
                                        }
                                    }
                                    ?>

                                </select>
                            </div>


                    </div>

                    <div class="d-grid">
                        <div class="col-md-12" style="display: flex; justify-content: center ; margin-top: 20px;">

                            <div class="form-group">

                                <button type="button" class="btn btn-success" onclick="validarRol()">
                                    <?php if (empty($idRol)) { ?> Guardar
                                    <?php } else { ?>
                                        Actualizar
                                    <?php } ?>
                                </button>

                                <button data-toggle="tooltip" data-placement="top" title="Cancelar" type="button"
                                    class="btn btn-light"
                                    onclick="document.location.href='registroRol.php';">Cancelar</button>

                            </div>
                        </div>


                    </div>
                    </form>

                </div>
                <div class="x_title">
                    <h2><img src="../img/sistema/lista.png" width="50" height="50" /> &nbsp&nbspREGISTROS</h2>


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
                                    class="table table-striped table-bordered dataTable no-footer" style="width:100%"
                                    role="grid" aria-describedby="datatable-fixed-header_info">

                                    <thead>
                                        <tr role="row">
                                            <th class="sorting_asc" tabindex="0" aria-controls="datatable" rowspan="1"
                                                colspan="1" aria-sort="ascending"
                                                aria-label="Name: activate to sort column descending">Codigo</th>
                                            <th class="sorting" tabindex="0" aria-controls="datatable" rowspan="1"
                                                colspan="1" aria-label="Position: activate to sort column ascending">
                                                Nombre</th>
                                            <th class="sorting" tabindex="0" aria-controls="datatable" rowspan="1"
                                                colspan="1" aria-label="Position: activate to sort column ascending">
                                                Nivel</th>
                                            <th class="sorting" tabindex="0" aria-controls="datatable" rowspan="1"
                                                colspan="1" aria-label="Office: activate to sort column ascending">
                                                Estado</th>
                                            <th class="sorting" tabindex="0" aria-controls="datatable" rowspan="1"
                                                colspan="1" aria-label="Age: activate to sort column ascending">Acción
                                            </th>
                                        </tr>
                                    </thead>


                                    <tbody>
                                        <?php
                                        include "../config/conexion.php";


                                        $sql = "SELECT * FROM rol ";
                                        $stmt = $conexion->prepare($sql);
                                        $stmt->execute();
                                        $result = $stmt->get_result();
                                        while ($fila = $result->fetch_assoc()) {
                                            ?>
                                            <tr scope="row">
                                                <th scope="row" style="text-align: center;">
                                                    <font style="vertical-align: inherit;">
                                                        <font style="vertical-align: inherit;">
                                                            <?php echo $fila['idRol']; ?>
                                                        </font>
                                                    </font>
                                                </th>
                                                <td style="text-align: center;">
                                                    <font style="vertical-align: inherit;">
                                                        <font style="vertical-align: inherit;">
                                                            <?php echo $fila['NombreRol']; ?>
                                                        </font>
                                                    </font>
                                                </td>
                                                <td style="text-align: center;">
                                                    <font style="vertical-align: inherit;">
                                                        <font style="vertical-align: inherit;">
                                                            <?php echo $fila['Nivel']; ?>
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
                                                                onclick="editarReciboRol('<?php echo $encriptar($fila['idRol']) ?>')"><img
                                                                    data-toggle="tooltip" data-placement="top"
                                                                    title="Editar" src="../img/sistema/editar.png"
                                                                    width="25" height="25" /></button>

                                                            <?php
                                                            $sentencia1 = $conexion->prepare("SELECT r.idRol,r.NombreRol FROM rol as r WHERE EXISTS (SELECT * FROM usuario as u WHERE ? = u.idRol);");
                                                            $sentencia1->bind_param('s', $fila['idRol']);
                                                            $sentencia1->execute();
                                                            $resultado1 = $sentencia1->get_result();


                                                            if ($resultado1->fetch_assoc() == 0) {

                                                                if (strcmp(strval($fila['estado']), "ACTIVO") == 0) { ?>
                                                                    <button type="button" id="btnBaja"
                                                                        style=" background-color: transparent !important; border: none;"
                                                                        name="btnBaja" class="btn btn-info btn-sm"
                                                                        onclick="bajaRol('<?php echo ($fila['idRol']) ?>')"><img
                                                                            data-toggle="tooltip" data-placement="top"
                                                                            title="Dar baja"
                                                                            src="../img/sistema/flecha-hacia-abajo.png" width="25"
                                                                            height="25" /></button>

                                                                <?php }
                                                                if (strcmp(strval($fila['estado']), "INACTIVO") == 0) { ?>
                                                                    <button type="button"
                                                                        style=" background-color: transparent !important; border: none;"
                                                                        id="btnBaja" name="btnBaja" class="btn btn-info btn-sm"
                                                                        onclick="altaRol('<?php echo ($fila['idRol']) ?>')"><img
                                                                            data-toggle="tooltip" data-placement="top"
                                                                            title="Dar alta" src="../img/sistema/flecha-arriba.png"
                                                                            width="25" height="25" /></button>
                                                                    <button type="button"
                                                                        style=" background-color: transparent !important; border: none;"
                                                                        id="btnBaja" name="btnBaja" class="btn btn-danger btn-sm"
                                                                        onclick="eliminarRol('<?php echo ($fila['idRol']) ?>')"><img
                                                                            data-toggle="tooltip" data-placement="top"
                                                                            title="Eliminar" src="../img/sistema/eliminar.png"
                                                                            width="25" height="25" /></button>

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


    <script src="../assets/JSRoles.js"></script>
    <?php include("../templates/menuPie.php") ?>