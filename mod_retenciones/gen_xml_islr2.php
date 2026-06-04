<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
timer_inicio();

@$mes = $_REQUEST['mes'];
@$fecha1 = periodo_mes($mes,'INICIO');
@$fecha2 = periodo_mes($mes,'FIN');
?>

<html>
<head>


<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<link rel="stylesheet" media="screen" href="../funciones/calendar.css?random=20051112"></link>
<script type="text/javascript" language="javascript" src="../funciones/calendar.js?random=20060118"></script>
<script src="../funciones/funciones.js"></script>
<script src="funciones_moneda.js"></script>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<body>
<form action="gen_xml_islr3.php" method="post" name="formulario" id="formulario" onSubmit="return confirm('Esta seguro que los montos son correctos')" target="new" >

  <table width="900" align="center" class="tabla_filtro">
   <thead><tr>
     <td colspan="2">GENERAR ARCHIVO XML DEL IMPUESTO SOBRE LA RENTA DEL MES  DE <?php echo $mes; ?>
       <input type="hidden" name="mes" id="mes" value="<?php echo $mes; ?>"></td></tr></thead>
    <tbody>
    <tr>
      <td width="761" class="espaciar"><strong>PERIODO DESDE EL </strong><?php echo fecha($fecha1,'corto'); ?><strong> HASTA EL </strong><?php echo fecha($fecha2,'corto'); ?></td>
      <td width="127" align="center" class="espaciar"><input name="generar" type="submit"  id="generar" value="GENERAR XML"/></td>
    </tr></tbody>
  </table>
  <br>
<table width="900" align='center' class='tabla_lista'>
  <thead><tr>
    <td width="92">FECHA</td>
    <td width="156">RIF / CEDULA</td>
    <td width="259">BENEFICIARIO</td>
    <td width="98">NRO FACTURA</td>
    <td width="98">NRO CONTROL</td>
    <td width="105">CONCEPTO</td>
    <td width="98">BASE ISLR</td>
    <td width="62">% RET</td>
  </tr></thead>
  <?php
		
$sql = "SELECT
beneficiarios.id_beneficiario, beneficiarios.nombres, beneficiarios.apellidos,
facturas.nro_factura, facturas.nro_control, facturas.fecha,
movimientos_detalles.base, movimientos_detalles.por_retencion
FROM movimientos, movimientos_detalles, partidas, beneficiarios, facturas
WHERE movimientos.id_movimiento = movimientos_detalles.id_movimiento
AND movimientos_detalles.id_partida = partidas.id_partida
AND partidas.partida LIKE '%IMPUESTO SOBRE LA RENTA A PERSONAS%'
AND movimientos.id_beneficiario = beneficiarios.id_beneficiario
AND movimientos.id_movimiento = facturas.id_movimiento
AND movimientos_detalles.monto >0
AND movimientos.fecha_movimiento
BETWEEN '$fecha1'AND '$fecha2'
ORDER BY movimientos.id_movimiento ASC";

//echo $sql;
$res = mysqli_query($bd,$sql);

$cantidad = 0;

while($fila=mysqli_fetch_array($res)){
echo "<tbody><tr height='20'>
			
			<td align='center'>
			<input name='fecha".$cantidad."' type='hidden' value='".fecha($fila["fecha"],'corto')."'>
			".fecha($fila["fecha"],'corto')."</a></td>
			
			<td align='center'>
			<input name='rif_cedula".$cantidad."' type='hidden' value='".beneficiario($fila["id_beneficiario"],'rif_cedula_xml_islr')."'>
			<b>".beneficiario($fila["id_beneficiario"],'rif_cedula')."</b></td>
			
			<td align='center'>".$fila["nombres"]." ".$fila["apellidos"]."</td>
			
			<td align='center'>
			<input name='nro_factura".$cantidad."' type='hidden' value='".$fila["nro_factura"]."'>
			".$fila["nro_factura"]."</td>
			
			<td align='center'>
			<input name='nro_control".$cantidad."' type='hidden' value='".$fila["nro_control"]."'>
			".$fila["nro_control"]."</td>
			
			<td align='center'>
			<input name='concepto".$cantidad."' id='concepto".$cantidad."' type='text' maxlength='3' autocomplete='off' value='055'
            style='width:70px; text-align: center' onKeyPress='return solo_numeros(event)'></td> 
			
			<td align='right'>
			<input name='base".$cantidad."' type='hidden' value='".$fila["base"]."'>
			".$fila["base"]."
			</td>
			
			<td align='center'>
			<input name='por_retencion".$cantidad."' type='hidden' value='".$fila["por_retencion"]."'>
			".$fila["por_retencion"]."</td>

			</tr></tbody>\n
			";	
		$cantidad++;
		};
?>
  <tfoot><tr>
    <td colspan='8'><strong>EXISTEN <?php echo $cantidad?> RETENCIONES REGISTRADAS
      <input type="hidden" name="cantidad" id="cantidad" value="<?php echo $cantidad; ?>">
    </strong></td>
    </tr></tfoot>
</table>
 </form>

</body> 
</html>
<?php timer_fin(); ?>