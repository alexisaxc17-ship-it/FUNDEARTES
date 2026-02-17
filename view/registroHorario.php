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

          // campos para el editar
          $usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : '';
          $bandera = isset($_REQUEST["bandera"]) ? $_REQUEST["bandera"] : '';
          $baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : '';
          $diaHorario = isset($_REQUEST["diaHorario"]) ? $_REQUEST["diaHorario"] : '';
          $horaInicio = isset($_REQUEST["horaInicio"]) ? $_REQUEST["horaInicio"] : '';
          $horaFin = isset($_REQUEST["horaFin"]) ? $_REQUEST["horaFin"] : '';
          $idAsignatura = isset($_REQUEST["idAsignatura"]) ? $_REQUEST["idAsignatura"] : '';
          $idAula = isset($_REQUEST["idAula"]) ? $_REQUEST["idAula"] : '';
          $idEmpleado = isset($_REQUEST["idEmpleado"]) ? $_REQUEST["idEmpleado"] : '';

          //buscar
          $idHorario = isset($_REQUEST["id"]) ? str_replace(" ", "+", $_REQUEST["id"]) : '';

          if (isset($_REQUEST['id']) && $baccion == "") {
            require "../config/conexion.php";

            $idHorario = $desencriptar(str_replace(" ", "+", $_REQUEST["id"]));

            $sql = "SELECT * from horarios WHERE idHorario=?"; // SQL with parameters

            $stmt = $conexion->prepare($sql);
            $stmt->bind_param('s', $idHorario);
            $stmt->execute();
            $result = $stmt->get_result();
            while ($fila = $result->fetch_assoc()) {

              $diaHorario = $fila['dia'];
              $horaInicio = $fila['horaInicio'];
              $horaFin = $fila['horaFin'];
              $idAsignatura = $fila['idAsisgnatura'];
              $idAula = $fila['idAula'];
              $idEmpleado = $fila['idEmpleado'];
              $estado = $fila['estado'];
            }
          }
              ?>

<script>
  function editarRecibo(idHorario) {
    location.href = "registroHorario.php?id=" + idHorario;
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
        <h3>Horario</h3>
      </div>
    </div>
    <div class="clearfix"></div>

    <div class="row">
      <div class="col-md-12 col-sm-12">

        <div class="x_panel">
          <div class="x_title">
            <h2><img src="../img/sistema/reporte.png" width="50" height="50" /> &nbsp&nbspDatos del horario</h2>

            <div class="clearfix"></div>
          </div>
          <div class="x_content">
            <form class="forms-sample" id="datosGenerales" name="datosGenerales" method="POST">
            <input type="hidden" name="usu" id="usu" value="<?php echo $rowUsu['idUsuario']; ?>">
              <input type="hidden" name="bandera" id="bandera">
              <input type="hidden" name="baccion" id="baccion" value="<?php echo $idHorario; ?>">



              <div class="col-md-5 col-sm-5">

                <label class="control-label col-md-4" for="diaHorario">Días a dar clases<span class="required">*</span>
                </label>


                <div class="col-md-7 col-sm-7  form-group has-feedback">
                  <select class="form-control" name="diaHorario" id="diaHorario">
                    <option value="0">Seleccione:</option>
                    <option value="LUNES" <?php echo $diaHorario == 'LUNES' ? 'selected' : ' ' ?>>LUNES</option>
                    <option value="MARTES" <?php echo $diaHorario == 'MARTES' ? 'selected' : ' ' ?>>MARTES</option>
                    <option value="MIERCOLES" <?php echo $diaHorario == 'MIERCOLES' ? 'selected' : ' ' ?>>MIERCOLES</option>
                    <option value="JUEVES" <?php echo $diaHorario == 'JUEVES' ? 'selected' : ' ' ?>>JUEVES</option>
                    <option value="VIERNES" <?php echo $diaHorario == 'VIERNES' ? 'selected' : ' ' ?>>VIERNES</option>
                    <option value="SABADO" <?php echo $diaHorario == 'SABADO' ? 'selected' : ' ' ?>>SABADO</option>
                    <option value="DOMINGO" <?php echo $diaHorario == 'DOMINGO' ? 'selected' : ' ' ?>>DOMINGO</option>
                  

                  </select>
                </div>
              </div>

              <div class="col-md-5 col-sm-5">

                <label class="control-label col-md-4" for="horaInicio">Hora inicio<span class="required">*</span>
                </label>

                <div class="col-md-7 col-sm-7  form-group has-feedback">
                  <input type="time" class="form-control has-feedback-left" name="horaInicio" id="horaInicio" placeholder="Hora inicio" value="<?php echo $horaInicio; ?>">
                  <span class="fa fa-check form-control-feedback left" aria-hidden="true"></span>
                </div>
              </div>

              <div class="col-md-5 col-sm-5">

                <label class="control-label col-md-4" for="horaFin">Hora Fin<span class="required">*</span>
                </label>

                <div class="col-md-7 col-sm-7  form-group has-feedback">
                  <input type="time" class="form-control has-feedback-left" name="horaFin" id="horaFin" placeholder="Hora fin" value="<?php echo $horaFin; ?>">
                  <span class="fa fa-check form-control-feedback left" aria-hidden="true"></span>
                </div>
              </div>


              <div class="col-md-5 col-sm-5">

                <label class="control-label col-md-4" for="nombreInstruemento">Seleccione Asignatura<span class="required">*</span>
                </label>

                <div class="col-md-7 col-sm-7  form-group has-feedback">
                  <select class="form-control" id="idAsignatura" name="idAsignatura">
                    <option value="0">Seleccione:</option>
                    <?php
                    include "../config/conexion.php";


                    $sql = "SELECT * from asignatura WHERE estado='ACTIVO'";
                    $stmt = $conexion->prepare($sql);

                    $stmt->execute();
                    $result = $stmt->get_result();

                    while ($fila = $result->fetch_assoc()) {
                      if ($fila['idAsignatura'] == $idAsignatura) {
                        echo '<option  value="' . $fila['idAsignatura'] . '" selected >' . $fila['nombreAsignatura'] . '</option>';
                      } else {
                        echo '<option value="' . $fila['idAsignatura'] . '">' . $fila['nombreAsignatura'] . '</option>';
                      }
                    }
                    ?>
                  </select>
                </div>

              </div>



              <div class="col-md-5 col-sm-5">

                <label class="control-label col-md-4" for="nombreInstruemento">Seleccione la aula<span class="required">*</span>
                </label>

                <div class="col-md-7 col-sm-7  form-group has-feedback">
                  <select class="form-control col-md-12" id="idAula" name="idAula">
                    <option value="0">Seleccione:</option>
                    <?php
                    include "../config/conexion.php";


                    $sql = "SELECT * from aula WHERE estado='ACTIVO'";
                    $stmt = $conexion->prepare($sql);

                    $stmt->execute();
                    $result = $stmt->get_result();

                    while ($fila = $result->fetch_assoc()) {
                      if ($fila['idAula'] == $idAula) {
                        echo '<option  value="' . $fila['idAula'] . '" selected >' . $fila['nombreAula'] . '</option>';
                      } else {
                        echo '<option value="' . $fila['idAula'] . '">' . $fila['nombreAula'] . '</option>';
                      }
                    }
                    ?>
                  </select>
                </div>
              </div>



              <div class="col-md-5 col-sm-5">

                <label class="control-label col-md-4" for="nombreInstruemento">Seleccione el empleado<span class="required">*</span>
                </label>

                <div class="col-md-7 col-sm-7  form-group has-feedback">
                  <select class="form-control col-md-12" id="idEmpleado" id="buscador" name="idEmpleado">
                    <option value="0">Seleccione:</option>
                    <?php

                    include "../config/conexion.php";
                    $sql = "SELECT *
                    FROM empleado
                    WHERE idCargo = (SELECT idCargo FROM cargo WHERE nombreCargo = 'DOCENTE')";
                    $stmt = $conexion->prepare($sql);

                    $stmt->execute();
                    $result = $stmt->get_result();

                    while ($fila = $result->fetch_assoc()) {
                      if ($fila['idEmpleado'] == $idEmpleado) {
                        echo '<option  value="' . $fila['idEmpleado'] . '" selected >' . $fila['nombresEmpleado'] . '</option>';
                      } else {
                        echo '<option value="' . $fila['idEmpleado'] . '">' . $fila['nombresEmpleado'] . '</option>';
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


                <div class="col-md-12" style="display: flex; justify-content: center;">
                  <button type="button" class="btn btn-success" onclick="validarHorarios()"><?php if (empty($idHorario)) { ?> Guardar <?php } else { ?>
                      Actualizar <?php  } ?></button>
                  <button type="button" class="btn btn-light" onclick="document.location.href='registroHorario.php';">Cancelar</button>


                </div>

              </div>
            </form>
          </div>
        </div>





        <!-- tabla-->

        <div class="x_panel">
          <div class="x_title">
            <h2><img src="../img/sistema/lista.png" width="50" height="50" /> &nbsp&nbspRegistros de horarios</h2>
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
                          <th style='text-align: center;' class="sorting_asc" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-sort="ascending" aria-label="Name: activate to sort column descending">Id</th>
                          <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Position: activate to sort column ascending">Días</th>
                          <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Email: activate to sort column ascending">Hora de inicio</th>
                          <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Age: activate to sort column ascending">Hora final</th>
                          <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Age: activate to sort column ascending">Asignatura</th>
                          <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Age: activate to sort column ascending">Estado</th>
                          <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Age: activate to sort column ascending">Aula</th>
                          <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Age: activate to sort column ascending">Empleado</th>
                          <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Age: activate to sort column ascending">Acción</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        include "../config/conexion.php";
                        $sql = "SELECT
                        horarios.idHorario as idHorario,
                        horarios.dia as dia, 
                        horarios.horaInicio as horaInicio,
                        horarios.horaFin as horaFin,
                        asignatura.nombreAsignatura as nombreAsignatura,
                        horarios.estado as estado, 
                        aula.nombreAula as nombreAula, 
                        empleado.nombresEmpleado as nombresEmpleado
          
                    FROM
                        asignatura
                        INNER JOIN
                        horarios
                        ON 
                            asignatura.idAsignatura = horarios.idAsisgnatura
                        INNER JOIN
                        aula
                        ON 
                            horarios.idAula = aula.idAula
                            INNER JOIN
                        empleado
                        ON 
                            horarios.idEmpleado = empleado.idEmpleado";


                        $stmt = $conexion->prepare($sql);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        while ($fila = $result->fetch_assoc()) {
                        ?>
                          <tr scope="row">
                            <th scope="row" style="text-align: center;">
                              <font style="vertical-align: inherit;">
                                <font style="vertical-align: inherit;"><?php echo $fila['idHorario']; ?></font>
                              </font>
                            </th>
                            <td style="text-align: center;">
                              <font style="vertical-align: inherit;">
                                <font style="vertical-align: inherit;"><?php echo $fila['dia']; ?></font>
                              </font>
                            </td>
                            <td style="text-align: center;">
                              <font style="vertical-align: inherit;">
                                <font style="vertical-align: inherit;"><?php echo $fila['horaInicio']; ?></font>
                              </font>
                            </td>
                            <td style="text-align: center;">
                              <font style="vertical-align: inherit;">
                                <font style="vertical-align: inherit;"><?php echo $fila['horaFin']; ?></font>
                              </font>
                            </td>
                            <td style="text-align: center;">
                              <font style="vertical-align: inherit;">
                                <font style="vertical-align: inherit;"><?php echo $fila['nombreAsignatura']; ?></font>
                              </font>
                            </td>
                            <td style="text-align: center;">
                              <font style="vertical-align: inherit;">
                                <font style="vertical-align: inherit;"><?php echo $fila['estado']; ?></font>
                              </font>
                            </td>
                            <td style="text-align: center;">
                              <font style="vertical-align: inherit;">
                                <font style="vertical-align: inherit;"><?php echo $fila['nombreAula']; ?></font>
                              </font>
                            </td>
                            <td style="text-align: center;">
                              <font style="vertical-align: inherit;">
                                <font style="vertical-align: inherit;"><?php echo $fila['nombresEmpleado']; ?></font>
                              </font>
                            </td>

                            <td style="text-align: center;">
                              <?php


                              if (strcmp(strval($fila['estado']), "ACTIVO") == 0) { ?>
                                <button type="button" id="btnBaja" style=" background-color: transparent !important; border: none;" data-toggle="tooltip" data-placement="top" title="Inactivar" name="btnBaja" class="btn btn-info btn-sm" onclick="bajaHorario('<?php echo ($fila['idHorario']) ?>')"><img src="../img/sistema/flecha-hacia-abajo.png" width="25" height="25" /></button>

                              <?php  }
                              if (strcmp(strval($fila['estado']), "INACTIVO") == 0) { ?>
                                <button type="button" id="btn-eliminar" style=" background-color: transparent !important; border: none;" data-toggle="tooltip" data-placement="top" title="Eliminar" name="btn-eliminar" class="btn btn-danger btn-sm" onclick="confirmacionDelete('<?php echo ($fila['idHorario']) ?>','<?php echo ($fila['dia']) ?>')"><img src="../img/sistema/eliminar.png" width="25" height="25" /></button>
                                <button type="button" id="btnAlta" style=" background-color: transparent !important; border: none;" data-toggle="tooltip" data-placement="top" title="Activar" name="btnAlta" class="btn btn-info btn-sm" onclick="altaHorario('<?php echo ($fila['idHorario']) ?>')"><img src="../img/sistema/flecha-arriba.png" width="25" height="25" /></button>


                              <?php }
                              ?>

                              <button type="button" class="btn btn-success btn-sm" style=" background-color: transparent !important; border: none;" data-toggle="tooltip" data-placement="top" title="Editar" onclick="editarRecibo('<?php echo $encriptar($fila['idHorario']) ?>')"><img src="../img/sistema/editar.png" width="25" height="25" /></button>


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



      <script src="../assets/JSHorarios.js"></script>
      <?php include("../templates/menuPie.php") ?>