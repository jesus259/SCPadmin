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
	$id_movimiento = @$_REQUEST['id_movimiento'];
	$id_detalle = @$_REQUEST['id_detalle'];
	
	$parametro = parametro($id_movimiento);
	$monto = formato_moneda($_REQUEST['monto'],"AMERICANO");
	$monto = $parametro.$monto;
	
	$sql = "UPDATE movimientos_detalles SET monto = '$monto' WHERE id_detalle = '$id_detalle'";
	//echo $sql;
	
	if(mysqli_query($bd,$sql))
		{
		mensaje("exito","MOVIMIENTO MODIFICADO CON EXITO");
		saltar("reg_movimiento_detalle1.php?id_movimiento=$id_movimiento",1000);
		}
	else
		{
		mensaje("error","ERROR AL MODIFICAR EL MOVIMIENTO, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
		saltar("reg_movimiento_detalle1.php?id_movimiento=$id_movimiento",3000);
		}	
	}
?>
</p>
</td>
  </tr>
</table>
</body>
</html>