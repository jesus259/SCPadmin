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

$departamento = strtoupper($_REQUEST['departamento']);
$referencia = strtoupper($_REQUEST['referencia']);

	$sql = "INSERT INTO departamentos (departamento, referencia) VALUES ('$departamento','$referencia')";
	$res = mysqli_query($bd,$sql);		
	
	if($res)
		{
		mensaje("exito","DEPARTAMENTO REGISTRADO CON EXITO");
		saltar("lis_departamentos.php",1000);
		}
	else
		{
		mensaje("error","NO SE HA REGISTRADO EL DEPARTAMENTO, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
		saltar("lis_departamentos.php",3000);
		//echo $sql;
		}
?>
</p></td>
  </tr>
</table>
</body>