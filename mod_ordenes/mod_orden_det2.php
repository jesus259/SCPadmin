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
	$id_req = @$_REQUEST['id_req'];
	$id_req_det = @$_REQUEST['id_req_det'];
	$item = strtoupper($_REQUEST['item']);
	$unidad = strtoupper($_REQUEST['unidad']);
	$cantidad = $_REQUEST['cantidad'];
	$precio = formato_moneda($_REQUEST['precio'],"AMERICANO");
	
	$sql = "UPDATE requisiciones_detalles
			SET item = '$item', unidad = '$unidad', cantidad = '$cantidad', precio = '$precio'
			WHERE id_req_det = $id_req_det";
	//echo $sql;
	
	if(mysqli_query($bd,$sql))
		{
		mensaje("exito","ITEM DE REQUISICION MODIFICADO CON EXITO");
		saltar("reg_orden_det1.php?id_req=$id_req",1000);
		}
	else
		{
		mensaje("error","ERROR AL MODIFICAR EL ITEM DE LA REQUISICION, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
		saltar("reg_orden_det1.php?id_req=$id_req",3000);
		}	
	}
?>
</p>
</td>
  </tr>
</table>
</body>
</html>