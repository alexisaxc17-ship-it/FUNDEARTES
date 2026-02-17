<?php
include("../config/conexion.php");
session_start();

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
    exit;
} else {
    $iduser = $_SESSION['id_usuario'];
    $sql = "SELECT rol.NombreRol, rol.Nivel AS Nivel, usuario.*, empleado.* FROM usuario INNER JOIN rol ON usuario.idRol = rol.idRol INNER JOIN empleado ON usuario.idEmpleado = empleado.idEmpleado WHERE idUsuario='$iduser'";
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
    } else {
        echo '<script>window.location.href = "../controladores/salir.php";</script>';
        exit;
    }
}

date_default_timezone_set('America/El_Salvador');

// Función para realizar un respaldo de la base de datos

?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>
    $(document).ready(function() {
        $("#backupButton").click(function() {
            $.ajax({
                type: "POST",
                url: "../controladores/backup.php", // Reemplaza con el nombre de tu script actual
                data: {
                    backup: true
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Éxito', response.message, 'success');
                        listarBackups();
                    } else {
                        Swal.fire('Error', 'Error al realizar el backup', 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Error de conexión', 'error');
                }
            });
        });

        function listarBackups() {
            $.ajax({
                type: "POST",
                url: "../controladores/backup.php", // Ajusta la ruta según la estructura de tu proyecto
                data: {
                    listar: true
                },
                dataType: 'json',
                success: function(response) {
                     console.log("Respuesta exitosa:", response);

                    if (response.success) {
                        mostrarListaBackups(response.backups);
                    } else {
                        Swal.fire('Error', 'Error al obtener la lista de backups', 'error');
                    }
                },
                error: function(xhr, status, error) {
                     console.log("Error en la solicitud AJAX:", status, error);
                    Swal.fire('Error', 'Error de conexión', 'error');
                }
            });
        }

        function mostrarListaBackups(backups) {
            console.log("Mostrando lista de backups:", backups);

            $("#listaBackups").empty();

            backups.forEach(function(backup) {
                var listItem = $("<li>").text(backup);
                var downloadButton = $("<button class='btn btn-success' style='margin-left:10px;'>").text("Descargar").click(function() {
                    descargarBackup(backup);
                });
                listItem.append(downloadButton);
                $("#listaBackups").append(listItem);
            });
        }

        function descargarBackup(backup) {
            window.open(backup, '_blank');
        }

        // Llamar a listarBackups al cargar la página
        $(document).ready(function() {
            listarBackups();
        });
    });
</script>


<div class="right_col" role="main">

    <div class="row">
        <div class="x_panel">
            <div class="col-md-12 col-sm-12" style="display: flex; justify-content: center; margin-top: 10px; ">
                <div class="x_content">
                    <div class="col-md-4 col-sm-12" style="display: flex; justify-content: center; margin-top: 10px; ">


                    </div>
                    <div class="col-md-12 col-sm-12" style="display: flex; justify-content: center; margin-top: 10px; ">
                        <form class="col-md-4" method="POST" id="datos" name="datos" id="datos">
                            <input type="hidden" name="usu" id="usu" value="<?php echo $rowUsu['idUsuario']; ?>">


                        </form>

                    </div>
                    <div class="x_title">
                        <h2><img src="../img/sistema/lista.png" width="50" height="50" /> &nbsp&nbspBackup de Base de Datos</h2>

                        <div class="clearfix"></div>
                    </div>

                    
                    <button class="btn btn-success" id="backupButton">Realizar Backup</button>

                    <h2>Backups Disponibles</h2>
                    <ul id="listaBackups"></ul>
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

        <?php include("../templates/menuPie.php")?>