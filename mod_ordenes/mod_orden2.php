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
    <td align="center">
    <?php

if(isset($_REQUEST['modificar']))
	{
	$id_req = $_REQUEST['id_req'];		
	$fecha_orden = $_REQUEST['fecha_orden'];
	$id_beneficiario = $_REQUEST['id_beneficiario'];	
	$concepto = strtoupper($_REQUEST['concepto']);
	
	$sql = "UPDATE requisiciones SET fecha_orden = '$fecha_orden', id_beneficiario = $id_beneficiario, concepto = '$concepto' WHERE id_req = $id_req";
	//echo $sql;
	
	if(mysqli_query($bd,$sql))
		{
		mensaje("exito","ORDEN MODIFICADA CON EXITO");
		saltar("reg_orden_det1.php?id_req=$id_req",1000);
		}
	else
		{
		mensaje("error","ERROR AL MODIFICAR LA ORDEN, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
		//echo $sql;
		volver(3000);
		}	
	}
?>
</td>
  </tr>
</table>
</body>
</html>