<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />


<?php
// verificacion de usuario logiado en el sistemas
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
    } else { ?>
        <script>
            location.href = '../controladores/salir.php';
        </script> <?php exit;
                }
            }

            date_default_timezone_set('America/El_Salvador');

            $bandera = isset($_REQUEST["bandera"]) ? $_REQUEST["bandera"] : '';
            $baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : '';
            $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : '';
                        $rol = isset($_REQUEST["rol"]) ? $_REQUEST["rol"] : '';



            // seleccion de estudiante
            $idEstudiante = isset($_REQUEST["idEstudiante"]) ? str_replace(" ", "+", $_REQUEST["idEstudiante"]) : '';
            if (isset($_REQUEST['idEstudiante'])) {

                require "../config/conexion.php";

                $idEstudiante = $desencriptar(str_replace(" ", "+", $_REQUEST["idEstudiante"]));

                $sql = "SELECT
        estudiante *, 
        CONCAT( nombresEstudiante,' ',apellidosEstudiante) as nombreCompleto,
        FROM
        estudiante
        WHERE idEstudiante=?"; // SQL with parameters

                $stmt = $conexion->prepare($sql);
                $stmt->bind_param('s', $idEstudiante);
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
        <div class="page-title">
            <div class="title_left">
                <h3>PAGO DE CUOTAS</h3>
            </div>
        </div>
        <div class="clearfix"></div>

        <div class="row">
        <input type="hidden" name="usu" id="usu" value="<?php echo $rowUsu['idUsuario']; ?>">

            <input type="hidden" name="baccion" id="baccion" value="<?php echo $id; ?>">
            <input type="hidden" name="nombreUsu" id="nombreUsu" value="<?php echo $usuario; ?>">
            <input type="hidden" name="empleado" id="empleado" value="<?php if (!$id == "") {
                                                                            echo $empleado;
                                                                        } else {
                                                                            echo $idEmpleado;
                                                                        } ?>">
            <div class="col-md-12">
                <div class="x_content">
                    <div class="col-md-12" style="display: flex; justify-content: center; align-items: center;">
                        <div class="x_panel" >
                            <div class="x_title">
                                <h2 class="col-md-4"><img src="../img/sistema/especialidad.png" width="50" height="50" /> &nbsp&nbspPERFIL DE PAGO

                                </h2>
                                <select id="miSelect" class="col-6 select2 form-control " name="miSelect" style="margin-left: 20px; margin-top: 20px; border-radius: 50px;">
                                    <option value="default" selected disabled>Seleccione Estudiante:</option>
                                    <?php
                                    include "../config/conexion.php";


                                    $sql = "SELECT estudiante.*, CONCAT( nombreEstudiante,' ',apellidoEstudiante) as nombreCompleto FROM estudiante WHERE estudiante.estado = 'ACTIVO';";
                                    $stmt = $conexion->prepare($sql);

                                    $stmt->execute();
                                    $result = $stmt->get_result();

                                    while ($fila = $result->fetch_assoc()) {
                                        if ($fila['idEstudiante'] == $rol) {
                                            echo '<option  value="' . $fila['idEstudiante'] . '" selected data-image="..' . $fila['foto'] . '">' . $fila['nombreCompleto'] . '</option>';
                                        } else {
                                            echo '<option value="' . $fila['idEstudiante'] . '"data-image="..' . $fila['foto'] . '">' . $fila['nombreCompleto'] . '</option>';
                                        }
                                    }
                                    ?>
                                </select>




                                <div class="clearfix"></div>
                            </div>
                            <?php
                            include "../config/conexion.php";

                            // Consulta para obtener el valor de la matrícula desde la tabla configuracion
                            $sqlConfiguracion = "SELECT precioMatricula,precioMensualidad FROM configuracion";
                            $resultConfiguracion = $conexion->query($sqlConfiguracion);
                            $conexion->query("START TRANSACTION");

                            if ($resultConfiguracion->num_rows > 0) {
                                $filaConfiguracion = $resultConfiguracion->fetch_assoc();
                                $valorMatricula = $filaConfiguracion['precioMatricula'];
                                $valorMensualidad = $filaConfiguracion['precioMensualidad'];
                            } else {
                                $valorMatricula = 0; // Establecer un valor predeterminado o manejar el caso sin resultados
                                $valorMensualidad = 0;
                            }

                            $conexion->close();
                            ?>
                            <span  id="valorMatricula" data-valor="<?= $valorMatricula ?>"></span>
                            <span id="valorMensualidad" data-valor="<?= $valorMensualidad ?>"></span>

                            <div class="x_content col-12" id="contenedorPagos" style="display: none;">


                            </div>

                        </div>


                    </div>






                </div>




                <!-- tabla-->


                <!-- boton de retorno-->
                <div class="clearfix"></div>


                <div class="form-group row">
                    <div class="col-md-12" style="display: flex; justify-content: center;">
                        <button type="button" class="btn btn-light" onclick="document.location.href='registroCuota.php';">Cancelar</button>
                    </div>
                    <button type="button" class="btn btn-success" data-toggle="tooltip" data-placement="top" title="Regresar a Inicio" style="position: relative; left:20px;"><img src="../img/sistema/flecha.png" width="30" height="30" onclick="document.location.href='index.php';">
                    </button>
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

                <script src="../assets/JSCuota.js"></script>
                <?php include("../templates/menuPie.php") ?>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>