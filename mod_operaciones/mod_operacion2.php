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
	$id_operacion = @$_REQUEST['id_operacion'];
	$operacion = @$_REQUEST['operacion'];
	$parametro = @$_REQUEST['parametro'];
	
	$sql = "UPDATE operaciones SET operacion = '$operacion',parametro = '$parametro'
			WHERE id_operacion = '$id_operacion'";
	//echo $sql;
	
	if(mysqli_query($bd,$sql))
		{
		mensaje("exito","TIPO DE OPERACION MODIFICADO CON EXITO");
		saltar("lis_operaciones.php",2000);
		}
	else
		{
		mensaje("error","NO SE HA MODIFICADO EL TIPO DE OPERACION, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
		saltar("lis_operaciones.php",3000);
		}	
	}
?>
</p>
</td>
  </tr>
</table>
</body>
</html>