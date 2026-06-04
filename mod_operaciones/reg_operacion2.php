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

$operacion = strtoupper($_REQUEST['operacion']);
$parametro = $_REQUEST['parametro'];

	$sql = "INSERT INTO operaciones (operacion, parametro) VALUES ('$operacion','$parametro')";
	$res = mysqli_query($bd,$sql);		
	
	if($res)
		{
		mensaje("exito","TIPO DE OPERACION REGISTRADO CON EXITO");
		saltar("lis_operaciones.php",1000);
		}
	else
		{
		mensaje("error","NO SE HA REGISTRADO EL TIPO DE OPERACION, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
		saltar("lis_operaciones.php",3000);
		//echo $sql;
		}
?>
</p></td>
  </tr>
</table>
</body>