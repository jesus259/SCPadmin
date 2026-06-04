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

if(isset($_REQUEST['guardar']))
	{
	$id_movimiento = $_REQUEST['id_movimiento'];
	$id_factura = $_REQUEST['id_factura'];
	
	//Datos de factura
	$fecha = $_REQUEST['fecha'];
	$nro_factura = $_REQUEST['nro_factura'];
	$nro_control = strtoupper($_REQUEST['nro_control']);
	$base = formato_moneda($_REQUEST['base'],"AMERICANO");
	$exento = formato_moneda($_REQUEST['exento'],"AMERICANO");
	$por_iva = $_REQUEST['por_iva'];
	
	//Calculos
	$monto_iva = redondear(($por_iva/100)*$base);
	$total = $base + $exento + $monto_iva;

	$sql = "UPDATE facturas SET
			fecha = '$fecha',
			nro_control = '$nro_control',
			nro_factura = '$nro_factura',
			base = $base,
			exento = $exento,
			por_iva = $por_iva,
			monto_iva = $monto_iva,
			total = $total		
			WHERE id_factura = $id_factura";

	if(mysqli_query($bd,$sql))
		{
		mensaje("exito","EL PAGO SE HA ACTUALIZADO EXITOSAMENTE");
		saltar("reg_factura1.php?id_movimiento=$id_movimiento",3000);
		}
	else
		{
		mensaje("error","ERROR AL ACTUALIZAR EL PAGO, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA $sql");
		saltar("reg_factura1.php?id_movimiento=$id_movimiento",3000);
		}	
	}

?>
</p>
</td>
  </tr>
</table>
</body>
</html>