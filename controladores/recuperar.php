<?php
include("../config/conexion.php");
session_start();
if (isset($_GET['correo']) && !empty($_GET['correo']) and isset($_GET['token'])  && !empty($_GET['token'])) {
	$correo = mysqli_real_escape_string($conexion, $_GET['correo']);
	$token = mysqli_real_escape_string($conexion, $_GET['token']);

	$sqlrecuperar = "SELECT * FROM usuario WHERE correo= '$correo' AND Token='$token'";
	$resultadoRecupera = $conexion->query($sqlrecuperar);
	$resultado = $resultadoRecupera->num_rows;
	$fila=$resultadoRecupera->fetch_assoc();
	if ($resultado === 0) {
		echo '<html lang="es">
		<head>
			<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
			<meta charset="utf-8" />
			<meta name="description" content="User login page" />
			<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
			<title>Inicio de sesión</title>
			<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700&display=swap" rel="stylesheet">
			<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
			<link rel="stylesheet" href="../css/style.css">
			<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.20/dist/sweetalert2.min.css">
		</head>
		<script>
			document.addEventListener("DOMContentLoaded", (event) => {
				Swal.fire("Error", "Has ingresado a una URL invalida para cambiar contraseña", "error");
				setTimeout("window.location = \'../index.php\'", 4000);
			});
		</script>
		<body class="img js-fullheight" style="background-image: url(../img/bg.jpeg);">
			<section class="ftco-section">
				<div class="container" style="background-color: rgba(255, 255, 255, 0.3);">
					<div class="row justify-content-center">
						<div class="col-md-6 text-center mb-5">
							<h3 class="heading-section" style="margin-top: 20px;"> — FundeArtes —</h3>
						</div>
					</div>
					<div class="row justify-content-center">
						<div class="col-md-6 col-lg-4">
							<div class="login-wrap p-0">
								<h3 class="mb-4 text-center" style="margin-top: 20px;">Inicio de sesión</h3>
								<form>
									<fieldset>
										<div class="form-group" style="margin-top: 20px;">
											<input type="text" name="user" id="user" required>
											<span class="prueba">Usuario o Correo Electronico</span>
										</div>
										<div class="form-group" style="margin-top: 20px;">
											<input name="pass" id="pass" type="password" required>
											<span class="prueba">Contraseña</span>
											<span toggle="#password-field" class="fa fa-fw fa-eye field-icon toggle-password"></span>
										</div>
										<div class="form-group" style="margin-top: 60px;">
											<button type="submit" name="ingresar" id="ingresar" class="form-control btn btn-primary submit px-3">Entrar</button>
										</div>
									</fieldset>
								</form>
								<div class="form-group d-md-flex">
									<div class="w-50">
										<label class="checkbox-wrap checkbox-primary">Recuerdame
											<input type="checkbox" checked>
											<span class="checkmark"></span>
										</label>
									</div>
									<div class="w-50 text-md-right">
										<a href="#" data-toggle="modal" data-target="#recuperar" data-whatever="@mdo" style="color: #fff">Recuperar contraseña</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
			<script src="js/jquery.min.js"></script>
			<script src="js/popper.js"></script>
			<script src="js/bootstrap.min.js"></script>
			<script src="js/main.js"></script>
			<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.20/dist/sweetalert2.all.min.js"></script>
		</body>
	</html>';
	
			exit();
	}
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
	<meta charset="utf-8" />
	<meta name="description" content="User login page" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
	<link rel="icon" href="../img/sistema/letra-f.png" type="image/png" />
	<title>Cambio de Contraseña</title>

	
	<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.20/dist/sweetalert2.min.css">
	<link rel="stylesheet" href="../css/style.css">

</head>

<body class="img js-fullheight" style="background-image: url(../img/bg.jpeg);">
	<section class="ftco-section">
		<div class="container" style=" background-color: rgba(255, 255, 255, 0.3);">
			<div class="row justify-content-center">
				<div class="col-md-6 text-center mb-5">
					<h3 class="heading-section" style="margin-top: 20px;"> — FundeArtes —</h3>
					<br>
					<h1 class="heading-section" style="margin-top: 20px;">Bienvenid@ <br><?= $fila['usuario'] ?></h1>

				</div>
			</div>
			<div class="row justify-content-center">
				<div class="col-md-6 col-lg-4">
					<div class="login-wrap p-0">
						<h3 class="mb-4 text-center" style="margin-top: 20px;">Ajustes de Acceso</h2>
							<form>
								<fieldset>

									<div class="form-group" style="margin-top: 20px;">
										<input autocomplete="off" id="pass" name="pass" onkeyup="checkPasswordStrength(this.value)" onblur="hideStrength()" type="password" required>
										<span class="prueba">Contraseña</span>

										<div class="col-md-6 col-sm-6">
											<div class="progress-bar" id="password-strength" style="display: none; margin-top: 5px;"></div>
										</div>
										<div class="col-md-6 col-sm-6">
											<div id="password-strength-text" class="strength-text" style="display: none; margin-top: 5px;">Nivel de fortaleza: Muy Débil</div>

										</div>

									</div>
									<div class="form-group" style="margin-top: 20px;">
										<input autocomplete="off" type="password" id="passRepit" name="passRepit"onkeyup="checkPasswordMatch()" onblur="hideStrength()"  required>
										<span class="prueba">Confirmar Contraseña</span>

										<div class="col-md-6 col-sm-6">
											<div class="progress-bar" id="password-match" style="display: none; margin-top: 5px;"></div>
										</div>
										<div class="col-md-6 col-sm-6">
											<div id="password-match-text" class="match-text" style="display: none; margin-top: 5px;"></div>

										</div>
									</div>

									<div class="form-group" style="margin-top: 20px;">
										<input type="hidden" name="correo" id="correo" value="<?= $correo ?>">
										<input type="hidden" name="token" id="token" value="<?= $token ?>"><br />
										<button type="button"  name="ingresar" id="ingresar" onclick="validar()" class="form-control btn btn-primary submit px-3">       Actualizar</span></button>
									</div>
									<div class="space"></div>

								
									</div>
								</fieldset>
							</form>
					</div>
				</div>
			</div>
		</div>
	</section>
	
	<script src="../js/jquery.min.js"></script>
	<script src="../js/popper.js"></script>
	<script src="../js/bootstrap.min.js"></script>
	<script src="../js/main.js"></script>
	<script src="../assets/JSRecuperar.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.20/dist/sweetalert2.all.min.js"></script>

</body>

</html>