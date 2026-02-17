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
                </script> <?php exit;
    }
}

date_default_timezone_set('America/El_Salvador');

// campos para estudiante 

//capturan el id al editar
$bandera = isset($_REQUEST["bandera"]) ? $_REQUEST["bandera"] : '';
$baccion = isset($_REQUEST["baccion"]) ? $_REQUEST["baccion"] : '';
$usu = isset($_REQUEST["usu"]) ? $_REQUEST["usu"] : '';
// campos segun base de datos

$nombres = isset($_REQUEST["nombresEstudiante"]) ? $_REQUEST["nombresEstudiante"] : '';
$apellidos = isset($_REQUEST["apellidosEstudiante"]) ? $_REQUEST["apellidosEstudiante"] : '';
$fechaNac = isset($_REQUEST["fechaNacimiento"]) ? $_REQUEST["fechaNacimiento"] : '';
$foto = isset($_REQUEST["imagenPrevisualizacion"]) ? $_REQUEST["imagenPrevisualizacion"] : '';
$fotoPartida = isset($_REQUEST["fotoPartida"]) ? $_REQUEST["fotoPartida"] : '';
$lugarTrabajo = isset($_REQUEST["lugarTrabajo"]) ? $_REQUEST["lugarTrabajo"] : '';
$direccion = isset($_REQUEST["direccionEstudiante"]) ? $_REQUEST["direccionEstudiante"] : '';
$estadoCivil = isset($_REQUEST["estadoCivil"]) ? $_REQUEST["estadoCivil"] : '';
$detallePadecimientos = isset($_REQUEST["detallePadecimientos"]) ? $_REQUEST["detallePadecimientos"] : '';
$estado = isset($_REQUEST["estado"]) ? $_REQUEST["estado"] : '';
$folio = isset($_REQUEST["folio"]) ? $_REQUEST["folio"] : '';
$tomo = isset($_REQUEST["tomo"]) ? $_REQUEST["tomo"] : '';
$libro = isset($_REQUEST["libro"]) ? $_REQUEST["libro"] : '';
$certificado = isset($_REQUEST["certificado"]) ? $_REQUEST["certificado"] : '';

//Datos Responsable y familiares
$convivenciaFamiliar = isset($_REQUEST["convivenciaFamiliar"]) ? $_REQUEST["convivenciaFamiliar"] : '';
$nombreMadre = isset($_REQUEST["nombreMadre"]) ? $_REQUEST["nombreMadre"] : '';
$nombrePadre = isset($_REQUEST["nombrePadre"]) ? $_REQUEST["nombrePadre"] : '';
$nombreResponsable = isset($_REQUEST["nombreResponsable"]) ? $_REQUEST["nombreResponsable"] : '';
$telefonoResponsable = isset($_REQUEST["telefonoResponsable"]) ? $_REQUEST["telefonoResponsable"] : '';
$hermanos = isset($_REQUEST["hermanos"]) ? $_REQUEST["hermanos"] : '';
$partida = isset($_REQUEST["presentaPartida"]) ? $_REQUEST["presentaPartida"] : '';

//mayor de edad
$dui = isset($_REQUEST["dui"]) ? $_REQUEST["dui"] : '';
$correo = isset($_REQUEST["correoEstudiante"]) ? $_REQUEST["correoEstudiante"] : '';

//buscar Estudiante
$id = isset($_REQUEST["id"]) ? str_replace(" ", "+", $_REQUEST["id"]) : '';


if (isset($_REQUEST['id']) && $baccion == "") {
    require "../config/conexion.php";

    $id = $desencriptar(str_replace(" ", "+", $_REQUEST["id"]));

    $sql = "SELECT *  from estudiante WHERE idEstudiante=?"; // SQL with parameters

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param('s', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($fila = $result->fetch_assoc()) {

        $nombres = $fila['nombreEstudiante'];
        $apellidos = $fila['apellidoEstudiante'];
        $fechaNac = $fila['fechaNacimiento'];
        $foto = $fila['foto'];
        $fotoPartida = $fila['fotoPartida'];

        $lugarTrabajo = $fila['lugarTrabajo'];
        $direccion = $fila['direccion'];
        $estadoCivil = $fila['estadoCivil'];
        $detallePadecimientos = $fila['detallesEnfermedad'];
        $certificado = $fila['certificado'];
        $tomo = $fila['tomo'];
        $libro = $fila['libro'];
        $folio = $fila['folio'];
        $hermanos = $fila['hermanos'];
        $partida = $fila['presentaPartida'];
        $estado = $fila['estado'];

        //Datos Responsable y familiares
        $convivenciaFamiliar = $fila['convivenciaFamiliar'];
        $nombreMadre = $fila['nombreMadre'];
        $nombrePadre = $fila['nombrePadre'];
        $nombreResponsable = $fila['nombreResponsable'];
        $telefonoResponsable = $fila['telefonoResponsable'];

        //mayor de edad
        $dui = $fila['dui'];
        $correo = $fila['correoEstudiante'];
    }
}

if (isset($_REQUEST['id']) && $baccion == "") {
    require "../config/conexion.php";

    $id = $desencriptar(str_replace(" ", "+", $_REQUEST["id"]));

    $sql = "SELECT YEAR(CURDATE())-YEAR(estudiante.fechaNacimiento) + IF(DATE_FORMAT(CURDATE(),'%m-%d') > DATE_FORMAT(estudiante.fechaNacimiento,'%m-%d'), 0 , -1 ) AS EDAD_ACTUAL  
            from estudiante WHERE estudiante.idEstudiante=?"; // SQL with parameters

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param('s', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($fila = $result->fetch_assoc()) {

        $edad = $fila['EDAD_ACTUAL'];
    }
}

?>

<script>
    // Estudiante
    function editarRecibo(id) {
        location.href = "registroEstudiante.php?id=" + id;
    }

    function imprimir(id) {
        location.href = "../fpdf/FormaEstudiante.php?id=" + id;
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
                <h3>ESTUDIANTES</h3>
            </div>
        </div>
        <div class="clearfix"></div>

        <div class="row">
            <div class="col-md-12 col-sm-12">

                <div class="x_panel">
                    <div class="x_title">
                        <h2><img src="../img/sistema/usuario.png" width="50" height="50" /> &nbsp&nbspDATOS PERSONALES</h2>
                        <ul class="nav navbar-right panel_toolbox">
                            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                            </li>

                        </ul>
                        <div class="clearfix"></div>


                    </div>

                    <div class="x_content">

                        <form class="forms-sample" id="datosGenerales" name="datosGenerales" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="bandera" id="bandera">
                            <input type="hidden" name="usu" id="usu" value="<?php echo $rowUsu['idUsuario']; ?>">

                            <input type="hidden" name="baccion" id="baccion" value="<?php echo $id; ?>">
                            <input type="hidden" name="urlFoto" id="urlFoto" value="<?php echo $foto; ?>">
                            <input type="hidden" name="urlFotoPartida" id="urlFotoPartida" value="<?php echo $fotoPartida; ?>">
                            <input type="hidden" name="banderaTelefono" id="bandera">

                            <div class="col-md-2" style="display: flex; justify-content: center; margin-top: 40px;">

                                <div class="image view view-first" style="width: 180px; display: block; height:175px;">
                                    <div class="profile_img" style="width: 180px; display: block; height:175px;">
                                        <div id="crop-avatar">
                                            <img class="img-responsive img-circle" src="..<?php if ($id == '') {
                                                echo "/img/sistema/emp.png";
                                            } else {
                                                echo $foto;
                                            } ?>" id="imagenPrevisualizacion" alt="Sin imagen" title="cambiar el avatar" style="width: 180px; display: block; height:175px;">
                                            <div class="mask no-caption" style="width: 180px; display: block; height:1750px;">
                                                <div class="tools tools-bottom" style="opacity: .4;">

                                                    <label class=" btn-upload" title="Subir Fotografia">
                                                        <input type="file" class="sr-only" id="inputImage" name="inputImage" accept="image/*">
                                                        <span class="docs-tooltip" data-toggle="tooltip" title="" data-original-title="Subir Fotografia">
                                                            <span class="fa fa-upload"></span>
                                                        </span>
                                                    </label>
                                                    <label class=" btn-upload" title="Tomar Fotografia">
                                                        <input type="button" id="abrirModal" class="sr-only" data-toggle="modal" data-target="#camaraModal">
                                                        <span class="docs-tooltip" data-toggle="tooltip" title="" data-original-title="Tomar Fotografia">
                                                            <span class="fa fa-camera"></span>
                                                        </span>
                                                    </label>


                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label class="control-label col-md-3" for="Nombres">Nombres<span class="required">*</span>
                                </label>


                            </div>
                            <div class="col-md-3">
                                <label class="control-label col-md-3" for="Apellidos">Apellidos<span class="required">*</span>
                                </label>
                            </div>
                            <div class="col-md-2">
                                <label class="control-label " for="fechaNacimiento">Fecha Nacimiento<span class="required">*</span>
                                </label>
                            </div>
                            <div class="col-md-2">
                                <label class="control-label " for="estadoCivil">Estado civil<span class="required">*</span>
                                </label>
                            </div>

                            <div class="col-md-3  form-group has-feedback">

                                <input type="text" class="form-control has-feedback-left" name="nombresEstudiante" id="nombresEstudiante" placeholder="Karolina Alexandra" value="<?php echo $nombres; ?>">
                                <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
                            </div>

                            <div class="col-md-3  form-group has-feedback">
                                <input type="text" class="form-control" id="apellidosEstudiante" name="apellidosEstudiante" placeholder="Amaya Castro " value="<?php echo $apellidos; ?>">
                                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                            </div>
                            <div class="col-md-2  form-group has-feedback">
                                <input type="date" class="form-control" name="fechaNacimiento" id="fechaNacimiento" onchange="valida(this.value)" value="<?php echo $fechaNac; ?>">
                                <div class="clearfix"></div>
                            </div>
                            <div class="col-md-2 col-sm-2 ">

                                <select class="form-control" id="estadoCivil" name="estadoCivil">

                                    <option value="0">Seleccione:</option>
                                    <?php
                                    $opciones = array("Soltero/a", "Acompañado/a", "Casado/a");

                                    for ($i = 0; $i <= 2; $i++) {
                                        if (strcmp($opciones[$i], $estadoCivil) == 0) {
                                            echo "<option value='" . $opciones[$i] . "' selected >$opciones[$i]</option>";
                                        } else {
                                            echo "<option value='" . $opciones[$i] . "' >$opciones[$i]</option>";
                                        }
                                    }
                                    ?>

                                </select>
                            </div>

                            <?php if ($fechaNac == "") { ?>

                                    <div id="mayor" style="display: none;">
                                        <div class="col-md-4">
                                            <label class="control-label col-md-6" for="first-name">Correo Electronico <span class="required">*</span>
                                            </label>
                                        </div>
                                        <div class="col-md-5 col-sm-5">
                                            <label class="control-label">Documento Unico de Identidad <span class="required">*</span>
                                            </label>
                                        </div>
                                        <div class="col-md-4 col-sm-4  form-group has-feedback">
                                            <input type="email" class="form-control has-feedback-left" name="correoEstudiante" id="correoEstudiante" placeholder="juanperez@ues.edu.sv" value="<?php echo $correo; ?>">
                                            <span class="fa fa-envelope form-control-feedback left" aria-hidden="true"></span>
                                        </div>
                                        <div class="col-md-5 col-sm-5  form-group has-feedback">
                                            <input type="text" class="form-control has-feedback-left" data-inputmask="'mask' : '99999999-9'" name="dui" id="dui" placeholder="89451289-8" value="<?php echo $dui; ?>">
                                            <span class="fa fa-list-alt form-control-feedback left" aria-hidden="true"></span>



                                        </div>

                                        <div class="col-md-8" style="display: flex; justify-content: center;  ">
                                            <label class="control-label" style="margin-top: 20px; text-align: center;">Direccion<span class="required">*</span>
                                            </label>
                                        </div>
                                        <div class="col-md-12  form-group has-feedback" style="display: flex; justify-content: center;  ">

                                            <textarea style="display: flex; justify-content: center; margin-top: 10px; width: 400px; margin-left: 10px; resize: none;" class="form-control" name="direccionEstudiantema" id="direccionEstudiantema" rows="2"><?php echo $direccion; ?></textarea>

                                        </div>

                                    </div>

                                    <div id="menor" style="display: none;">

                                        <div class="col-md-3">
                                            <label style="margin-top: 10px;" class="control-label">Direccion<span class="required">*</span>
                                            </label>
                                        </div>

                                        <div class="col-md-6" style="text-align: center;">
                                            <label style="margin-top: 10px;" class="control-label" for="Nombres">Datos Partida de Nacimiento<span class="required"></span>
                                            </label>


                                        </div>




                                        <div class="col-md-2  form-group has-feedback" style="display: flex; justify-content: center;  ">
                                            <textarea style=" resize:none;" class="form-control" name="direccionEstudianteme" id="direccionEstudianteme" rows="4"><?php echo $direccion; ?></textarea>
                                        </div>

                                        <div class="col-md-8">
                                            <label>
                                                <input type="checkbox" onchange="verificacionPartida()" value="TRUE" class="js-switch" <?php if ($partida == "TRUE") { ?> checked <?php } ?> id="presentaPartida" /> Presenta Partida de Nacimiento &nbsp&nbsp &nbsp&nbsp

                                            </label>
                                            <label class=" btn-upload" title="Upload image file" id="labelPartida" style="display: none;">
                                                <input type="file" class="sr-only" id="inputImagenPartida" name="inputImagenPartida" accept="image/*">
                                                <span class="docs-tooltip" data-toggle="tooltip" title="" data-original-title="Anexar Partida de Nacimiento">
                                                    <span class="fa fa-upload " style="font-size: 20px; "></span>
                                                </span>
                                            </label>

                                        </div>
                                        <div class="col-md-2">
                                            <label class="control-label">Nº Folio<span class="required"></span>
                                            </label>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="control-label">Libro<span class="required"></span>
                                            </label>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="control-label">Tomo<span class="required"></span>
                                            </label>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="control-label">Certificado<span class="required"></span>
                                            </label>
                                        </div>

                                        <div class="col-md-2  form-group has-feedback">
                                            <input type="text" class="form-control has-feedback-left" name="folio" id="folio" placeholder="12" value="<?php echo $folio; ?>">
                                            <span class=" fa fa-file-text form-control-feedback left" aria-hidden="true"></span>
                                        </div>

                                        <div class="col-md-2  form-group has-feedback">
                                            <input type="text" class="form-control" id="libro" name="libro" placeholder="1" value="<?php echo $libro; ?>">
                                            <span class="fa fa-book form-control-feedback right" aria-hidden="true"></span>
                                        </div>
                                        <div class="col-md-2 form-group has-feedback">
                                            <input type="text" class="form-control" id="tomo" name="tomo" placeholder="1" value="<?php echo $tomo; ?>">
                                            <span class="fa fa-tumblr form-control-feedback right" aria-hidden="true"></span>
                                        </div>
                                        <div class="col-md-2 form-group has-feedback">

                                            <input type="text" class="form-control" id="certificado" name="certificado" placeholder="1" value="<?php echo $certificado; ?>">
                                            <span class="fa  fa-clipboard form-control-feedback right" aria-hidden="true"></span>
                                        </div>
                                    </div>



                                <?php } else {

                                if ($edad > 17) { ?>

                                            <div id="mayor" style="display: contents;">
                                                <div class="col-md-4">
                                                    <label class="control-label col-md-6" for="first-name">Correo Electronico <span class="required">*</span>
                                                    </label>
                                                </div>
                                                <div class="col-md-5 col-sm-5">
                                                    <label class="control-label">Documento Unico de Identidad <span class="required">*</span>
                                                    </label>
                                                </div>
                                                <div class="col-md-4 col-sm-4  form-group has-feedback">
                                                    <input type="email" class="form-control has-feedback-left" name="correoEstudiante" id="correoEstudiante" placeholder="juanperez@ues.edu.sv" value="<?php echo $correo; ?>">
                                                    <span class="fa fa-envelope form-control-feedback left" aria-hidden="true"></span>
                                                </div>
                                                <div class="col-md-5 col-sm-5  form-group has-feedback">
                                                    <input type="text" class="form-control has-feedback-left" data-inputmask="'mask' : '99999999-9'" name="dui" id="dui" placeholder="89451289-8" value="<?php echo $dui; ?>">
                                                    <span class="fa fa-list-alt form-control-feedback left" aria-hidden="true"></span>
                                                </div>

                                                <div class="col-md-8" style="display: flex; justify-content: center;  ">
                                                    <label class="control-label" style="margin-top: 20px; text-align: center;">Direccion<span class="required">*</span>
                                                    </label>
                                                </div>

                                                <div class="col-md-12  form-group has-feedback" style="display: flex; justify-content: center;">
                                                    <textarea style="display: flex; justify-content: center; margin-top: 10px; width: 400px; margin-left: 10px; resize: none;" class="form-control" name="direccionEstudiantema" id="direccionEstudiantema" rows="2"><?php echo $direccion; ?></textarea>
                                                </div>

                                            </div>

                                            <div id="menor" style="display: none;">
                                                <div class="col-md-3">
                                                    <label style="margin-top: 10px;" class="control-label">Direccion<span class="required">*</span>
                                                    </label>
                                                </div>

                                                <div class="col-md-6" style="text-align: center;">
                                                    <label style="margin-top: 10px;" class="control-label" for="Nombres">Datos Partida de Nacimiento<span class="required"></span>
                                                    </label>


                                                </div>

                                                <div class="col-md-2  form-group has-feedback" style="display: flex; justify-content: center;  ">
                                                    <textarea style=" resize:none;" class="form-control" name="direccionEstudianteme" id="direccionEstudianteme" rows="4"><?php echo $direccion; ?></textarea>
                                                </div>

                                                <div class="col-md-8">
                                                    <label>
                                                        <input type="checkbox" onchange="verificacionPartida()" value="TRUE" class="js-switch" <?php if ($partida == "TRUE") { ?> checked <?php } ?> id="presentaPartida" /> Presenta Partida de Nacimiento &nbsp&nbsp &nbsp&nbsp
                                                    </label>
                                                    <label class=" btn-upload" id="labelPartida" title="Upload image file" style="display: none;">
                                                        <input type="file" class="sr-only" id="inputImagenPartida" name="inputImagenPartida" accept="image/*">
                                                        <span class="docs-tooltip" data-toggle="tooltip" title="" data-original-title="Anexar Partida de Nacimiento">
                                                            <span class="fa fa-upload " style="font-size: 20px; "></span>
                                                        </span>
                                                    </label>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="control-label">Nº Folio<span class="required"></span>
                                                    </label>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="control-label">Libro<span class="required"></span>
                                                    </label>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="control-label">Tomo<span class="required"></span>
                                                    </label>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="control-label">Certificado<span class="required"></span>
                                                    </label>
                                                </div>

                                                <div class="col-md-2  form-group has-feedback">
                                                    <input type="text" class="form-control has-feedback-left" name="folio" id="folio" placeholder="12" value="<?php echo $folio; ?>">
                                                    <span class=" fa fa-file-text form-control-feedback left" aria-hidden="true"></span>
                                                </div>

                                                <div class="col-md-2  form-group has-feedback">
                                                    <input type="text" class="form-control" id="libro" name="libro" placeholder="1" value="<?php echo $libro; ?>">
                                                    <span class="fa fa-book form-control-feedback right" aria-hidden="true"></span>
                                                </div>
                                                <div class="col-md-2 form-group has-feedback">
                                                    <input type="text" class="form-control" id="tomo" name="tomo" placeholder="1" value="<?php echo $tomo; ?>">
                                                    <span class="fa fa-tumblr form-control-feedback right" aria-hidden="true"></span>
                                                </div>
                                                <div class="col-md-2 form-group has-feedback">

                                                    <input type="text" class="form-control" id="certificado" name="certificado" placeholder="1" value="<?php echo $certificado; ?>">
                                                    <span class="fa  fa-clipboard form-control-feedback right" aria-hidden="true"></span>
                                                </div>
                                            </div>


                                    <?php } else { ?>


                                            <div id="mayor" style="display: none;">
                                                <div class="col-md-4">
                                                    <label class="control-label col-md-6" for="first-name">Correo Electronico <span class="required">*</span>
                                                    </label>
                                                </div>
                                                <div class="col-md-5 col-sm-5">
                                                    <label class="control-label">Documento Unico de Identidad <span class="required">*</span>
                                                    </label>
                                                </div>
                                                <div class="col-md-4 col-sm-4  form-group has-feedback">
                                                    <input type="email" class="form-control has-feedback-left" name="correoEstudiante" id="correoEstudiante" placeholder="juanperez@ues.edu.sv" value="<?php echo $correo; ?>">
                                                    <span class="fa fa-envelope form-control-feedback left" aria-hidden="true"></span>
                                                </div>
                                                <div class="col-md-5 col-sm-5  form-group has-feedback">
                                                    <input type="text" class="form-control has-feedback-left" data-inputmask="'mask' : '99999999-9'" name="dui" id="dui" placeholder="89451289-8" value="<?php echo $dui; ?>">
                                                    <span class="fa fa-list-alt form-control-feedback left" aria-hidden="true"></span>



                                                </div>

                                                <div class="col-md-8" style="display: flex; justify-content: center;  ">
                                                    <label class="control-label" style="margin-top: 20px; text-align: center;">Direccion<span class="required">*</span>
                                                    </label>
                                                </div>
                                                <div class="col-md-12  form-group has-feedback" style="display: flex; justify-content: center;  ">

                                                    <textarea style="display: flex; justify-content: center; margin-top: 10px; width: 400px; margin-left: 10px; resize: none;" class="form-control" name="direccionEstudiantema" id="direccionEstudiantema" rows="2"><?php echo $direccion; ?></textarea>

                                                </div>

                                            </div>

                                            <div id="menor" style="display: contents;">
                                                <div class="col-md-3">
                                                    <label style="margin-top: 10px;" class="control-label">Direccion<span class="required">*</span>
                                                    </label>
                                                </div>

                                                <div class="col-md-6" style="text-align: center;">
                                                    <label style="margin-top: 10px;" class="control-label" for="Nombres">Datos Partida de Nacimiento<span class="required"></span>
                                                    </label>


                                                </div>




                                                <div class="col-md-2  form-group has-feedback" style="display: flex; justify-content: center;  ">
                                                    <textarea style=" resize:none;" class="form-control" name="direccionEstudianteme" id="direccionEstudianteme" rows="4"><?php echo $direccion; ?></textarea>
                                                </div>

                                                <div class="col-md-8">
                                                    <label>
                                                        <input type="checkbox" onchange="verificacionPartida()" value="TRUE" class="js-switch" <?php if ($partida == "TRUE") { ?> checked <?php } ?> id="presentaPartida" /> Presenta Partida de Nacimiento &nbsp&nbsp &nbsp&nbsp
                                                    </label>
                                                    <label class=" btn-upload" title="Upload image file" id="labelPartida">
                                                        <input type="file" class="sr-only" id="inputImagenPartida" name="inputImagenPartida" accept="image/*">
                                                        <span class="docs-tooltip" data-toggle="tooltip" title="" data-original-title="Anexar Partida de Nacimiento">
                                                            <span class="fa fa-upload " style="font-size: 20px; "></span>
                                                        </span>
                                                    </label>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="control-label">Nº Folio<span class="required"></span>
                                                    </label>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="control-label">Libro<span class="required"></span>
                                                    </label>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="control-label">Tomo<span class="required"></span>
                                                    </label>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="control-label">Certificado<span class="required"></span>
                                                    </label>
                                                </div>
                                                <div class="col-md-2  form-group has-feedback">
                                                    <input type="text" class="form-control has-feedback-left" name="folio" id="folio" placeholder="12" value="<?php echo $folio; ?>">
                                                    <span class=" fa fa-file-text form-control-feedback left" aria-hidden="true"></span>
                                                </div>

                                                <div class="col-md-2  form-group has-feedback">
                                                    <input type="text" class="form-control" id="libro" name="libro" placeholder="1" value="<?php echo $libro; ?>">
                                                    <span class="fa fa-book form-control-feedback right" aria-hidden="true"></span>
                                                </div>
                                                <div class="col-md-2 form-group has-feedback">
                                                    <input type="text" class="form-control" id="tomo" name="tomo" placeholder="1" value="<?php echo $tomo; ?>">
                                                    <span class="fa fa-tumblr form-control-feedback right" aria-hidden="true"></span>
                                                </div>
                                                <div class="col-md-2 form-group has-feedback">

                                                    <input type="text" class="form-control" id="certificado" name="certificado" placeholder="1" value="<?php echo $certificado; ?>">
                                                    <span class="fa  fa-clipboard form-control-feedback right" aria-hidden="true"></span>
                                                </div>
                                            </div>
                                <?php }
                            } ?>



                        </form>


                        <div class="clearfix"></div>


                        <div class="ln_solid"></div>


                    </div>

                    <div class="x_panel">

                        <div class="x_title">
                            <h2><img src="../img/sistema/datos.png" width="50" height="50" /> &nbsp&nbspDATOS ANEXOS</h2>

                            <div class="clearfix"></div>
                        </div>

                        <div class="col-md-6 col-sm-6">
                            <div class="x_panel">

                                <div class="x_title">
                                    <h2><img src="../img/sistema/contactos.png" width="50" height="50" /> &nbsp&nbspFAMILIARES Y RESPONSABLES</h2>

                                    <div class="clearfix"></div>
                                </div>
                                <div class="x_content">
                                    <div class="col-md-6">
                                        <label class="control-label">Nombre de la Madre<span class="required"></span>
                                        </label>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="control-label">Nombre del Padre<span class="required"></span>
                                        </label>
                                    </div>
                                    <div class="col-md-6  form-group has-feedback">
                                        <input type="text" class="form-control has-feedback-left" name="nombreMadre" id="nombreMadre" placeholder="Marina Echeverria" value="<?php echo $nombreMadre; ?>">
                                        <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
                                    </div>

                                    <div class="col-md-6  form-group has-feedback">
                                        <input type="text" class="form-control" id="nombrePadre" name="nombrePadre" placeholder="Juan Martinez" value="<?php echo $nombrePadre; ?>">
                                        <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="control-label">Convivencia Familiar<span class="required"></span>
                                        </label>
                                    </div>
                                    <div class="col-md-6 col-sm-6 ">
                                        <select class="form-control" id="convivenciaFamiliar" name="convivenciaFamiliar">
                                            <option value="0">Seleccione:</option>

                                            <?php
                                            $opcionesf = array("Ambos Padres", "Solo Padre", "Solo Madre", "Familiares", "Otros");

                                            for ($i = 0; $i <= 4; $i++) {
                                                if (strcmp($opcionesf[$i], $convivenciaFamiliar) == 0) {
                                                    echo "<option value='" . $opcionesf[$i] . "' selected >$opcionesf[$i]</option>";
                                                } else {
                                                    echo "<option value='" . $opcionesf[$i] . "' >$opcionesf[$i]</option>";
                                                }
                                            }
                                            ?>

                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label>
                                            <input type="checkbox" class="js-switch" <?php if ($hermanos == "TRUE") { ?> checked <?php } ?> id="hermanos" name="hermanos" value="TRUE" /> Tiene hermanos(as) en la instituciòn


                                        </label>
                                    </div>
                                    <div class="clearfix"></div>

                                    <div class="col-md-6" style="margin-top: 10px;">
                                        <label class="control-label">Nombre del Responsable<span class="required"></span>
                                        </label>
                                    </div>
                                    <div class="col-md-6" style="margin-top: 10px;">
                                        <label class="control-label">Numero Telefònico Responsable<span class="required"></span>
                                        </label>
                                    </div>

                                    <div class="col-md-6  form-group has-feedback">
                                        <input type="text" class="form-control has-feedback-left" name="nombreResponsable" id="nombreResponsable" placeholder="Marina Echeverria" value="<?php echo $nombreResponsable; ?>">
                                        <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" id="telefonoResponsable" name="telefonoResponsable" data-inputmask="'mask' : '(503)+ 9999-9999'" value="<?php echo $telefonoResponsable; ?>">
                                        <span class=" fa fa-phone form-control-feedback right" aria-hidden="true"></span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 col-sm-12">
                                <div class="x_panel">
                                    <div class="x_title">
                                        <h2 class="col-12"><img src="../img/sistema/especialidad.png" width="50" height="50" /> &nbsp&nbspINTERESES MUSICALES</h2>

                                        <div class="clearfix"></div>
                                    </div>
                                    <div class="x_content">


                                        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#asignaturaModal">
                                            Seleccionar Asignaturas
                                        </button>

                                        <div id="asignaturas_seleccionadas_container">
                                            <p id="mensajeAsignaturasSeleccionadas">Asignaturas seleccionadas:</p>
                                            <ul id="listaAsignaturasSeleccionadas"></ul>
                                            <p id="mensajeSinAsignaturas">No se han seleccionado asignaturas.</p>
                                        </div>

                                        <div class="modal fade" id="asignaturaModal" tabindex="-1" role="dialog" aria-labelledby="asignaturaModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header" style="background-color: #68cdbfe6 !important;">
                                                        <h5 class="modal-title" id="asignaturaModalLabel">Seleccionar Asignaturas</h5>
                                                    </div>
                                                    <div class="modal-body">

                                                        <table class="table" id="tablaAsignaturas">
                                                            <thead>
                                                                <tr role="row">
                                                                    <th class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Position: activate to sort column ascending">Nombre</th>
                                                                    <th class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Age: activate to sort column ascending">Acción</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>

                                                                <?php
                                                                include "../config/conexion.php";
                                                                $sql = "SELECT * FROM asignatura where estado='ACTIVO'";
                                                                $stmt = $conexion->prepare($sql);
                                                                $stmt->execute();
                                                                $result = $stmt->get_result();
                                                                $asignaturasMap = array(); // Agregar esta línea
                                                                $sql = "SELECT * FROM asignatura where estado='ACTIVO'";
                                                                $stmt = $conexion->prepare($sql);
                                                                $stmt->execute();
                                                                $result = $stmt->get_result();
                                                                $asignaturasMap = array(); // Inicializar el mapeo aquí
                                                                while ($fila = $result->fetch_assoc()) {
                                                                    $idAsignatura = $fila['idAsignatura'];
                                                                    $nombreAsignatura = $fila['nombreAsignatura'];
                                                                    $asignaturasMap[$idAsignatura] = $nombreAsignatura;

                                                                    ?>
                                                                
                                                                        <tr scope="row">
                                                                            <td style="text-align: center;">
                                                                                <font style="vertical-align: inherit;">
                                                                                    <font style="vertical-align: inherit;"><?php echo $nombreAsignatura; ?></font>
                                                                                </font>
                                                                            </td>
                                                                            <td style="width: 40px; vertical-align: middle;">
                                                                                <input type="checkbox" class="asignatura-checkbox" value="<?php echo $idAsignatura; ?>">
                                                                            </td>
                                                                        </tr>
                                                                    <?php
                                                                } ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <div class="modal-footer">
                                                    
                                                        <button type="button" class="btn btn-success" id="guardarCerrarBtn">Guardar y Cerrar</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-6">
                           
                            <div class="col-md-12 col-sm-12">
                                <div class="x_panel">
                                    <div class="x_title">
                                        <h2><img src="../img/sistema/area.png" width="50" height="50" /> &nbsp&nbspOTROS</h2>

                                        <div class="clearfix"></div>
                                    </div>
                                    <div class="x_content">
                                        <div class="form-group row">
                                            <div class="col-md-12">

                                                <div class="col-md-12">
                                                    <label class="control-label">Instituciòn de trabajo o estudio<span class="required"></span>
                                                    </label>
                                                </div>

                                                <div class="col-md-12  form-group has-feedback" style="display: flex; justify-content: center;  ">
                                                    <input type="text" class="form-control has-feedback-left" name="lugarTrabajo" id="lugarTrabajo" placeholder="Instituto Dr. Servelio Navarrete" value="<?php echo $lugarTrabajo; ?>">
                                                    <span class="fa fa-building form-control-feedback left" aria-hidden="true"></span>
                                                </div>

                                                <div class="col-md-12">
                                                    <label class="control-label">Indicaciones sobre alguna Enfermedad? <span class="required"></span>
                                                    </label>
                                                </div>


                                                <div class="col-md-12  form-group has-feedback" style="display: flex; justify-content: center;  ">
                                                    <textarea style=" resize:none; text-align: left;" class="form-control" placeholder="Que enfremedad Padese Medicamentos en caso de emergencia" name="detallePadecimientos" id="detallePadecimientos" rows="4"><?php echo $detallePadecimientos; ?></textarea>

                                                </div>

                                                <?php if (!$id == null) { ?>

                                                        <div class="card-box table-responsive">

                                                            <div id="datatable_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap no-footer">

                                                                <div class="row">
                                                                    <div class="col-sm-12">
                                                                        <table id="datatable" style="background-color:#fff; " class="table table-striped table-bordered dataTable no-footer" style="width: 100%;" role="grid" aria-describedby="datatable_info">

                                                                            <thead>
                                                                                <tr role="row">
                                                                                    <th class="sorting_asc" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-sort="ascending" aria-label="Name: activate to sort column descending">Nº</th>
                                                                                    <th class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Position: activate to sort column ascending">Numero Telefonico</th>

                                                                                    <th class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Age: activate to sort column ascending">Acción</th>
                                                                                </tr>
                                                                            </thead>


                                                                            <tbody>
                                                                                <?php
                                                                                include "../config/conexion.php";


                                                                                $correlativo = 1;
                                                                                $sql = "SELECT * FROM telefonos WHERE idEstudiantes=? ";
                                                                                $stmt = $conexion->prepare($sql);
                                                                                $stmt->bind_param('s', $id);
                                                                                $stmt->execute();
                                                                                $result = $stmt->get_result();
                                                                                while ($fila = $result->fetch_assoc()) {
                                                                                    ?>
                                                                                        <tr scope="row">
                                                                                            <th scope="row" style="text-align: center;">
                                                                                                <?php echo $correlativo++; ?>
                                                                                            </th>
                                                                                            <td style="text-align: center;">
                                                                                                <font style="vertical-align: inherit;">
                                                                                                    <font style="vertical-align: inherit;"><?php echo $fila['numero']; ?></font>
                                                                                                </font>
                                                                                            </td>
                                                                                            <td style="text-align: center;">
                                                                                                <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#edit<?php echo ($fila['idTelefono']) ?>"><img src="../img/sistema/editar.png" width="25" height="25" /></button>
                                                                                                <button type="button" class="btn btn-danger btn-sm" onclick="eliminarTelefonos('<?php echo ($fila['idTelefono']); ?>')"><img src="../img/sistema/eliminar.png" width="25" height="25" /></button>

                                                                                                <?php include("../Modals/modalTelefonoEstudianteEdit.php") ?>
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


                                                <?php } ?>
                                                <div class="col-md-6">
                                                </div>
                                            </div>

                                        </div>

                                    </div>
                                </div>
                            </div>
                            
                        </div>

                    </div>

                    <div class="form-group row">

                        <div class="col-md-12" style="display: flex; justify-content: center;">
                            <button type="button" class="btn btn-success" onclick="validar()"><?php if (empty($id)) { ?> Guardar <?php } else { ?>
                                        Actualizar <?php } ?></button>
                            <button type="button" class="btn btn-light" onclick="document.location.href='registroEstudiante.php';">Cancelar</button>


                        </div>
                        <button type="button" class="btn btn-success" data-toggle="tooltip" data-placement="top" title="Regresar a Inicio" style="position: relative; left:20px;"><img src="../img/sistema/flecha.png" width="30" height="30" onclick="document.location.href='index.php';">
                        </button>

                    </div>

                </div>

                <!-- tabla-->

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


                            <div id="datatable-fixed-header_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap no-footer">
                                <div class="row">
                                    <div class="col-md-12">
                                        <table id="datatable-fixed-header" style="background-color:#fff;" class="table table-striped table-bordered dataTable no-footer" style="width:100%" role="grid" aria-describedby="datatable-fixed-header_info">

                                            <thead>
                                                <tr role="row">
                                                    <th style='text-align: center;' class="sorting_asc" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-sort="ascending" aria-label="Name: activate to sort column descending">Codigo</th>
                                                    <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Position: activate to sort column ascending">Nombre Completo</th>
                                                    <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Age: activate to sort column ascending">Estado</th>
                                                    <th style='text-align: center;' class="sorting" tabindex="0" aria-controls="datatable" rowspan="1" colspan="1" aria-label="Age: activate to sort column ascending">Acción</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                include "../config/conexion.php";


                                                $sql = "SELECT
                                    estudiante.*,CONCAT(estudiante.nombreEstudiante,' ',estudiante.apellidoEstudiante) as nombreCompleto
                                FROM 
                                    estudiante";
                                                $stmt = $conexion->prepare($sql);
                                                $stmt->execute();
                                                $result = $stmt->get_result();
                                                while ($fila = $result->fetch_assoc()) {
                                                    ?>
                                                        <tr scope="row">
                                                            <th scope="row" style="text-align: center;">
                                                                <font style="vertical-align: inherit;">
                                                                    <font style="vertical-align: inherit;"><?php echo $fila['idEstudiante']; ?></font>
                                                                </font>
                                                            </th>
                                                            <td style="text-align: center;">
                                                                <font style="vertical-align: inherit;">
                                                                    <font style="vertical-align: inherit;"><?php echo $fila['nombreCompleto']; ?></font>
                                                                </font>
                                                            </td>

                                                            <td style="text-align: center;  vertical-align: middle;">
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
                                                                <?php } ?>



                                                            </td>

                                                            <td style="width: 40px;  vertical-align: middle;">
                                                                <div class="d-flex justify-content-between">
                                                                    <div class="btn-group" role="group" aria-label="Acciones">
                                                                        <button type="button" class="btn btn-success btn-sm" style=" background-color: transparent !important; border: none;" data-toggle="tooltip" data-placement="top" title="Editar" onclick="editarRecibo('<?php echo $encriptar($fila['idEstudiante']) ?>')"><img src="../img/sistema/editar.png" width="25" height="25" /></button>

                                                                        <?php
                                                                        $sentencia1 = $conexion->prepare("SELECT es.idEstudiante,es.estado FROM estudiante as es WHERE EXISTS (SELECT * FROM prestamoinstrumento as prestamo WHERE ? = prestamo.idEstudiante)");
                                                                        $sentencia1->bind_param('s', $fila['idEstudiante']);
                                                                        $sentencia1->execute();
                                                                        $resultado1 = $sentencia1->get_result();


                                                                        if ($resultado1->fetch_assoc() == 0) {

                                                                            if (strcmp(strval($fila['estado']), "ACTIVO") == 0) { ?>
                                                                                        <button type="button" id="btnBaja" style=" background-color: transparent !important; border: none;" data-toggle="tooltip" data-placement="top" title="Inactivar" name="btnBaja" class="btn btn-info btn-sm" onclick="bajaEstado('<?php echo ($fila['idEstudiante']) ?>')"><img src="../img/sistema/flecha-hacia-abajo.png" width="25" height="25" /></button>

                                                                                <?php }
                                                                            if (strcmp(strval($fila['estado']), "INACTIVO") == 0) { ?>

                                                                                        <button type="button" id="btnAlta" style=" background-color: transparent !important; border: none;" data-toggle="tooltip" data-placement="top" title="Activar" name="btnAlta" class="btn btn-info btn-sm" onclick="altaEstado('<?php echo ($fila['idEstudiante']) ?>')"><img src="../img/sistema/flecha-arriba.png" width="25" height="25" /></button>
                                                                                        <button type="button" id="btn-eliminar" style=" background-color: transparent !important; border: none;" data-toggle="tooltip" data-placement="top" title="Eliminar" name="btn-eliminar" class="btn btn-danger btn-sm" onclick="confirmacionDelete('<?php echo ($fila['idEstudiante']) ?>','<?php echo ($fila['nombreEstudiante']) ?>')"><img src="../img/sistema/eliminar.png" width="25" height="25" /></button>

                                                                            <?php }
                                                                        } else {
                                                                        } ?>



                                                                    </div>

                                                                    <div class="dropdown" style=" display: flex; justify-content: flex-start;">
                                                                        <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="  background-color: rgba(0, 150, 20, 0.1); border: black;" data-toggle="tooltip" data-placement="top" title="Mas Acciones">
                                                                            <img src="../img/sistema/mas.png" width="25" height="25" />
                                                                        </button>

                                                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">

                                                                            <a class="dropdown-item" style=" background-color: transparent !important; border: none;" data-toggle="modal" data-placement="top" title="Contactos" data-target="#editChildresn<?php echo ($fila['idEstudiante']) ?>"><img src="../img/sistema/telefono.png" width="25" height="25" />&nbsp&nbsp Contactos</a>
                                                                            <a class="dropdown-item" style=" background-color: transparent !important; border: none;" data-toggle="modal" data-placement="top" title="Ver" data-target="#verChildresn<?php echo ($fila['idEstudiante']) ?>"><img src="../img/sistema/detalles.png" width="25" height="25" />&nbsp&nbsp Ver Perfil</a>
                                                                            <a class="dropdown-item" style=" background-color: transparent !important; border: none;" data-toggle="modal" data-placement="top" title="Imprimir" onclick="imprimir('<?php echo $encriptar($fila['idEstudiante']) ?>')"><img src="../img/sistema/verForma.png" width="25" height="25" />&nbsp&nbsp Imprimir</a>

                                                                        </div>


                                                                    </div>
                                                                </div>

                                                                <?php include("../Modals/modalTelefonoEstudiante.php") ?>
                                                                <?php include("../Modals/modalVerEstudiante.php") ?>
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
                        <h2>AYUDA</h2>
                        <ul class="nav navbar-right panel_toolbox">
                            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                            </li>

                        </ul>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                    <div class="help-text">
            <p>Por favor, complete los siguientes campos con la información del estudiante.</p>
        </div>

        <!-- JavaScript para verificar la edad y mostrar datos del responsable si es menor -->

        <!-- Sección de datos del responsable (inicialmente oculta) -->

        <div id="responsibleSection" style="display: none;">
            <!-- ... (campos de datos del responsable) ... -->

            <div class="help-text">
                <p>Si el estudiante es menor de 18 años, complete la siguiente información del responsable.</p>
            </div>
        </div>
                        <div class="clearfix"></div>
                        <div class="clearfix"></div>

                    </div>
                </div>

                <!-- boton de retorno-->

            </div>
            <?php include("../Modals/capFoto.php") ?>
            <script>
                var asignaturasMap = <?php echo json_encode($asignaturasMap); ?>;
            </script>
            <script src="../assets/JSEstudiante.js"></script>
            <?php include("../templates/menuPie.php") ?>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>