<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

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
    if ($rowUsu['Nivel'] != '1' && $rowUsu['Nivel'] != '3') {
        // Si el usuario no es administrador, redirigir a una página de acceso denegado o mostrar un mensaje de error
        header("Location: index.php"); // Redirigir a una página de acceso denegado
        exit; // Asegurarse de que el script se detenga aquí
    } else {
        if ($rowUsu['Nivel'] === '1') {
            include("../templates/MenuSuperior1.php");
        } else if ($rowUsu['Nivel'] === '3') {
            include("../templates/MenuSuperior3.php");
        }
    }
}

date_default_timezone_set('America/El_Salvador');

// campos para prestamos instrumentos
$bandera = isset($_REQUEST["bandera"]) ? $_REQUEST["bandera"] : '';

$usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : '';
$baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : '';

$id = isset($_REQUEST["id"]) ? str_replace(" ", "+", $_REQUEST["id"]) : '';
?>

<script>
    // empleado
    function editarRecibo(id) {
        location.href = "adquisicionTabla.php?id=" + id;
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
                <h3>NUEVO PRESTAMO</h3>
            </div>
        </div>
        <div class="clearfix"></div>

        <div class="row">
            <div class="col-md-12 col-sm-12">

                <div class="x_panel">
                    <div class="x_title">
                        <h2 class="col-md-5 col-sm-5 form-group has-feedback"><img
                                src="../img/sistema/informacion.png" width="50" height="50" /> &nbsp&nbspDatos de
                            adquisicion</h2>

                            <div class="col-md-5 col-sm-5 mx-auto form-group has-feedback">

                            <button type="button" class="btn btn-success" data-toggle="tooltip" data-placement="top" onclick="document.location.href='prestamosVer.php';">Ver prestamos</button>

                                    </div>

                            
                        <div class="col-md-2 col-sm-2 mx-auto form-group has-feedback">

                            <div class="col-md-12 col-sm-12 form-group has-feedback">
                                <h2 id="fechaYHora"></h2>
                                <div class="clearfix"></div>
                            </div>
                        </div>

                        <div class="clearfix"></div>
                    </div>

                    <div class="x_content">
                        <form class="forms-sample" id="datosGenerales" name="datosGenerales" method="POST"
                            enctype="multipart/form-data">
                            <input type="hidden" name="bandera" id="bandera">
                            <input type="hidden" name="usu" id="usu" value="<?php echo $rowUsu['idUsuario']; ?>">

                            <input type="hidden" name="baccion" id="baccion" value="<?php echo $id; ?>">

                            <style>
                                .select2-container--default .select2-selection--single .select2-selection__rendered img {
                                    border-radius: 50%;
                                    margin-right: 10px;
                                }
                            </style>
                            <div class="row">

                                <div class="col-md-3 col-sm-3 mx-auto form-group has-feedback"
                                    style="margin-top: 20px;">

                                </div>

                                <script>
                                    function actualizarFechaYHora() {
                                        var elementoFechaYHora = document.getElementById('fechaYHora');
                                        var fechaActual = new Date();

                                        // Obtener la fecha en formato 'YYYY-MM-DD'
                                        var fechaFormateada = fechaActual.getFullYear() + '-' + (fechaActual.getMonth() + 1).toString().padStart(2, '0') + '-' + fechaActual.getDate().toString().padStart(2, '0');

                                        // Obtener la hora en formato 'HH:MM:SS'
                                        var horaFormateada = fechaActual.getHours().toString().padStart(2, '0') + ':' + fechaActual.getMinutes().toString().padStart(2, '0') + ':' + fechaActual.getSeconds().toString().padStart(2, '0');

                                        // Mostrar la fecha y hora en el elemento h2
                                        elementoFechaYHora.textContent = fechaFormateada + ' ' + horaFormateada;
                                    }

                                    // Actualizar la fecha y hora cada segundo (1000 milisegundos)
                                    setInterval(actualizarFechaYHora, 1000);

                                    // Llamar a la función para establecer la fecha y hora inicial
                                    actualizarFechaYHora();
                                </script>




                                <div class="col-md-3 col-sm-3 mx-auto form-group has-feedback"
                                    style="margin-top: 20px;">
                                    <label class="control-label col-md-12" for="tipo">Prestamo a<span
                                            class="required">*</span></label>
                                    <div class="col-md-12 col-sm-12  form-group has-feedback">
                                        <select class="form-control" id="tipo" name="tipo">
                                            <option disabled selected value="0">Seleccione:</option>
                                            <?php
                                            $opcionesf = array("ESTUDIANTE", "EMPLEADO");

                                            for ($i = 0; $i <= 1; $i++) {
                                                if (strcmp($opcionesf[$i], $tipo) == 0) {
                                                    echo "<option value='" . $opcionesf[$i] . "' selected >$opcionesf[$i]</option>";
                                                } else {
                                                    echo "<option value='" . $opcionesf[$i] . "' >$opcionesf[$i]</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-4 mx-auto form-group has-feedback"
                                    style="margin-top: 20px;">

                                </div>






                            </div>


                            <div class="row">

                                <div class="col-md-4 col-sm-4 mx-auto form-group has-feedback">
                                    <label class="control-label col-md-12" id="labelEstudiante"
                                        for="miSelectEstudiante">ESTUDIANTE<span class="required">*</span></label>

                                    <select id="miSelectEstudiante" class="col-12 select2 form-control"
                                        name="miSelectEstudiante" style="border-radius: 50px;">
                                        <option value="default" selected disabled>Seleccione estudiante:</option>
                                        <?php
                                        include "../config/conexion.php";

                                        $sql = "SELECT
                                        estudiante.*,
                                        CONCAT( nombreEstudiante, ' ', apellidoEstudiante ) AS nombreCompleto 
                                    FROM
                                        estudiante 
                                    WHERE
                                        estudiante.estado = 'ACTIVO' 
                                        AND NOT EXISTS ( SELECT 1 FROM prestamoinstrumento WHERE prestamoinstrumento.idEstudiante = estudiante.idEstudiante AND prestamoinstrumento.estado = 'Prestado' );
                                    ";
                                        $stmt = $conexion->prepare($sql);

                                        $stmt->execute();
                                        $result = $stmt->get_result();
                                        while ($filae = $result->fetch_assoc()) {
                                           
                                                echo '<option value="' . $filae['idEstudiante'] . '"data-image="..' . $filae['foto'] . '">' . $filae['nombreCompleto'] .'</option>';
                                           
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-4 col-sm-4 mx-auto form-group has-feedback">
                                    <label class="control-label col-md-12" id="labelEmpleado"
                                        for="miSelectEmpleado">EMPLEADO<span class="required">*</span></label>

                                    <select id="miSelectEmpleado" class="col-12 select2 form-control"
                                        name="miSelectEmpleado" style="border-radius: 50px;">
                                        <option value="default" selected disabled>Seleccione empleado:</option>
                                        <?php
                                        include "../config/conexion.php";

                                        $sql = "SELECT
                                        empleado.*,
                                        CONCAT(nombresEmpleado, ' ', apellidosEmpleado) AS nombreCompleto
                                    FROM
                                        empleado
                                    WHERE
                                        empleado.estado = 'ACTIVO'
                                        AND NOT EXISTS (
                                            SELECT 1
                                            FROM prestamoinstrumento
                                            WHERE prestamoinstrumento.idEmpleado = empleado.idEmpleado
                                                AND prestamoinstrumento.estado = 'Prestado'
                                        );
                                    ";
                                        $stmt = $conexion->prepare($sql);

                                        $stmt->execute();
                                        $result = $stmt->get_result();

                                        while ($fila = $result->fetch_assoc()) {
                                            if ($fila['idEmpleado'] == $rol) {
                                                echo '<option  value="' . $fila['idEmpleado'] . '" selected data-image="..' . $fila['foto'] . '">' . $fila['nombreCompleto'] . '</option>';
                                            } else {
                                                echo '<option value="' . $fila['idEmpleado'] . '"data-image="..' . $fila['foto'] . '">' . $fila['nombreCompleto'] . '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>

                            </div>


                        </form>
                    </div>




                    <div class="x_panel" id="detalle">
                        <div class="x_title">
                            <h2><img src="../img/sistema/guitarra.png" width="50" height="50" /> &nbsp&nbspPRESTAMOS
                            </h2>

                            <div class="clearfix"></div>
                        </div>

                        <div class="x_content">
                            <div id="detalleContainer">
                                <table id="tablaDetalle" class="table table-striped table-bordered dataTable no-footer"
                                    style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Código</th>
                                            <th>Nombre</th>
                                            <th>Categoría</th>
                                            <th>Marca</th>
                                            <th>Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Aquí se agregarán las filas con los detalles del instrumento -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-12" style="display: flex; justify-content: center;">
                                <button type="button" class="btn btn-success" data-toggle="tooltip" data-placement="top"
                                    title="Guardar" 
                                    
                                   
                                    
                                    onclick="validar()">
                                     Guardar
                                    
                                </button>
                                <button type="button" class="btn btn-light"
                                    onclick="document.location.href='prestamosTabla.php';">Cancelar</button>


                            </div>
                        </div>
                    </div>
                    <div class="x_panel" id="instrumentos">
                        <div class="x_title">
                            <h2><img src="../img/sistema/guitarra.png" width="50" height="50" /> &nbsp&nbspSELECCIONAR
                                INSTRUMENTOS</h2>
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
                                                            aria-label="Position: activate to sort column ascending">
                                                            Nombre</th>
                                                        <th style='text-align: center;' class="sorting" tabindex="0"
                                                            aria-controls="datatable" rowspan="1" colspan="1"
                                                            aria-label="Email: activate to sort column ascending">
                                                            Categoría</th>
                                                        <th style='text-align: center;' class="sorting" tabindex="0"
                                                            aria-controls="datatable" rowspan="1" colspan="1"
                                                            aria-label="Age: activate to sort column ascending">Marca
                                                        </th>
                                                        <th style='text-align: center;' class="sorting" tabindex="0"
                                                            aria-controls="datatable" rowspan="1" colspan="1"
                                                            aria-label="Age: activate to sort column ascending">Acción
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    include "../config/conexion.php";


                                                    $sql = "SELECT
                                                    i.idInventario,
                                                    i.idInstrumento,
                                                    ins.nombreInstruemento,
                                                    i.estado AS estadoInventario,
                                                    categoria.nombreCategoria,
                                                    marca.nombreMarca 
                                                FROM
                                                    inventario AS i
                                                    JOIN instrumento AS ins ON i.idInstrumento = ins.idInstrumento
                                                    INNER JOIN categoria ON ins.idCategoria = categoria.idCategoria
                                                    INNER JOIN marca ON ins.idMarca = marca.idMarca 
                                                WHERE
                                                    i.estado = 'ACTIVO' 
                                                    AND NOT EXISTS (
                                                    SELECT
                                                        1 
                                                    FROM
                                                        detalleprestamos dp
                                                        JOIN prestamoinstrumento p ON dp.idPrestamo = p.idPrestamo 
                                                    WHERE
                                                        dp.idInventario = i.idInventario 
                                                    AND dp.estado = 'Prestado' 
                                                    );";
                                                    $stmt = $conexion->prepare($sql);
                                                    $stmt->execute();
                                                    $result = $stmt->get_result();
                                                    while ($fila = $result->fetch_assoc()) {
                                                        ?>
                                                        <tr scope="row">
                                                            <th scope="row" style="text-align: center;">
                                                                <font style="vertical-align: inherit;">
                                                                    <font style="vertical-align: inherit;">
                                                                        <?php echo $fila['idInventario']; ?>
                                                                    </font>
                                                                </font>
                                                            </th>
                                                            <td style="text-align: center;">
                                                                <font style="vertical-align: inherit;">
                                                                    <font style="vertical-align: inherit;">
                                                                        <?php echo $fila['nombreInstruemento']; ?>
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

                                                            <td style="width: 40px;  vertical-align: middle;">
                                                                <div class="d-flex justify-content-between">
                                                                    <button type="button"
                                                                        class="btn btn-success agregarInstrumento"
                                                                        data-id="<?php echo $fila['idInventario']; ?>"
                                                                        data-nombre="<?php echo $fila['nombreInstruemento']; ?>"
                                                                        data-categoria="<?php echo $fila['nombreCategoria']; ?>"
                                                                        data-marca="<?php echo $fila['nombreMarca']; ?>">AGREGAR</button>
                                                            </td>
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

        <script src="../assets/JSPrestamo.js"></script>

        <?php include("../templates/menuPie.php") ?>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>