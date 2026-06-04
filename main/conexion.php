<?php
include("../entidad/config.php");
if(!isset($_SESSION)){session_start();}	
// Conexion a la base de datos configuración
	$conf = mysqli_connect('localhost', 'root', '',$prefijo.'conf') or die ("No se puede conectar a la configuracion del sistema");
	mysqli_query($conf,"SET NAMES utf8");
	

// Conexion a la base de datos del periodo
	@$bd_base = $_SESSION['bd_base'];
	$bd = mysqli_connect('localhost', 'root', '', $bd_base) or die ("No se puede conectar a la base de datos del periodo");
	mysqli_query ($bd,"SET NAMES utf8");	

?>