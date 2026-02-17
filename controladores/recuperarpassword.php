<?php
include("../config/conexion.php");

session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	if ($_POST['pass'] === $_POST['passRepit']) {
		$conexion->query("START TRANSACTION");
		$password  = mysqli_real_escape_string($conexion, $_POST['pass']);
		$password_nuevo = $encriptar($password);

		$correo = mysqli_real_escape_string($conexion, $_POST['correo']);
		$token = mysqli_real_escape_string($conexion, $_POST['token']);
		$token_n = sha1(rand(0, 1000));
		$resultado = $conexion->prepare("UPDATE usuario SET contraseña = ?, Token = ? WHERE correo = ? and Token = ? ");
		$resultado->bind_param('ssss', $password_nuevo, $token_n, $correo, $token);
		if ($resultado->execute()) {
			$conexion->commit();
			$response = ["SI", "Datos Actualizados"];
		} else {
			$conexion->rollback();
			$response = ["NO", "Error de Almacenamiento"];
		}
	} else {
		
	}
	echo json_encode($response);
}
