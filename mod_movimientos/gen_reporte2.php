<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

$time_start = microtime(true);

@$fecha1 = $_REQUEST['fecha1'];
@$fecha2 = $_REQUEST['fecha2'];
@$orden2 = $_REQUEST['orden2'];
if($orden2=="ASC"){$orden3 = "ASCENDENTE";}
else {$orden3 = "DESCENDENTE";}

if(empty($_REQUEST['id_operacion'])){$operacion = "TODOS";}
else {$operacion = operacion($_REQUEST['id_operacion']);}
	
if(empty($_REQUEST['id_beneficiario'])){$beneficiario = "TODOS";}
else {$beneficiario = beneficiario($_REQUEST['id_beneficiario'],'nombre');}
;
?>

<html>
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
</head>

<body>
<table width="100%" align="center">
  <tr>
    <td width="7%"><img src="../entidad/logo_izq.jpg"  height="80"></td>
    <td width="45%" align="center">REPUBLICA BOLIVARIANA DE VENEZUELA<br>
        <?php echo sistema('razon_social') ;?><br>
        <?php echo sistema('ciudad') ;?>, EDO.<?php echo sistema('estado') ;?><br>
        AÑO: <?php echo sistema('periodo'); ?><br>
RIF: <?php echo sistema('rif') ;?></td>
    <td width="39%" align="center">
      <table width="90%" class="bordes">
        <tr>
          <td colspan="2" align="center" bgcolor="#CCCCCC"><strong>REPORTE DE MOVIMIENTOS</strong></td>
        </tr>
        <tr>
          <td width="50%">FECHA INCIO</td>
          <td width="50%" align="right"><?php echo fecha($fecha1,'corto'); ?></td>
        </tr>	
        <tr>
          <td>FECHA CIERRE</td>
          <td align="right"><?php echo fecha($fecha2,'corto'); ?></td>
        </tr>
        <tr>
          <td>ORDEN</td>
          <td align="right"><?php echo $orden3; ?></td>
        </tr>
        <tr>
          <td>TIPO DE MOVIMIENTO</td>
          <td align="right"><?php echo $operacion; ?></td>
        </tr>
        <tr>
          <td> BENEFICIARIO</td>
          <td align="right"><?php echo $beneficiario; ?></td>
        </tr>
      </table></td>
    <td width="9%"><img src="../entidad/logo_der.jpg"  height="80"></td>
  </tr>
</table>
<br>
<table width='100%' align='center' class='tabla_lista'>
  <thead><tr>
    <td width='37'>NRO</td>
    <td width='94'>FECHA</td>
    <td width='276'><p align="left">MOVIMIENTO</p></td>
    <td width='474'><p align="left">BENEFICIARIO</p></td>
    <td width='132'>TOTAL</td>
  </tr></thead>
  <?php
if(!empty($orden1)){$orden1 = $_REQUEST['orden1'];}	else {$orden1 = 'movimientos.id_movimiento';}
if(!empty($orden2)){$orden2 = $_REQUEST['orden2'];} else {$orden2 = 'DESC';}

if(isset($_REQUEST['generar']))
	{	
	$ope_sql = '';
	@$id_operacion = $_REQUEST['id_operacion'];
	if(!empty($id_operacion)){$ope_sql = "AND movimientos.id_operacion = $id_operacion ";}
		
	$ben_sql = '';
	@$id_beneficiario = $_REQUEST['id_beneficiario'];
	if(!empty($id_beneficiario)){$ben_sql = "AND movimientos.id_beneficiario = $id_beneficiario ";}
	
	$sql = "SELECT * FROM movimientos WHERE id_movimiento >0 $ope_sql $ben_sql
			AND movimientos.fecha_movimiento BETWEEN '$fecha1' AND '$fecha2'
			ORDER BY $orden1 $orden2";
	}
else
	{
	$sql = "SELECT * FROM movimientos ORDER BY $orden1 $orden2";
	}

//echo "<strong>CODIGO SQL: </strong>".$sql."<br>";

$res = mysqli_query($bd,$sql);		

$cont= 0;
$cantidad = 0;
$suma_totales = 0; 
$suma_deuda = 0;
$suma_transito = 0;
$suma_pagado = 0;

while(@$movimiento=mysqli_fetch_array($res)){
	
$total_movimiento = total_movimiento($movimiento["id_movimiento"]);
		
echo "<tr height='20' >
			<td style='font-size:9px' align='center'>".$movimiento["id_movimiento"]."</td>
			<td style='font-size:9px' align='center'>".fecha($movimiento["fecha_movimiento"],'corto')."</td>
			<td style='font-size:9px' align='left'>
			<a href='../mod_movimientos/reg_movimiento_detalle1.php?id_movimiento=".$movimiento["id_movimiento"]."'>
			<strong>".operacion($movimiento["id_operacion"])." | ".nro_movimiento($movimiento["id_movimiento"])."</strong></a></td>
			<td style='font-size:9px' align='left' title='".beneficiario($movimiento["id_beneficiario"],'nombre')."'>".beneficiario($movimiento["id_beneficiario"],'nombre')."</td>
			<td style='font-size:9px' align='right'>".moneda($total_movimiento['total_movimiento_noabs'],"SI")."</td>
			</tr>\n
			";
		
		$suma_totales += $total_movimiento['total_movimiento_noabs'];   	
		$suma_deuda += $total_movimiento['total_deuda'];   	
		$suma_transito += $total_movimiento['total_transito'];   	
		$suma_pagado += $total_movimiento['total_pagado'];
		
		@$cantidad++;
		};
?>
  <tfoot><tr>
    <td colspan="3"><p align='left'><?php echo "<strong>".$cantidad. " MOVIMIENTOS</strong>"?></p></td>
    <td align="right">&nbsp;</td>
    <td align="right"><?php echo "<b>".moneda($suma_totales,"SI")."</b>" ?></td>
  </tr></tfoot>
</table>
</body> 
</html>