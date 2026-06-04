<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
timer_inicio();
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

<form action="#" method="POST" name="formulario" id="formulario" onSubmit="return val_fechas()">
  <table width="100%"    align="center" class="tabla_filtro">
    <thead><tr><td colspan="2">RELACION DE IMPUESTO SOBRE LA RENTA (ISLR) RETENIDO</td></tr></thead>
    <tbody><tr>
      <td align="center" class="espaciar"><strong>MOSTRAR</strong>
        <select name="filtro" id="filtro">
          <option value=" AND movimientos_detalles.monto > 0 " selected>RETENCIONES</option>
          <option value=" AND movimientos_detalles.monto < 0 ">REINTEGROS</option>
          <option value=" AND movimientos_detalles.monto != 0 ">TODO</option>
        </select>
        <strong>ENTRE LAS FECHAS
        <input name="fecha1" type="text" id="fecha1" value="<?php echo sistema('periodo_inicio'); ?>" class="fecha"
              readonly onClick="displayCalendar(document.forms[0].fecha1,'yyyy-mm-dd',this)"/>
        <?php echo "&nbsp;&nbsp;Y&nbsp;&nbsp;"; ?>
        <input name="fecha2" type="text" id="fecha2" value="<?php echo fecha_hoy();?>" class="fecha"
              readonly onClick="displayCalendar(document.forms[0].fecha2,'yyyy-mm-dd',this)"/>
        <span class="espaciar_row"><img src="../images/calendario.png"  height="15"></span></strong></td>
      <td align="center" class="espaciar fondo_medio"><strong>ORDENAR POR</strong> 
        <select name="orden1" id="orden1">
          <option value="movimientos.id_movimiento" selected="selected">MOVIMIENTO</option>
      </select>&nbsp;     
        <select name="orden2" id="orden2">
          <option value="ASC" selected>ORDEN ASCENDENTE</option>
          <option value="DESC" >ORDEN DESCENDENTE</option>
        </select>
        <input name="mostrar" type="submit"  id="mostrar" value="MOSTRAR" autofocus/></td>
    </tr></tbody>

  </table>
</form>
<table width='100%'   align='center' class='tabla_lista'>
  <thead><tr>
    <td width='30'>NRO</td>
    <td width='80'>FECHA</td>
    <td width='70'><p align="left">MOV</p></td>
    <td><p align="left">RIF / CEDULA</p></td>
    <td><p align="left">BENEFICIARIO</p></td>
    <td></td>
    <td>&nbsp;</td>
    <td>BASE ISLR</td>
    <td width='120px'>% RET ISLR</td>
    <td width='100px'>ISLR RETENIDO</td>
    <td width='10px'></td>
  </tr></thead>
<?php
@$filtro = $_REQUEST['filtro']; if(empty($filtro)){$filtro = " AND movimientos_detalles.monto > 0 ";}
		
@$fecha1 = $_REQUEST['fecha1']; if(empty($fecha1)){$fecha1 = sistema('periodo_inicio');}
@$fecha2 = $_REQUEST['fecha2']; if(empty($fecha2)){$fecha2 = fecha_hoy();}

@$orden1 = $_REQUEST['orden1']; if(empty($orden1)){$orden1 = 'movimientos.fecha_movimiento';}
@$orden2 = $_REQUEST['orden2']; if(empty($orden2)){$orden2 = 'ASC';}

$sql = "SELECT * FROM movimientos, movimientos_detalles, partidas
		WHERE movimientos.id_movimiento = movimientos_detalles.id_movimiento
		AND movimientos_detalles.id_partida = partidas.id_partida
		AND partidas.partida LIKE '%IMPUESTO SOBRE LA RENTA A PERSONAS%'
		$filtro
		AND movimientos.fecha_movimiento BETWEEN '$fecha1' AND '$fecha2'
		ORDER BY $orden1 $orden2";

//echo "<strong>CODIGO SQL: </strong>".$sql."<br>";

$res = mysqli_query($bd,$sql);		

$cantidad = 0;
$suma_base_islr = 0;
$suma_ret_islr = 0;
				   
while(@$movimiento=mysqli_fetch_array($res)){

$factura = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM facturas WHERE id_movimiento = ".$movimiento["id_movimiento"]));

echo "<tbody><tr height='20'>
			<td align='center'>".nro_comp($movimiento["id_movimiento"],'IMPUESTO SOBRE LA RENTA')."</td>
			<td align='center'>".fecha($movimiento["fecha_movimiento"],'corto')."</td>
			<td align='left' title='".operacion($movimiento["id_operacion"])." | ".nro_movimiento($movimiento["id_movimiento"])."'>
			<a href='../mod_movimientos/reg_movimiento_detalle1.php?id_movimiento=".$movimiento["id_movimiento"]."'>
			<strong>".op($movimiento["id_operacion"])." ".$movimiento["nro_movimiento"]."</strong></a></td>
			<td align='left'>".beneficiario($movimiento["id_beneficiario"],'rif_cedula')."</td>
			<td align='left'>".beneficiario($movimiento["id_beneficiario"],'nombre')."</td>
			<td align='right'></td>
			<td align='right'></td>	
			<td align='right'>".moneda($movimiento["base"],"NO")."</td>	
			<td align='center'>".moneda($movimiento["por_retencion"],"NO")."</td>
			<td align='right'>".moneda($movimiento["monto"],"SI")."</td>	
			<td align='center'>
				<a href='gen_comp_ret_islr.php?id_movimiento=".$movimiento["id_movimiento"]."&id_detalle=".$movimiento["id_detalle"]."'
				title='COMPROBANTE DE ISLR'><img src='../images/img_comprobante.png' width='16' height='16'></a>
			</td> 	
			</tr></tbody>\n
			";
		
		@$suma_base_islr += $base_islr;
		@$suma_ret_islr += $movimiento["monto"];

		@$cantidad++;
		};
?>
  <tfoot><tr>
    <td colspan="3"><?php echo "<strong>".$cantidad. " REGISTROS</strong>"?></td>
    <td align="right">&nbsp;</td>
    <td align="right">&nbsp;</td>
    <td align="right"></td>
    <td align="right">&nbsp;</td>
    <td align="right"><?php echo "<b>Bs. ".moneda($suma_base_islr,"NO")."</b>" ?></td>
    <td align="right"></td>
    <td align="right"><?php echo "<b>Bs. ".moneda($suma_ret_islr,"SI")."</b>" ?></td>
    <td align="center"></td>
  </tr></tfoot>
</table>
</body> 
</html>
<?php timer_fin(); ?>