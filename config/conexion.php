<?php 
$contrasena = "sistema1_fundeartes_BD";
$usuario = "sistema1_fundeartes_BD";
$nombre_bd = "sistema1_fundeartesDB";

//$contrasena = "";
//$usuario = "root";
//$nombre_bd = "fundeartes_db";



$conexion = new mysqli('localhost', $usuario, $contrasena, $nombre_bd);

if ($conexion->connect_errno) {
    echo "Error de conexion";
}
include "mcript.php";
?>