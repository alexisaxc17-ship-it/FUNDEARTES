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
    if ($rowUsu['verificado'] == '1' && strcmp($rowUsu['estado'],"ACTIVO") == 0 ) { 
        if ($rowUsu['Nivel'] === '1') {
            include("../templates/MenuSuperior1.php");
        } else if ($rowUsu['Nivel'] === '2') {
            include("../templates/MenuSuperior2.php");
        } else if ($rowUsu['Nivel'] === '3') {
            include("../templates/MenuSuperior3.php");
        }
    
        
 
    } else {?>
        <script>
            location.href = '../controladores/salir.php';
        </script> <?php exit;
    }
}

?>
<div class="right_col" role="main">

    <!-- top tiles -->
    <div class="row" style="display: inline-block;">
        <div class="tile_count">



            <h3>SISTEMA DE FUNDEARTE</h3>




        </div>

        <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
            <ol class="carousel-indicators">
                <li style="background-color: black;" data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                <li style="background-color: black;" data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                <li style="background-color: black;" data-target="#carouselExampleIndicators" data-slide-to="2"></li>
            </ol>
            <div class="carousel-inner" style="width: 1660px; height: 830px;">
                <div class="carousel-item active">
                    <img class="d-block w-100" src="../img/bg1.jpg">
                </div>
                <div class="carousel-item">
                    <img class="d-block w-100" src="../img/bg.jpg" alt="Second slide">
                </div>
                <div class="carousel-item">
                    <img class="d-block w-100" src="../img/bg.jpeg" width="400px" height="800px" alt="Third slide">
                </div>
            </div>
            <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </a>
        </div>

    </div>
    <!-- /top tiles -->




</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

<?php include("../templates/menuPie.php") ?>