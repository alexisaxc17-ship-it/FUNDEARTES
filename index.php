<?php
include("config/conexion.php");
include("controladores/enviar_correo.php");

session_start();
if (isset($_SESSION['id_usuario'])) {
	header("Location: view/index.php");
}

//Login

if (isset($_POST["ingresar"])) {
	$usuario = mysqli_real_escape_string($conexion, $_POST['user']);
	$password  = mysqli_real_escape_string($conexion, $_POST['pass']);
	$password_encriptada = $encriptar($password);
	$usuario = strtoupper($usuario);
	$sql = "SELECT
	*,
	rol.Nivel 
FROM
	usuario
	INNER JOIN rol ON usuario.idRol = rol.idRol 
WHERE
	( usuario = '' OR correo ='$usuario' ) 
	AND `contraseña` = '$password_encriptada' 
	AND usuario.estado = 'ACTIVO'
	";
	$resultado = $conexion->query($sql);
	$rows = $resultado->num_rows;
	if ($rows > 0) {
		$rows = $resultado->fetch_assoc();

		if ($rows['verificado'] === '0') { ?>

			<html lang="es">

			<head>

				<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
				<meta charset="utf-8" />
				<meta name="description" content="User login page" />
				<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />

				<title>Inicio de sesión</title>


				<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700&display=swap" rel="stylesheet">
				<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
				<link rel="stylesheet" href="css/style.css">
				<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.20/dist/sweetalert2.min.css">


			</head>

			<script>
				document.addEventListener('DOMContentLoaded', (event) => {

					Swal.fire("Usuario no Verificado", "Revise su corre Electronico", "warning");
					setTimeout("window.location = 'index.php'", 4000);

				});
			</script>

			<body class="img js-fullheight" style="background-image: url(img/bg.jpeg);">
				<section class="ftco-section">
					<div class="container" style=" background-color: rgba(255, 255, 255, 0.3);">
						<div class="row justify-content-center">
							<div class="col-md-6 text-center mb-5">
								<h3 class="heading-section" style="margin-top: 20px;"> — FundeArtes —</h3>

							</div>
						</div>
						<div class="row justify-content-center">
							<div class="col-md-6 col-lg-4">
								<div class="login-wrap p-0">
									<h3 class="mb-4 text-center" style="margin-top: 20px;">Inicio de sesión</h2>
										<form >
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
				<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11.0.20/dist/sweetalert2.all.min.js'></script>
			</body>

			</html>

		<?php
			exit();
		} else {
			if ($rows['Nivel'] === '3'){
				

				$_SESSION['id_usuario'] = $rows['idUsuario'];
				header("Location: view/prestamosTabla.php");

			}else{
				
			$_SESSION['id_usuario'] = $rows['idUsuario'];
			header("Location: view/index.php");
			}
		}
	} else {
		?>

		<html lang="es">

		<head>

			<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
			<meta charset="utf-8" />
			<meta name="description" content="User login page" />
			<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />

			<title>Inicio de sesión</title>


			<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700&display=swap" rel="stylesheet">
			<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
			<link rel="stylesheet" href="css/style.css">
			<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.20/dist/sweetalert2.min.css">


		</head>

		<script>
			document.addEventListener('DOMContentLoaded', (event) => {

				Swal.fire("Datos Incorrectos", "Usuario o Contraseña", "error");
				setTimeout("window.location = 'index.php'", 4000);

			});
		</script>

		<body class="img js-fullheight" style="background-image: url(img/bg.jpeg);">
			<section class="ftco-section">
				<div class="container" style=" background-color: rgba(255, 255, 255, 0.3);">
					<div class="row justify-content-center">
						<div class="col-md-6 text-center mb-5">
							<h3 class="heading-section" style="margin-top: 20px;"> — FundeArtes —</h3>

						</div>
					</div>
					<div class="row justify-content-center">
						<div class="col-md-6 col-lg-4">
							<div class="login-wrap p-0">
								<h3 class="mb-4 text-center" style="margin-top: 20px;">Inicio de sesión</h2>
									<form >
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
			<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11.0.20/dist/sweetalert2.all.min.js'></script>
		</body>

		</html>

	<?php
		exit();
	}
	exit();
}

if (isset($_POST["recuperarpass"])) {
	$correo = mysqli_real_escape_string($conexion, $_POST['correo']);
	$sqlrecuperar = "SELECT * FROM usuario WHERE correo = '$correo' ";
	$resultadoRecupera = $conexion->query($sqlrecuperar);
	$resultado = $resultadoRecupera->num_rows;
	if ($resultado === 0) { ?>
		<html lang="es">

		<head>

			<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
			<meta charset="utf-8" />
			<meta name="description" content="User login page" />
			<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />

			<title>Inicio de sesión</title>


			<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700&display=swap" rel="stylesheet">
			<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
			<link rel="stylesheet" href="css/style.css">
			<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.20/dist/sweetalert2.min.css">


		</head>

		<script>
			document.addEventListener('DOMContentLoaded', (event) => {

				Swal.fire("Datos Incorrectos", "El correo no pertenece a ningun usuario", "error");
				setTimeout("window.location = 'index.php'", 4000);

			});
		</script>

		<body class="img js-fullheight" style="background-image: url(img/bg.jpeg);">
			<section class="ftco-section">
				<div class="container" style=" background-color: rgba(255, 255, 255, 0.3);">
					<div class="row justify-content-center">
						<div class="col-md-6 text-center mb-5">
							<h3 class="heading-section" style="margin-top: 20px;"> — FundeArtes —</h3>

						</div>
					</div>
					<div class="row justify-content-center">
						<div class="col-md-6 col-lg-4">
							<div class="login-wrap p-0">
								<h3 class="mb-4 text-center" style="margin-top: 20px;">Inicio de sesión</h2>
									<form >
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
			<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11.0.20/dist/sweetalert2.all.min.js'></script>
		</body>

		</html>

	<?php
		exit();
	} else {
		$user = $resultadoRecupera->fetch_assoc();

		$correo = $user['correo'];
		$token = $user['Token'];
		$nombre = $user['usuario'];

		$para_usuario =	$correo;
		$asunto = '@FundeArtes Cambio de contraseña';
		$mensaje = 'Hola ' . $nombre . ' Has pedido un cambio de contraseña!
			<br/>
			Por favor hacer click en el link para cambiar tu contraseña:
			<br/>
			<a href="https://fundeartes.sistemascsc.com/controladores/recuperar.php?correo=' . $correo . '&token=' . $token . ' "><b> Click aqui para Cambiar Password</b></a>';

		sendEmail($para_usuario, $asunto, $mensaje);

	
		echo '<html lang="es">
	<head>
		<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
		<meta charset="utf-8" />
		<meta name="description" content="User login page" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
		<title>Inicio de sesión</title>
		<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700&display=swap" rel="stylesheet">
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
		<link rel="stylesheet" href="css/style.css">
		<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.20/dist/sweetalert2.min.css">
	</head>
	<script>
		document.addEventListener("DOMContentLoaded", (event) => {
			Swal.fire("'.$correo.'", "Se ha enviado un link de confirmación para completar el cambio de contraseña!", "info");
			setTimeout("window.location = \'index.php\'", 4000);
		});
	</script>
	<body class="img js-fullheight" style="background-image: url(img/bg.jpeg);">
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

<!doctype html>
<html lang="es">

<head>

	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
	<meta charset="utf-8" />
	<meta name="description" content="User login page" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />

	<title>Inicio de sesión</title>

	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.20/dist/sweetalert2.min.css">
	<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="css/style.css">
</head>

<body class="img js-fullheight" style="background-image: url(img/bg.jpeg);">
	<section class="ftco-section">
		<div class="container" style=" background-color: rgba(255, 255, 255, 0.3);">
			<div class="row justify-content-center">
				<div class="col-md-6 text-center mb-5">
					<h3 class="heading-section" style="margin-top: 20px;"> — FundeArtes —</h3>

				</div>
			</div>
			<div class="row justify-content-center">
				<div class="col-md-6 col-lg-4">
					<div class="login-wrap p-0">
						<h3 class="mb-4 text-center" style="margin-top: 20px;">Inicio de sesión</h2>
							<form action="<?php $_SERVER["PHP_SELF"]; ?>" method="POST">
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

	<div class="modal fade" id="recuperar" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header" style="background-color: rgba(44, 188, 133,0.3)">
					<h5 class="modal-title" id="exampleModalLabel">Confirma tu correo Electronico para continuar...</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<form action="<?php $_SERVER["PHP_SELF"]; ?>" method="POST">
						<div class="form-group" style="margin-top: 20px;">
							<input type="email" name="correo" required />
							<span class="prueba">Correo Electronico</span>

						</div>


				</div>
				<div class="modal-footer" style="background-color: rgba(44, 148, 133,0.2)">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
					<button type="submit" name="recuperarpass" class="width-35 pull-right btn btn-sm btn-danger">
						<i class="ace-icon fa fa-lightbulb-o"></i>
						<span class="bigger-110">Enviar</span>
					</button>
				</div>
				</form>
			</div>
		</div>
	</div>

	<script src="js/jquery.min.js"></script>
	<script src="js/popper.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/main.js"></script>
</body>

</html>