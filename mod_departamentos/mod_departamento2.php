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
	$id_departamento = @$_REQUEST['id_departamento'];
	$departamento = @$_REQUEST['departamento'];
	$referencia = @$_REQUEST['referencia'];

	$sql = "UPDATE departamentos SET departamento = '$departamento', referencia = '$referencia' WHERE id_departamento = '$id_departamento'";
	//echo $sql;
	
	if(mysqli_query($bd,$sql))
		{
		mensaje("exito","DEPARTAMENTO MODIFICADO CON EXITO");
		saltar("lis_departamentos.php",2000);
		}
	else
		{
		mensaje("error","ERROR AL MODIFICAR EL DEPARTAMENTO, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
		saltar("lis_departamentos.php",3000);
		}	
	}
?>
</p>
</td>
  </tr>
</table>
</body>
</html>