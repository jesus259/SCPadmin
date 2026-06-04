<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
timer_inicio();
$cantidad = 0;
$id_movimiento = @$_REQUEST['id_movimiento'];
$movimiento = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM movimientos WHERE id_movimiento = $id_movimiento"));
$total_movimiento = total_movimiento($id_movimiento);
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<script type="text/javascript" src="../funciones/funciones.js"></script>
<link rel="stylesheet" media="screen" href="../funciones/calendar.css?random=20051112"></link>
<script type="text/javascript" language="javascript" src="../funciones/calendar.js?random=20060118"></script>

</head>

<body>
<table width="100%" height="100%">
  <tr>
    <td align="center" valign="top">  
<form action="reg_factura2.php" method="post" name="formulario" id="formulario"
onSubmit="return valida_monto() && confirm('Esta seguro que todos los datos suministrados son correctos?')">
    <table width="900" class="tabla_formulario">
      <thead><tr>
        <td width="100%" colspan="2">REGISTRAR FACTURA
          <input type="hidden" name="id_movimiento" id="id_movimiento" value="<?php echo $id_movimiento; ?>"></td>
      </tr></thead>
      <tr>
      <tr class="fondo_claro">
            <td><strong>NUMERO MOVIMIENTO: </strong><?php echo nro_movimiento($id_movimiento); ?></td>
            <td align="right"><input name="gen_pago2" type="button"  id="volver" value="VOLVER"
          onClick="window.location='../mod_movimientos/reg_movimiento_detalle1.php?id_movimiento=<?php echo $id_movimiento ?>'"/></td>
            </tr>
            <tr>
              <td><strong>TIPO DE MOVIMIENTO: </strong><?php echo operacion($movimiento["id_operacion"]); ?></td>
              <td align="right"><strong>TOTAL MOVIMIENTO: <?php echo moneda($total_movimiento["total_movimiento"],"SI") ?></strong></td>
              </tr>
            <tr>
              <td><strong>FECHA DE OFICIO: </strong><?php echo strtoupper(fecha($movimiento['fecha_movimiento'],'largo')); ?></td>
              <td align="right"	 valign="middle"><strong>PAGADO MOVIMIENTO: <?php echo moneda($total_movimiento["total_pagado"],"SI") ?></strong></td>
              </tr>
            <tr>
              <td><strong>NUMERO DE OFICIO: </strong><?php echo departamento($movimiento["id_departamento"],'referencia')." (".$movimiento["nro_oficio"]."-".sistema('periodo').")"; ?></td>
              <td align="right" valign="middle"><strong>TOTAL DEUDA:</strong> <strong> <?php echo moneda($total_movimiento["total_deuda"]
,"SI") ?></strong></td>
              </tr>
            <tr class="fondo_claro">
              <td colspan="2"><strong>BENEFICIARIO: </strong><?php echo beneficiario($movimiento["id_beneficiario"],'rif_cedula'); ?>, <?php echo beneficiario($movimiento["id_beneficiario"],'nombre'); ?></td>
              </tr>
            <tr>
              <td colspan="2"><strong>CONCEPTO</strong>: <?php echo $movimiento["concepto"]; ?></td>
              </tr>
      </table>
      <br>
      <table width="900" class="tabla_formulario">
         <thead><tr>
           <td colspan="7">DATOS DE FACTURA</td>
         </tr></thead>
            <tr>
              <td width="16%"><strong>FECHA</strong></td>
              <td width="16%"><strong>NRO FACTURA</strong></td>
              <td width="25%"><strong>NRO CONTROL</strong></td>
              <td width="16%" class="fondo_claro"><strong>BASE IMPONIBLE</strong></td>
              <td width="16%" class="fondo_claro"><strong>EXENTO</strong></td>
              <td width="6%" class="fondo_claro"><strong>IVA %</strong></td>
              <td width="5%" class="fondo_claro">&nbsp;</td>
              </tr>
            <tr>
              <td align="left"><strong>
                <input name="fecha" type="text" class="fecha" id="fecha" required
                maxlength="0" autocomplete="off"
                onClick="displayCalendar(document.forms[0].fecha,'yyyy-mm-dd',this)"
         />
                <img src="../images/calendario.png"  height="15"></strong></td>
              <td>
                <input name="nro_factura" type="text" id="nro_factura" maxlength="10" required value=""
                autocomplete="off" onKeyPress="return solo_montos(event)">
              </td>
              <td align="left">
              <input name="nro_control" type="text" id="nro_control" maxlength="10" required value=""
                autocomplete="off"></td>
              <td align="left" class="fondo_claro">
              <input name="base" id="base" type="text" required autocomplete="off" class="monto" maxlength="20"
              placeholder="0,00" onKeyPress="return solo_numeros(event)" onKeyUp="AmountFormatter(this.id);"></td>
              <td align="left" class="fondo_claro">
              <input name="exento" id="exento" type="text" required autocomplete="off" class="monto"
              maxlength="20" placeholder="0,00" onKeyPress="return solo_numeros(event)" onKeyUp="AmountFormatter(this.id);"></td>
              <td align="left" class="fondo_claro">
              <input name="por_iva" type="text" id="por_iva" maxlength="3" required placeholder="0"
                autocomplete="off" style="text-align:center; width:50px" onKeyPress="return solo_montos(event)"></td>
              <td align="center" class="fondo_claro"><?php
			  echo "<input name='registrar' type='submit' id='registrar' value='AGREGAR'/>";	
			  ?></td>
            </tr>
        </table>
    <br>
    <table width="900" class="tabla_lista">
      <thead><tr>
        <td><b>FECHA</b></td>
        <td><p align="center"><b>NRO FACTURA</b></p></td>
        <td><p align="center"><strong>NRO CONTROL</strong></p></td>
        <td><p align="right"><strong>BASE</strong></td>
        <td><p align="right"><strong>EXENTO</strong></p></td>
        <td><p align="right"><b>IVA %</b></p></td>
        <td><p align="right"><b>MONTO IVA</b></p></td>
        <td><p align="right"><strong>TOTAL</strong></p></td>
        <td width='5'>&nbsp;</td>
        <td width='40'>&nbsp;</td>
      </tr></thead>
      <?php

$sql = "SELECT * FROM facturas
		WHERE facturas.id_movimiento = $id_movimiento
		ORDER BY facturas.id_factura ASC";
		
$res = mysqli_query($bd,$sql);
				   
while($row=mysqli_fetch_array($res)){
echo "<tbody><tr height='20'>
			<td align='center'><b>".fecha($row["fecha"],'corto')."</b></td>
			<td align='center'>".$row["nro_factura"]."</td>
			<td align='center'>".$row["nro_control"]."</td>
			<td align='right'>".(moneda($row["base"],"SI"))."</td>
			<td align='right'>".(moneda($row["exento"],"SI"))."</td>
			<td align='right'>".$row["por_iva"]."%</td>
			<td align='right'>".(moneda($row["monto_iva"],"SI"))."</td>
			<td align='right'>".(moneda($row["total"],"SI"))."</td>
			<td align='right'></td>
			<td align='right' width='15'>
<img src='../images/img_editar.png' onclick='window.location=\"mod_factura1.php?id_factura=".$row["id_factura"]."\"' width='16' height='16'>
<img src='../images/img_borrar.png' onclick='window.location=\"eli_factura1.php?id_factura=".$row["id_factura"]."\"' width='16' height='16'>
			</td>
			</tr></tbody>\n
			";		
			
		@$cantidad++;
		};
?>
      <tfoot><tr>
        <td colspan='2'><?php echo "<strong>".$cantidad. " REGISTROS</strong>"?></td>
        <td align="right"><strong>TOTALES:</strong></td>
        <td align="right"><?php echo moneda(total_factura($id_movimiento,'base'),"SI") ?></td>
        <td align="right"><?php echo moneda(total_factura($id_movimiento,'exento'),"SI") ?></td>
        <td align="right">&nbsp;</td>
        <td align="right"><?php echo moneda(total_factura($id_movimiento,'monto_iva'),"SI") ?></td>
        <td align="right"><?php echo moneda(total_factura($id_movimiento,'total'),"SI") ?></td>
        <td align="right">&nbsp;</td>
        <td align="right">&nbsp;</td>
        </tr></tfoot>
    </table>
</form>
</td>
</tr>
</table>
</body>
</html>
<?php echo timer_fin(); ?>