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
	//Datos de factura
	$fecha = $_REQUEST['fecha'];
	$nro_factura = $_REQUEST['nro_factura'];
	$nro_control = strtoupper($_REQUEST['nro_control']);
	//Calculos
	$base = formato_moneda($_REQUEST['base'],"AMERICANO");
	$exento = formato_moneda($_REQUEST['exento'],"AMERICANO");
	$por_iva = $_REQUEST['por_iva'];
	$monto_iva = redondear(($por_iva/100)*$base);
	$total = $base + $exento + $monto_iva;
			
	$sql = "INSERT INTO facturas (id_movimiento, fecha, nro_factura, nro_control, base, exento, por_iva, monto_iva, total) 
			VALUES ($id_movimiento,'$fecha','$nro_factura','$nro_control',$base,$exento,$por_iva,$monto_iva,$total)";
	$res = mysqli_query($bd,$sql);
		
	if($res)
		{
		mensaje("exito","FACTURA REGISTRADA CON EXITO");
		saltar("reg_factura1.php?id_movimiento=$id_movimiento",1000);
		}
	else
		{
		mensaje("error","NO SE HA REGISTRADO LA FACTURA, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
		saltar("reg_factura1.php?id_movimiento=$id_movimiento",3000);
		//echo $sql;
		}
}
?>
</p></td>
  </tr>
</table>
</body>