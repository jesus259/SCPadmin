<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
timer_inicio();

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

<form action="#" method="POST" name="formulario" id="formulario" onSubmit="return val_fechas()">
  <table width="100%" align="center" class="tabla_filtro">
    <thead><tr><td width="616">RELACION DE IMPUESTOS SOBRE LA RENTA (IVA) RETENIDO</td></tr></thead>
    <tbody><tr>
      <td align="center">      
      <table width="100%"   >
          <tr>
            <td height="40" align="left" class="espaciar"><strong>MOSTRAR</strong>
              <select name="filtro" id="filtro">
                <option value=" AND movimientos_detalles.monto > 0 " selected>RETENCIONES</option>
                <option value=" AND movimientos_detalles.monto < 0 ">REINTEGROS</option>
                <option value=" AND movimientos_detalles.monto != 0 ">TODO</option>
                </select>&nbsp;&nbsp;
              <strong>ENTRE LAS FECHAS
                <input name="fecha1" type="text" id="fecha1" value="<?php echo $fecha1; ?>" class="fecha"
              readonly onClick="displayCalendar(document.forms[0].fecha1,'yyyy-mm-dd',this)"/>
                <?php echo "&nbsp;&nbsp;Y&nbsp;&nbsp;"; ?>
                <input name="fecha2" type="text" id="fecha2" value="<?php echo $fecha2;?>" class="fecha"
              readonly onClick="displayCalendar(document.forms[0].fecha2,'yyyy-mm-dd',this)"/>
              <span class="espaciar_row"><img src="../images/calendario.png"  height="15"></span></strong></td>
            <td width="33%" align="center" class="fondo_medio">
              <strong>ORDENAR POR</strong>
              <select name="orden1" id="orden1">
                <option value="movimientos.fecha_movimiento" selected="selected">FECHA</option>
                </select>
              <strong>
                <select name="orden2" id="orden2">
                  <option value="ASC" selected>ASC</option>
                  <option value="DESC" >DESC</option>                 
                </select>
              </strong><input name="mostrar" type="submit"  id="mostrar" value="MOSTRAR" autofocus/></td>
            <td width="8%" align="center">
            <a href="txt_iva.php"><input name="" type="button"  value="TXT"/></a></td>
          </tr>
        </table>
      </td>
    </tr></tbody>
  </table>
</form>
<table width='100%'   align='center' class='tabla_lista'>
  <thead><tr>
    <td width='30'>NRO</td>
    <td width='80'>FECHA</td>
    <td width='60'><p align="left">MOV</p></td>
    <td><p align="left"><strong>RIF / CEDULA</p></td>
    <td><p align="left">BENEFICIARIO</p></td>
    <td>TOTAL</td>
    <td>BASE</td>
    <td>EXENTO</td>
    <td><b>IVA</b></td>
    <td width='80'>% RET IVA</td>
    <td width='60'>RETENIDO</td>
    <td width='10'></td>
  </tr></thead>
<?php

$cont= 0;
$cantidad = 0;
$suma_total = 0;
$suma_base = 0;
$suma_exento = 0;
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
 				   
while(@$movimiento=mysqli_fetch_array($res)){

$factura = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM facturas WHERE id_movimiento = ".$movimiento["id_movimiento"]));

echo "<tbody><tr height='20'>
			<td align='center'>".nro_comp($movimiento["id_movimiento"],'RETENCION DE IVA')."</td>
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
			<td align='center'>
				<a href='gen_comp_ret_iva.php?id_movimiento=".$movimiento["id_movimiento"]."&id_detalle=".$movimiento["id_detalle"]."'
				title='COMPROBANTE DE IVA'><img src='../images/img_comprobante.png' width='16' height='16'></a>
			</td> 	
			</tr></tbody>\n
			";
		
		@$suma_total += $factura["total"];
		@$suma_base += $factura["base"];
		@$suma_exento += $factura["exento"];
		@$suma_monto_iva += $factura["monto_iva"];
		@$suma_monto += $movimiento["monto"];
		@$cantidad++;
		};
?>
  <tfoot><tr>
    <td colspan="5"><?php $cantidad. " REGISTROS"; ?></td>
    <td align="right"><?php echo "<b>".moneda($suma_total,"NO")."</b>" ?></td>
    <td align="right"><?php echo "<b>".moneda($suma_base,"NO")."</b>" ?></td>
    <td align="right"><?php echo "<b>".moneda($suma_exento,"NO")."</b>" ?></td>
    <td align="right"><?php echo "<b>".moneda($suma_monto_iva,"NO")."</b>" ?></td>
    <td align="right"></td>
    <td align="right"><?php echo "<b>".moneda($suma_monto,"SI")."</b>" ?></td>
    <td align="center"></td>
  </tr></tfoot>
</table>
</body> 
</html>
<?php timer_fin(); ?>