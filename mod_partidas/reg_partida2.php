<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
?>

<html>
<head>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<body>
<table width="100%" height="100%" >
  <tr>
    <td>
<p align="center">
<?php

$act = $_REQUEST['act'];
$par = $_REQUEST['par'];
$gen = $_REQUEST['gen'];
$esp = $_REQUEST['esp'];
$sub = $_REQUEST['sub'];
$cod_partida = $act.$par.$gen.$esp.$sub;

$partida = strtoupper(quitar_acentos($_REQUEST['partida']));

	$sql = "INSERT INTO partidas (cod_partida, partida) VALUES ('$cod_partida','$partida')";
	$res = mysqli_query($bd,$sql);		
	
	if($res)
		{
		mensaje("exito","PARTIDA REGISTRADO CON EXITO");
		saltar("lis_partidas.php",1000);
		}
	else
		{
		mensaje("error","NO SE HA REGISTRADO EL PARTIDA, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
		saltar("lis_partidas.php",3000);
		}
?>
</p></td>
  </tr>
</table>
</body>