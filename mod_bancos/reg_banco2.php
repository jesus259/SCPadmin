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

$banco = strtoupper($_REQUEST['banco']);
$nro_cuenta = $_REQUEST['nro_cuenta'];
$tipo_cuenta = $_REQUEST['tipo_cuenta'];
$asignacion = strtoupper($_REQUEST['asignacion']);

	$sql = "INSERT INTO bancos (banco, nro_cuenta, tipo_cuenta, asignacion) VALUES ('$banco','$nro_cuenta','$tipo_cuenta','$asignacion')";
	$res = mysqli_query($bd,$sql);		
	
	if($res)
		{
		mensaje("exito","BANCO REGISTRADO CON EXITO");
		$retardo = 1000;
		}
	else
		{
		mensaje("error","ERROR AL REGISTRAR EL BANCO, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
		//echo $sql;
		}
	saltar("lis_bancos.php",$retardo);
?>
</p></td>
  </tr>
</table>
</body>