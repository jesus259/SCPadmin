<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

if(isset($_REQUEST['fecha1']))
	{$fecha1 = $_REQUEST['fecha1'];}
else
	{$fecha1 = sistema('periodo_inicio');}
	
if(isset($_REQUEST['fecha2']))
	{$fecha2 = $_REQUEST['fecha2'];}
else
	{$fecha2 = fecha_hoy();}
?>

<html>
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<link rel="stylesheet" media="screen" href="../funciones/calendar.css?random=20051112"></link>
<script type="text/javascript" language="javascript" src="../funciones/calendar.js?random=20060118"></script>
<script type="text/javascript" src="../funciones/funciones.js"></script>
</head>

<script language="javascript">

function val_fechas()
{	
	if(document.getElementById('fecha1').value > document.getElementById('fecha2').value)
		{
		alert("LA FECHA FINAL DEBE SER MAYOR A LA FECHA INICIAL");
		return false;
		}
}

</script>

<body>
<?php
$cont= 0;
$cantidad = 0;
$suma_total = 0;
$suma_base = 0;
$suma_monto_iva = 0;
$suma_monto = 0;
  
@$filtro = $_REQUEST['filtro']; if(empty($filtro)){$filtro = " AND movimientos_detalles.monto > 0 ";}
		
@$fecha1 = $_REQUEST['fecha1']; if(empty($fecha1)){$fecha1 = sistema('periodo_inicio');}
@$fecha2 = $_REQUEST['fecha2']; if(empty($fecha2)){$fecha2 = fecha_hoy();}

@$orden1 = $_REQUEST['orden1']; if(empty($orden1)){$orden1 = 'movimientos.fecha_movimiento';}
@$orden2 = $_REQUEST['orden2']; if(empty($orden2)){$orden2 = 'ASC';}

$sql = "SELECT * FROM movimientos, movimientos_detalles, partidas
		WHERE movimientos.id_movimiento = movimientos_detalles.id_movimiento
		AND movimientos_detalles.id_partida = partidas.id_partida
		AND partidas.partida = 'RETENCION DE IVA'
		$filtro
		AND movimientos.fecha_movimiento BETWEEN '$fecha1' AND '$fecha2'
		ORDER BY $orden1 $orden2";

//echo "<strong>CODIGO SQL: </strong>".$sql."<br>";

$res = mysqli_query($bd,$sql);		
 	
echo "<textarea name='' cols='186' rows='30'>";
			   
while(@$movimiento=mysqli_fetch_array($res)){

$factura = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM facturas WHERE id_movimiento = ".$movimiento["id_movimiento"]));

echo str_replace('-','',sistema('rif')); //RIF ENTIDAD
echo "\t";
echo sistema('periodo').date("m",strtotime($factura["fecha"])); //MES A DECLARAR
echo "\t";
echo $factura["fecha"]; //MES A DECLARAR
echo "\t";
echo "C";
echo "\t";
echo "01";
echo "\t";
echo str_replace('-','',beneficiario($movimiento["id_beneficiario"],'rif_cedula'));
echo "\t";
echo $factura["nro_factura"]; //NRO DE FACTURA
echo "\t";
echo $factura["nro_control"]; //NRO DE CONTROL
echo "\t";
echo $factura["total"]; //TOTAL FACTURA
echo "\t";
echo $factura["base"]; //BASE IMPONIBLE
echo "\t";
echo $movimiento["monto"]; //IVA RETENIDO
echo "\t";
echo "0";
echo "\t";
echo nro_comp($movimiento["id_movimiento"],'RETENCION DE IVA');
echo "\t";
echo $factura["exento"]; //EXENTO DE IVA
echo "\t";
echo $factura["por_iva"]; //PORCENTAJE DE IVA
echo "\t";
echo "0"; //NRO DE EXPEDIETNE
echo "\n"; //SALTO DE LINEA

/*
echo "<tr hei	ght='20'>
			<td align='center'>".$movimiento["id_movimiento"]."</td>
			<td align='center'>".fecha($movimiento["fecha_movimiento"],'corto')."</td>
			<td align='left' title='".operacion($movimiento["id_operacion"])." | ".nro_movimiento($movimiento["id_movimiento"])."'>
			<a href='../mod_movimientos/reg_movimiento_detalle1.php?id_movimiento=".$movimiento["id_movimiento"]."'>
			<strong>".op($movimiento["id_operacion"])." ".$movimiento["nro_movimiento"]."</strong></a></td>
			<td align='left'>".beneficiario($movimiento["id_beneficiario"],'rif_cedula')."</td>
			<td align='left'>".beneficiario($movimiento["id_beneficiario"],'nombre')."</td>
			<td align='right'>".moneda($factura["total"],"NO")."</td>
			<td align='right'>".moneda($factura["base"],"NO")."</td>	
			<td align='right'>".moneda($factura["exento"],"NO")."</td>	
			<td align='right'>".moneda($factura["monto_iva"],"NO")."</td>	
			<td align='center'>".moneda($movimiento["por_retencion"],"NO")."</td>
			<td align='right'>".moneda($movimiento["monto"],"SI")."</td>	
			<td align='center'></td> 	
			</tr>\n
			";
			*/
		
		@$suma_total += $factura["total"];
		@$suma_base += $factura["base"];
		@$suma_exento += $factura["exento"];
		@$suma_monto_iva += $factura["monto_iva"];
		@$suma_monto += $movimiento["monto"];

		@$cantidad++;
		};
echo "</textarea>";
?>
<!--<tr>
    <td width="170" colspan="3"><p align='left'><?php echo "<strong>".$cantidad. " REGISTROS</strong>"?></p></td>
    <td align="right">&nbsp;</td>
    <td align="right">&nbsp;</td>
    <td align="right"><?php echo "<b>".moneda($suma_total,"NO")."</b>" ?></td>
    <td align="right"><?php echo "<b>".moneda($suma_base,"NO")."</b>" ?></td>
    <td align="right"><?php echo "<b>".moneda($suma_exento,"NO")."</b>" ?></td>
    <td align="right"><?php echo "<b>".moneda($suma_monto_iva,"NO")."</b>" ?></td>
    <td width="80" align="right"></td>
    <td width="60" align="right"><?php echo "<b>".moneda($suma_monto,"SI")."</b>" ?></td>
    <td width="10" align="center"></td>
  </tr>
  

</table>  -->
</body> 
</html>