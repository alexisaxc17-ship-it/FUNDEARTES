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

            $entrado = isset($_REQUEST["entrado"]) ? $_REQUEST["entrado"] : '';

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
        <div class="page-title">
            <div class="title_left">
                <h3>USUARIOS</h3>
            </div>
        </div>
        <div class="clearfix"></div>

        <div class="row">
        <input type="hidden" name="entrado" id="entrado" value="<?php echo $rowUsu['idUsuario']; ?>">

            <input type="hidden" name="baccion" id="baccion" value="<?php echo $id; ?>">
            <input type="hidden" name="nombreUsu" id="nombreUsu" value="<?php echo $usuario; ?>">
            <input type="hidden" name="empleado" id="empleado" value="<?php if (!$id == "") {
                                                                            echo $empleado;
                                                                        } else {
                                                                            echo $idEmpleado;
                                                                        } ?>">
            <div class="col-md-12 col-sm-12">

                <div class="x_panel">


                    <div class="col-md-12" style="display: flex; justify-content: center; border:none; margin-top: 30px;">
                        <div class="image view view-first" style="width: 250px; padding:14px; height:245px;  display: flex; justify-content: center; border:1px solid gray  ;  background-color: white; border-radius: 100%;">


                            <img class="img-responsive img-circle" src="..<?php if ($idEmpleado != '') {

                                                                                echo $foto;
                                                                            } else if ($id != '') {
                                                                                echo $foto;
                                                                            } else    echo "/img/sistema/maestro.png"; ?>" id="imagenPrevisualizacion" alt="Sin imagen" title="<?php if ($idEmpleado != '') {
                                                                                                                                                                                    echo $nombreCompleto;
                                                                                                                                                                                } else if ($id != '') {
                                                                                                                                                                                    echo $nombreCompleto;
                                                                                                                                                                                } else {
                                                                                                                                                                                    echo "";
                                                                                                                                                                                } ?>" style="width: 220px; display: block; height:215px; display: flex; justify-content: center; border: none;">

                        </div>
                    </div>


                    <div class="x_content" style="display: flex; justify-content: center;">

                        <form method="POST">

                            <div class="modal-body" id="cont_modal">


                                <div class="col-md-12" style="display: flex; justify-content: center; align-items: center;">
                                    <div class="x_panel">
                                        <div class="x_title">
                                            <h2 class="col-md-12"><img src="../img/sistema/intimidad.png" width="50" height="50" /> &nbsp&nbspPERFIL DE USUARIO <?php if ($idEmpleado != '') {
                                                                                                                                                                    echo $nombreCompleto;
                                                                                                                                                                } else if ($id != '') {
                                                                                                                                                                    echo $nombreCompleto;
                                                                                                                                                                } else {
                                                                                                                                                                    echo "";
                                                                                                                                                                }
                                                                                                                                                                if ($id == '') { ?> <button id="sele" name="sele" type="button" class="btn btn-success btn-sm" style="border: none; position: absolute; right: 0.5%;" data-toggle="modal" data-placement="top" title="Lista Empleados" data-target="#lista"><?php if ($idEmpleado == '') {
                                                                                                                                                                                                                                                                                                                                                                                                            echo "Seleccionar empleado";
                                                                                                                                                                                                                                                                                                                                                                                                        } else {
                                                                                                                                                                                                                                                                                                                                                                                                            echo "Cambiar Empleado";
                                                                                                                                                                                                                                                                                                                                                                                                        } ?></button><?php } ?>
                                            </h2>




                                            <div class="clearfix"></div>
                                        </div>

                                        <div class="form-group row" style="margin-left: 6%;">



                                            <div class="col-md-6 col-sm-6">
                                                <label class="col-md-12" style="margin-left:10px;">Usuario: *
                                                </label>

                                                <div class="col-md-9 col-sm-9  form-group has-feedback" style="margin-left:10px;">
                                                    <input type="text" class="form-control has-feedback-left" name="usuario" id="usuario" onkeyup="validarUsuario()" placeholder="Luciana Uribes" value="<?php if ($idEmpleado != '') {
                                                                                                                                                                                                                echo $nombreSeparado[0] . " " . $apellidoSeparado[0];
                                                                                                                                                                                                            } else if ($id != '') {
                                                                                                                                                                                                                echo $usuario;
                                                                                                                                                                                                            } else {
                                                                                                                                                                                                                echo '';
                                                                                                                                                                                                            } ?>">
                                                    <span class="fa fa-envelope form-control-feedback left" aria-hidden="true"></span>
                                                </div>
                                            </div>



                                            <div class="col-md-6 col-sm-6">
                                                <label class="col-md-12" style="margin-left:10px;">Correo Electronico *
                                                </label>

                                                <div class="col-md-9 col-sm-9  form-group has-feedback" style="margin-left:10px;">
                                                    <input type="email" readonly class="form-control has-feedback-left" name="correo" id="correo" placeholder="luciana_uribes@ues.edu.sv" value="<?php if ($idEmpleado != '') {
                                                                                                                                                                                                        echo $correo;
                                                                                                                                                                                                    } else if ($id != '') {
                                                                                                                                                                                                        echo $correo;
                                                                                                                                                                                                    } else {
                                                                                                                                                                                                        echo '';
                                                                                                                                                                                                    } ?>">
                                                    <span class="fa fa-envelope form-control-feedback left" aria-hidden="true"></span>
                                                </div>
                                            </div>




                                            <div class="col-md-6 col-sm-6">

                                                <label class="col-md-12" style="margin-left:10px;">Contraseña *
                                                </label>

                                                <div class="col-md-9 col-sm-9  form-group has-feedback" style="margin-left:10px;">

                                                    <input class="form-control has-feedback-left" autocomplete="off" type="password" id="pass" name="pass" onkeyup="checkPasswordStrength(this.value)" onblur="hideStrength()" value="<?php if ($idEmpleado != '') {
                                                                                                                                                                                                                                            echo '';
                                                                                                                                                                                                                                        } else if ($id != '') {
                                                                                                                                                                                                                                            echo $contraseña;
                                                                                                                                                                                                                                        } else {
                                                                                                                                                                                                                                            echo '';
                                                                                                                                                                                                                                        } ?>">
                                                    <span class="fa fa-envelope form-control-feedback left" aria-hidden="true"></span>

                                                    <div class="col-md-6 col-sm-6">
                                                        <div class="progress-bar" id="password-strength" style="display: none; margin-top: 5px;"></div>
                                                    </div>
                                                    <div class="col-md-6 col-sm-6">
                                                        <div id="password-strength-text" class="strength-text" style="display: none; margin-top: 5px;">Nivel de fortaleza: Muy Débil</div>

                                                    </div>

                                                </div>

                                            </div>

                                            <div class="col-md-6 col-sm-6">

                                                <label class="col-md-12" style="margin-left:10px;">Confirmar contraseña *
                                                </label>

                                                <div class="col-md-9 col-sm-9  form-group has-feedback" style="margin-left:10px;">

                                                    <input class="form-control has-feedback-left" type="password" autocomplete="off" id="passRepit" name="passRepit" onkeyup="checkPasswordMatch()" onblur="hideStrength()">
                                                    <span class="fa fa-envelope form-control-feedback left" aria-hidden="true"></span>

                                                    <div class="col-md-6 col-sm-6">
                                                        <div class="progress-bar" id="password-match" style="display: none; margin-top: 5px;"></div>
                                                    </div>
                                                    <div class="col-md-6 col-sm-6">
                                                        <div id="password-match-text" class="match-text" style="display: none; margin-top: 5px;"></div>

                                                    </div>



                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-6" style="display: flexbox; justify-content: left;justify-items: left;">
                                                <label class="col-md-12" style="margin-left:10px;">Nivel de Acceso *
                                                </label>

                                                <div class="col-md-9 col-sm-9  form-group has-feedback" style="margin-left:10px;">

                                                    <select class="form-control" id="rol" name="rol" <?php if ($id == $rowUsu['idUsuario']) { ?> disabled <?php } ?>>
                                                        <option value="0">Seleccione:</option>
                                                        <?php
                                                        include "../config/conexion.php";


                                                        $sql = "SELECT * from rol WHERE estado='ACTIVO'";
                                                        $stmt = $conexion->prepare($sql);

                                                        $stmt->execute();
                                                        $result = $stmt->get_result();

                                                        while ($fila = $result->fetch_assoc()) {
                                                            if ($fila['idRol'] == $rol) {
                                                                echo '<option  value="' . $fila['idRol'] . '" selected >' . $fila['NombreRol'] . '</option>';
                                                            } else {
                                                                echo '<option value="' . $fila['idRol'] . '">' . $fila['NombreRol'] . '</option>';
                                                            }
                                                        }
                                                        ?>
                                                    </select>


                                                </div>
                                            </div>


                                        </div>
                                    </div>
                                </div>
                            </div>



                        </form>
                    </div>



                    <!-- tabla-->


                    <!-- boton de retorno-->
                    <div class="clearfix"></div>


                    <div class="form-group row">
                        <div class="col-md-12" style="display: flex; justify-content: center;">
                            <button type="button" class="btn btn-success" data-toggle="tooltip" data-placement="top" title="Guardar" onclick="validar()"><?php if (empty($id)) { ?> Guardar <?php } else { ?>
                                    Actualizar <?php  } ?></button>
                            <button type="button" class="btn btn-light" onclick="document.location.href='registroUsuario.php';">Cancelar</button>


                        </div>
                        <button type="button" class="btn btn-success" data-toggle="tooltip" data-placement="top" title="Regresar a Inicio" style="position: relative; left:20px;"><img src="../img/sistema/flecha.png" width="30" height="30" onclick="document.location.href='index.php';">
                        </button>


                    </div>

                </div>

                <div class="x_panel">
                    <div class="x_title">
                        <h2><img src="../img/sistema/lista.png" width="50" height="50" /> &nbsp&nbspREGISTROS</h2>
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
                                                    <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Age: activate to sort column ascending">Rol</th>
                                                    <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Age: activate to sort column ascending">Estado</th>
                                                    <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Age: activate to sort column ascending">Acción</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                include "../config/conexion.php";


                                                $sql = "SELECT
                                                CONCAT( nombresEmpleado,' ',apellidosEmpleado ) AS nombreCompleto, 
                                                usuario.*, 
                                                rol.NombreRol
                                            FROM
                                                usuario
                                                INNER JOIN
                                                empleado
                                                ON 
                                                    usuario.idEmpleado = empleado.idEmpleado
                                                INNER JOIN
                                                rol
                                                ON 
                                                    usuario.idRol = rol.idRol";
                                                $stmt = $conexion->prepare($sql);
                                                $stmt->execute();
                                                $result = $stmt->get_result();
                                                while ($fila = $result->fetch_assoc()) {
                                                ?>
                                                    <tr scope="row" style="text-align: center; margin-top: 10px;">
                                                        <th scope="row" style="text-align: center; margin-top: 10px;">
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;"><?php echo $fila['idUsuario']; ?></font>
                                                            </font>
                                                        </th>
                                                        <td style="text-align: center;">
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;"><?php echo $fila['usuario']; ?></font>
                                                            </font>
                                                        </td>
                                                        <td style="text-align: center;">
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;"><?php echo $fila['correo']; ?></font>
                                                            </font>
                                                        </td>
                                                        <td style="text-align: center;">
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;"><?php echo $fila['NombreRol']; ?></font>
                                                            </font>
                                                        </td>
                                                        <td style="text-align: center;">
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

                                                                    <button type="button" class="btn btn-success btn-sm" style=" background-color: transparent !important; border: none;" data-toggle="tooltip" data-placement="top" title="Editar" onclick="editarRecibo('<?php echo $encriptar($fila['idUsuario']) ?>')"><img src="../img/sistema/editar.png" width="25" height="25" /></button>


                                                                    <?php
                                                                    $sentencia1 = $conexion->prepare("SELECT
                                                            usu.idUsuario, 
                                                            usu.idEmpleado,
                                                            usu.estado
                                                            FROM
                                                            usuario AS usu
                                                            WHERE EXISTS (SELECT * FROM adquisicion as re WHERE ? = re.idUsuario) or EXISTS (SELECT * FROM mensualidad as re WHERE ? = re.bitacora)
                                                             or EXISTS (SELECT * FROM prestamoinstrumento as re WHERE ? = re.bitacora)");
                                                                    $sentencia1->bind_param('sss', $fila['idUsuario'], $fila['idUsuario'], $fila['idUsuario']);
                                                                    $sentencia1->execute();
                                                                    $resultado1 = $sentencia1->get_result();


                                                                    if ($resultado1->fetch_assoc() == 0 && $fila['idUsuario'] != $rowUsu['idUsuario']) {

                                                                        if (strcmp(strval($fila['estado']), "ACTIVO") == 0) { ?>
                                                                            <button type="button" id="btnBaja" style=" background-color: transparent !important; border: none;" data-toggle="tooltip" data-placement="top" title="Inactivar" name="btnBaja" class="btn btn-info btn-sm" onclick="bajaEstado('<?php echo ($fila['idUsuario']) ?>')"><img src="../img/sistema/flecha-hacia-abajo.png" width="25" height="25" /></button>

                                                                        <?php  }
                                                                        if (strcmp(strval($fila['estado']), "INACTIVO") == 0) { ?>

                                                                            <button type="button" id="btnAlta" style=" background-color: transparent !important; border: none;" data-toggle="tooltip" data-placement="top" title="Activar" name="btnAlta" class="btn btn-info btn-sm" onclick="altaEstado('<?php echo ($fila['idUsuario']) ?>')"><img src="../img/sistema/flecha-arriba.png" width="25" height="25" /></button>
                                                                            <button type="button" id="btnEliminar" style=" background-color: transparent !important; border: none;" data-toggle="tooltip" data-placement="top" title="Eliminar" name="btnEliminar" class="btn btn-danger btn-sm" onclick="confirmacionDelete('<?php echo ($fila['idUsuario']) ?>','<?php echo ($fila['usuario']) ?>')"><img src="../img/sistema/eliminar.png" width="25" height="25" /></button>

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

                    <?php include("../Modals/modalListaEmpleados.php") ?>



                </div>


                <div class="x_panel" >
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

                <script src="../assets/JSUsuario.js"></script>
                <?php include("../templates/menuPie.php") ?>