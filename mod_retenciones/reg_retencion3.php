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

if(isset($_REQUEST['registrar']))
	{
	$id_movimiento = $_REQUEST['id_movimiento'];
	$id_partida = $_REQUEST['id_partida'];
	$partida = $_REQUEST['partida'];
	$por_retencion = $_REQUEST['por_retencion'];
	$por_retencion2 = $por_retencion/100;
	$base = formato_moneda($_REQUEST['base'],"AMERICANO");
	$monto = redondear($base*$por_retencion2);

	$sql = "INSERT INTO movimientos_detalles (id_movimiento, id_partida, base, por_retencion, monto)
			VALUES ('$id_movimiento','$id_partida','$base','$por_retencion','$monto')";
	$res = mysqli_query($bd,$sql);
		
	if($res)
		{
		mensaje("exito","RETENCION REGISTRADA CON EXITO");
		saltar("reg_retencion1.php?id_movimiento=$id_movimiento",1000);
		}
	else
		{
		mensaje("error","NO SE HA REGISTRADA LA RETENCION, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
		saltar("reg_retencion1.php?id_movimiento=$id_movimiento",3000);
		echo $sql;
		}
}
?>
</p></td>
  </tr>
</table>
</body>