<?php
include("../config/conexion.php");
session_start();
if (isset($_GET["email"]) && !empty($_GET["email"]) and isset($_GET["token"]) && !empty($_GET["token"])) {
	$correo = mysqli_real_escape_string($conexion, $_GET['email']);
	$token  = mysqli_real_escape_string($conexion, $_GET['token']);

	$sql = "SELECT * FROM usuario WHERE correo = '$correo' AND Token = '$token' AND verificado = 0 ";
	$resultado = $conexion->query($sql);
	$rows = $resultado->num_rows;
	if ($rows === 0) {
		echo "<script>
				alert('Tu cuenta ya fue activada o la URL es incorrecta!');
				window.location = 'view/index.php';
		</script>";
	} else {
		$sqlA = "UPDATE usuario SET verificado = '1' WHERE correo='$correo'";
		$resultadoA = $conexion->query($sqlA);
?>
		<!DOCTYPE html>
		<html>

		<head>
			<!-- Resto de tus etiquetas head -->
			<script src='../assets/plugins/SweetAlert/dist/sweetalert2.all.min.js'></script>
			<script>
				document.addEventListener('DOMContentLoaded', (event) => {
					let timerInterval
					Swal.fire({
						title: 'Usuario Verificado Con Exito',
						timer: 2000,
						didOpen: () => {
							Swal.showLoading()
							const b = Swal.getHtmlContainer().querySelector('b')
							timerInterval = setInterval(() => {
								b.textContent = Swal.getTimerLeft()
							}, 100)
						},
						willClose: () => {
							clearInterval(timerInterval)
							setTimeout(() => {
								window.location = '../index.php';
							}, 500);
						}
					}).then((result) => {
						if (result.dismiss === Swal.DismissReason.timer) {}
					})

				});
			</script>
		</head>

		<body>
			<!-- Cuerpo de tu página si es necesario -->
		</body>

		</html>
<?php
	}
} else {
	echo "<script>
				alert('La URL contiene información incorrecta!');
				window.location = 'view/index.php';
		</script>";
}
?>