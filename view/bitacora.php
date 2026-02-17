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
        </script> <?php exit;
                }
            }

            date_default_timezone_set('America/El_Salvador');



            $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : '';
            $banderaAsignatura = isset($_REQUEST["banderaAsignatura"]) ? $_REQUEST["banderaAsignatura"] : '';
            $baccionAsignatura = isset($_REQUEST["baccionAsignatura"]) ? $_REQUEST["baccionAsignatura"] : '';
            $nombreAsignatura = isset($_REQUEST["nombreAsignatura"]) ? $_REQUEST["nombreAsignatura"] : '';

            $idAsignatura = isset($_REQUEST["idAsignatura"]) ? str_replace(" ", "+", $_REQUEST["idAsignatura"]) : '';
            if (isset($_REQUEST['idAsignatura']) && $baccionAsignatura == "") {
                require "../config/conexion.php";

                $idAsignatura = $desencriptar(str_replace(" ", "+", $_REQUEST["idAsignatura"]));

                $sql = "SELECT * from asignatura WHERE idAsignatura=?"; // SQL with parameters

                $stmt = $conexion->prepare($sql);
                $stmt->bind_param('s', $idAsignatura);
                $stmt->execute();
                $result = $stmt->get_result();
                while ($fila = $result->fetch_assoc()) {

                    $nombreAsignatura = $fila['nombreAsignatura'];
                    $estado = $fila['estado'];
                }
            }

                    ?>


<script>
    function editarRecibo(id) {
        location.href = "registroAsignatura.php?id=" + id;
    }

    function editarReciboAsignatura(idAsignatura) {
        location.href = "registroAsignatura.php?idAsignatura=" + idAsignatura;
    }

    function mostrarMensaje(titulo, texto, tipo, pagina, tiempo) {
        Swal.fire(titulo, texto, tipo);
        if (tipo != "error") //success, error, info
            setTimeout("location.href='" + pagina + "'", tiempo);
    }
</script>
<div class="right_col" role="main">
    <div class="row">
        <div class="col-md-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2><img src="../img/sistema/lista.png" width="50" height="50" /> &nbsp;&nbsp;REGISTROS BITACORA</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <div class="card-box table-responsive">

                        <!--  <div id="datatable_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap no-footer">-->
                        <div id="datatable-fixed-header_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap no-footer">
                            <div class="row">
                                <div class="col-sm-12">
                                    <!--  <table id="datatable" style="background-color:#fff; " class="table table-striped table-bordered dataTable no-footer" style="width: 100%;" role="grid" aria-describedby="datatable_info">-->
                                    <table id="datatable-fixed-header" style="background-color:#fff; " class="table table-striped table-bordered dataTable no-footer" style="width:100%" role="grid" aria-describedby="datatable-fixed-header_info">

                                        <thead>
                                            <tr role="row">

                                                <th style='text-align: center;' class="sorting_asc" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-sort="ascending" aria-label="Name: activate to sort column descending">Usuario ID</th>
                                                <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Position: activate to sort column ascending">Moviminento</th>
                                                <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Office: activate to sort column ascending">registro afectado</th>
                                                <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Age: activate to sort column ascending">Valor Anterior</th>
                                                <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Office: activate to sort column ascending">Valor Nuevo</th>
                                                <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Office: activate to sort column ascending">Fecha</th>
                                            </tr>
                                        </thead>


                                        <tbody>
                                            <?php
                                            include "../config/conexion.php";


                                            $sql = "SELECT * from bitacora";
                                            $stmt = $conexion->prepare($sql);
                                            $stmt->execute();
                                            $result = $stmt->get_result();
                                            while ($fila = $result->fetch_assoc()) {
                                            ?>
                                                  <tr scope="row">
                            <td style="text-align: center; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?php echo $fila['usuario_id']; ?></td>
                            <td style="text-align: center; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?php echo $fila['accion']; ?></td>
                            <td style="text-align: center; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?php echo $fila['tabla_afectada']; ?></td>
                            <td style="text-align: center; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?php echo $fila['valor_anterior']; ?></td>
                            <td style="text-align: center; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?php echo $fila['valor_nuevo']; ?></td>
                            <td style="text-align: center; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?php echo $fila['fecha']; ?></td>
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

    <?php include("../templates/menuPie.php") ?>
</div>