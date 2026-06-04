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
	$id_req = $_REQUEST['id_req'];		
	$fecha_req = $_REQUEST['fecha_req'];
	$id_departamento = $_REQUEST['id_departamento'];	
	$concepto = strtoupper($_REQUEST['concepto']);
	
	$sql = "UPDATE requisiciones SET fecha_req = '$fecha_req', id_departamento = $id_departamento, concepto = '$concepto' WHERE id_req = $id_req";
	//echo $sql;
	
	if(mysqli_query($bd,$sql))
		{
		mensaje("exito","REQUISICION MODIFICADA CON EXITO");
		saltar("reg_req_det1.php?id_req=$id_req",1000);
		}
	else
		{
		mensaje("error","ERROR AL MODIFICAR LA REQUISICION, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
		saltar("reg_req_det1.php?id_req=$id_req",3000);
		}	
	}
?>
</p>
</td>
  </tr>
</table>
</body>
</html>