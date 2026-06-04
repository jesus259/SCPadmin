<?php

function total_factura($id_movimiento,$campo)
	{
	global $bd;
	$retorno = 0;
	$base = 0;
	$exento = 0;
	$monto_iva = 0;
	$total = 0;
	
	$sql = "SELECT * FROM facturas WHERE id_movimiento = $id_movimiento ORDER BY id_factura ASC";
	$res = mysqli_query($bd,$sql);
	
while($row=mysqli_fetch_array($res))
	{
	$base = $base + $row["base"];
	$exento = $exento + $row["exento"];
	$monto_iva = $monto_iva + $row["monto_iva"];
	$total = $total + $row["total"];
	}
	
	switch($campo)
			{
			case 'base': $retorno = $base; break;
			case 'exento': $retorno = $exento; break;
			case 'monto_iva': $retorno = $monto_iva; break;
			case 'total': $retorno = $total; break;
			}
	return $retorno;
}
?>