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


if(isset($_REQUEST['modificar']))
	{
	$id_banco = @$_REQUEST['id_banco'];
	$banco = @$_REQUEST['banco'];
	$nro_cuenta = @$_REQUEST['nro_cuenta'];
	$tipo_cuenta = @$_REQUEST['tipo_cuenta'];
	$asignacion = @strtoupper($_REQUEST['asignacion']);

	$sql = "UPDATE bancos SET banco = '$banco', nro_cuenta = '$nro_cuenta', tipo_cuenta = '$tipo_cuenta', asignacion = '$asignacion' WHERE id_banco = '$id_banco'";
	//echo $sql;
	
	if(mysqli_query($bd,$sql))
		{
		mensaje("exito","BANCO MODIFICADO CON EXITO");
		$retardo = 1000;
		}
	else
		{
		mensaje("error","ERROR AL MODIFICAR EL BANCO, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
		$retardo = 3000;
		//echo $sql;
		}
	saltar("lis_bancos.php",$retardo);
	}
?>
</p>
</td>
  </tr>
</table>
</body>
</html>