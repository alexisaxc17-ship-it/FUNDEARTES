<!DOCTYPE html>
<html lang="es">



<script>
    function abrirEnNuevaPestana(url) {
        var nuevaPestana = window.open(url, '_blank');
        nuevaPestana.focus();
    }
</script>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="../img/sistema/letra-f.png" type="image/png" />


    <title>FUNDEARTES</title>

    <!-- Bootstrap -->
    <link href="../vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
    <!-- Font Awesome -->
    <link href="../vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <!-- NProgress -->
    <link href="../vendors/nprogress/nprogress.css" rel="stylesheet">
    <!-- iCheck -->
    <link href="../vendors/iCheck/skins/flat/green.css" rel="stylesheet">

    <!-- bootstrap-progressbar -->
    <link href="../vendors/bootstrap-progressbar/css/bootstrap-progressbar-3.3.4.min.css" rel="stylesheet">
    <!-- JQVMap -->
    <link href="../vendors/jqvmap/dist/jqvmap.min.css" rel="stylesheet" />
    <!-- bootstrap-daterangepicker -->
    <link href="../vendors/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">

    <!-- Custom Theme Style -->
    <link href="../build/css/custom.min.css" rel="stylesheet">
    <!--ESTILO SweetAlert -->
    <link href="../vendors/datatables.net-bs/css/dataTables.bootstrap.min.css" rel="stylesheet">
    <link href="../vendors/datatables.net-buttons-bs/css/buttons.bootstrap.min.css" rel="stylesheet">
    <link href="../vendors/datatables.net-fixedheader-bs/css/fixedHeader.bootstrap.min.css" rel="stylesheet">
    <link href="../vendors/datatables.net-responsive-bs/css/responsive.bootstrap.min.css" rel="stylesheet">
    <link href="../vendors/datatables.net-scroller-bs/css/scroller.bootstrap.min.css" rel="stylesheet">
    <link href="../vendors/switchery/dist/switchery.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <script src="../assets/plugins/SweetAlert/dist/sweetalert2.all.min.js"></script>


</head>

<body class="nav-md footer_fixed">
    <div class="container body">
        <div class="main_container ">
            <div class="col-md-3 left_col ">
                <div class="left_col scroll-view">
                    <div class="navbar nav_title" style="border: 0;">
                        <a href="index.php" class="site_title"> <img src="../img/sistema/funde.png" alt="..."
                                width="100%" height="100%">
                            <span></span></a>

                    </div>

                    <div class="clearfix"></div>

                    <!-- menu de la imagen -->
                    <div class="col-md-12"
                        style="display: flex; justify-content: center; border:none; margin-top: 30px;">
                        <div class="col-md-12 profile clearfix"
                            style="background-color: rgba(255, 255, 255,0.3); border-radius: 10px; margin: 10px; margin-top:10px ;">

                            <div class="col-md-4 image view view-first"
                                style="width: 60px; padding:4px; height:60px;  display: flex; justify-content: left; border:1px solid gray  ;  background-color: #a8f0e6a2; margin-top: 10px; border-radius: 100%;">
                                <div class="profile_pic">
                                    <img class="img-responsive img-circle" src="..<?php echo $rowUsu['foto'] ?>"
                                        id="perfil"
                                        style="width: 50px; display: block; height:50px; display: flex; justify-content: center; border: none;">
                                </div>

                            </div>
                            <div class="col-md-8" style="margin-left: 0px; margin-bottom: 20px ;">
                                <span class="col-md-12" style="margin-top: 20px;">
                                    <?php echo $rowUsu['usuario'] ?>
                                </span>

                            </div>
                        </div>
                    </div>
                    <!-- menu de la imagen fin -->


                    <br />

                    <!-- menu derecho -->
                    <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
                        <div class="menu_section">
                            <h3>REGISTROS</h3>
                            <ul class="nav side-menu">
                                <li
                                    style="background-color: rgba(255, 255, 255,0.3); border-radius: 10px; margin: 10px; margin-top:10px ;">
                                    <a><img src="../img/sistema/estudiante.png" width="50" height="50" />ESTUDIANTES
                                        <span class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu">
                                        <li><a href="registroEstudiante.php">Registro Estudiantes</a></li>
                                    </ul>
                                </li>

                                <li
                                    style="background-color: rgba(255, 255, 255,0.3); border-radius: 10px; margin: 10px; margin-top:10px ;">
                                    <a><img src="../img/sistema/empleado.png" width="50" height="50" />EMPLEADOS <span
                                            class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu">
                                        <li><a href="registroEmpleado.php">Registros de empleados</a></li>
                                        <li><a href="registroEspecialidad.php">Registros de especialidad</a></li>
                                        <li><a href="registroCargo.php">Registros de cargo</a></li>

                                    </ul>
                                </li>

                                <li
                                    style="background-color: rgba(255, 255, 255,0.3); border-radius: 10px; margin: 10px; margin-top:10px ;">
                                    <a>&nbsp <img src="../img/sistema/tarifa.png" width="50" height="50" /> &nbsp &nbsp
                                        &nbsp CUOTAS <span class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu">
                                        <li><a href="registroCuota.php">Pago matriculas y mensualidades</a></li>
                                        <li><a href="listaCuotas.php">registro matriculas y mensualidades</a></li>
                                    </ul>
                                </li>
                                <li
                                    style="background-color: rgba(255, 255, 255,0.3); border-radius: 10px; margin: 10px; margin-top:10px ;">
                                    <a><img src="../img/sistema/saxofono.png" width="50" height="50" />INSTRUMENTOS
                                        <span class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu">
                                        <li><a href="tablaComplementosInstrumentos.php">Registros Marcas Y Categoria</a>
                                        </li>
                                        <li><a href="tablaInstrumento.php">Registros Instrumentos</a></li>
                                        <li><a href="registroDonante.php">Registros de donantes</a></li>
                                        <li><a href="adquisicionTabla.php">Registros Adquisicion de instrumentos</a>
                                        </li>
                                        <li><a href="inventario.php">Inventario</a></li>
                                        <li><a href="mantenimiento.php">Mantenimiento de instrumentos</a></li>
                                        <li><a href="prestamosTabla.php">Prestamos</a></li>
                                        <li><a href="prestamosVer.php">Ver prestamos </a></li>


                                    </ul>
                                </li>


                            </ul>
                        </div>
                        <div class="menu_section">
                            <h3>ADMINISTRATIVO</h3>
                            <ul class="nav side-menu">
                                <li
                                    style="background-color: rgba(255, 255, 255,0.3); border-radius: 10px; margin: 10px; margin-top:10px ;">
                                    <a><img src="../img/sistema/intimidad.png" width="50" height="50" /> &nbsp &nbsp
                                        USUARIOS <span class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu">
                                        <li><a href="registroUsuario.php">Registros usuarios</a></li>
                                        <li><a href="registroRol.php">Nuevo rol de usuarios</a></li>
 <li><a href="backup.php">backup </a></li>

                                    </ul>
                                </li>


                                <li
                                    style="background-color: rgba(255, 255, 255,0.3); border-radius: 10px; margin: 10px; margin-top:10px ;">
                                    <a><img src="../img/sistema/clase.png" width="50" height="50" /></i> ASIGNATURAS
                                        <span class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu">
                                        <li><a href="registroAsignatura.php">Registros Asignatura</a></li>
                                        <li><a href="registroAula.php">Registros Aulas</a></li>
                                        <li><a href="registroHorario.php">Registros Horarios</a></li>
                                    </ul>
                                </li>

                                <!--AGREGARRRRRRRRRRRRRRRRRRRRRRRRRRRRRRRRRRRRRRR -->

                                <li
                                    style="background-color: rgba(255, 255, 255,0.3); border-radius: 10px; margin: 10px; margin-top:10px ;">
                                    <a><img src="../img/sistema/periodico.png" width="50" height="50" /></i> INFORMES
                                        <span class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu">
                                        <li><a onclick="abrirEnNuevaPestana('../fpdf/FormaEstudiantesActivos.php')">Estudiantes Activos</a></li>
                                        <li><a onclick="abrirEnNuevaPestana('../fpdf/FormaUsuarios.php')">Listado de Usuarios</a></li>
                                        <li><a onclick="abrirEnNuevaPestana('../fpdf/FormaRoles.php')">Listado de Roles</a></li>
                                        <li><a onclick="abrirEnNuevaPestana('../fpdf/FormaAsignaturas.php')">Listado de Asignaturas</a></li>
                                        <li><a onclick="abrirEnNuevaPestana('../fpdf/FormaAulas.php')">Aulas</a></li>
                                        <li><a onclick="abrirEnNuevaPestana('../fpdf/FormaHorario.php')">Horarios</a></li>
                                        <li><a onclick="abrirEnNuevaPestana('../fpdf/FormaEmpleados.php')">Listado de Empleados</a></li>
                                        <li><a onclick="abrirEnNuevaPestana('../fpdf/FormaPago.php')">Pagos</a></li>
                                        <li><a onclick="abrirEnNuevaPestana('../fpdf/FormaPrestamoEstudiente.php')">Prestamos a Estudiante</a></li>
  <li><a href="bitacora.php">Bitacora</a></li>
                                    </ul>
                                </li>

                            </ul>
                        </div>

                    </div>
                    <!-- /fin de menu derecho -->

                    <!-- /menu final ayuda  -->
                    <div class="sidebar-footer hidden-small">
                        <a data-toggle="tooltip" data-placement="top" title="Ajustes">
                            <span class="glyphicon glyphicon-cog" aria-hidden="true"></span>
                        </a>
                        <a data-toggle="tooltip" data-placement="top" title="Cerrar Seccion"
                            href="../controladores/salir.php">
                            <span class="glyphicon glyphicon-off" aria-hidden="true"></span>
                        </a>

                    </div>
                    <!-- menu final ayuda -->
                </div>
            </div>



            <!-- menu navigation -->
            <div class="top_nav">
                <div class="nav_menu">
                    <div class="nav toggle">
                        <a id="menu_toggle"><i class="fa fa-bars"></i></a>
                    </div>
                    <nav class="nav navbar-nav">
                        <ul class=" navbar-right">
                            <li class="nav-item dropdown open" style="padding-left: 15px;">
                                <a href="javascript:;" class="user-profile dropdown-toggle" aria-haspopup="true"
                                    id="navbarDropdown" data-toggle="dropdown" aria-expanded="false">
                                    <img src="..<?php echo $rowUsu['foto'] ?>">
                                    <?php echo $rowUsu['usuario'] ?>
                                </a>
                                <div class="dropdown-menu dropdown-usermenu pull-right" style="margin-top: 15px;"
                                    aria-labelledby="navbarDropdown">

                                    <a class="dropdown-item" href="../controladores/salir.php">
                                        <i class="ace-icon fa fa-power-off"></i>
                                        Cerrar sesión
                                    </a>
                                </div>
                            </li>


                        </ul>
                    </nav>
                </div>
            </div>
            <!-- /menu navigation -->

            <script src="../assets/plugins/SweetAlert/dist/sweetalert2.all.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script src="croppie.min.js"></script>