<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
$cantidad = 0;
$id_movimiento = @$_REQUEST['id_movimiento'];

$sql_movimiento =  "SELECT * FROM movimientos, movimientos_detalles, partidas
					WHERE movimientos.id_movimiento = movimientos_detalles.id_movimiento
					AND movimientos_detalles.id_partida = partidas.id_partida
					AND partidas.partida = 'RETENCION DE IVA'
					AND movimientos.id_movimiento = $id_movimiento";
					
$movimiento = mysqli_fetch_array(mysqli_query($bd,$sql_movimiento));
$factura = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM facturas WHERE id_movimiento = ".$movimiento["id_movimiento"]));
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

<!--
<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
-->
<script type="text/javascript" src="../funciones/funciones.js"></script>
<link rel="stylesheet" media="screen" href="../funciones/calendar.css?random=20051112"></link>
<script type="text/javascript" language="javascript" src="../funciones/calendar.js?random=20060118"></script>
</head>

<body style="font-family: Arial; font-size:10px">
<table width="100%" height="100%"   >
  <tr>
    <td valign="top" align="center">  
    <table width="1200"   >
      <tr>
        <td width="80" rowspan="3"><img src="../entidad/logo_izq.jpg"  height="80"></td>
        <td width="20" align="center">&nbsp;</td>
        <td align="center">
        	<p><strong>REPUBLICA BOLIVARIANA DE VENEZUELA<br>
        	  <?php echo sistema('razon_social'); ?><br>
   	      RIF:<?php echo sistema('rif'); ?></strong></p></td>
        <td width="20">&nbsp;</td>
        <td width="200" align="center" style="border: 1px #000 solid">
        	<span style="font-size: 8px">0. NRO. COMPROBANTE</span><br>
        	<br>
        	<strong><?php echo nro_comp($id_movimiento,'RETENCION DE IVA');?></strong></td>
        <td width="20">&nbsp;</td>
        <td width="120" align="center" style="border: 1px #000 solid">
        	<span style="font-size:8px">1. FECHA</span><br>
        	<br>
        	<strong><?php echo fecha($movimiento["fecha_movimiento"],'corto'); ?></strong></td>
        <td width="20">&nbsp;</td>
        <td width="80" rowspan="3"><img src="../entidad/logo_der.jpg"  height="80"></td>
      </tr>
      <tr>
        <td align="center">&nbsp;</td>
        <td colspan="5" align="center">&nbsp;</td>
        <td>&nbsp;</td>
        </tr>
      <tr>
        <td align="center">&nbsp;</td>
        <td colspan="5" align="center"><p><font size="4"><strong>COMPROBANTE DE RETENCIÓN DEL IMPUESTO AL VALOR AGREGADO (IVA)</strong></font><br></td>
        <td>&nbsp;</td>
        </tr>
    </table>
    <br>
    <br>
    <table width="1200"   >
      <tr>
        <td style="border: 1px #000 solid; padding: 5px"><span style="font-size: 8px">2. NOMBRE o RAZÓN SOCIAL del AGENTE DE RETENCIÓN</span><br>
          <br>
          <strong><?php echo sistema('razon_social'); ?></strong></td>
        <td width="20">&nbsp;</td>
        <td style="border: 1px #000 solid; padding: 5px"><span style="font-size: 8px">3. REGISTRO DE INFORMACION FISCAL DEL AGENTE DE RETENCION</span><br>
          <br>
          <strong><?php echo sistema('rif'); ?></strong></td>
        <td width="20">&nbsp;</td>
        <td style="border: 1px #000 solid; padding: 5px"><span style="font-size: 8px">4. PERIODO FISCAL</span><br>
          <br>
          <strong>AÑO <?php echo date('Y',strtotime($movimiento["fecha_movimiento"]));?> / MES <?php echo date('m',strtotime($movimiento["fecha_movimiento"]));?></strong></td>
      </tr>
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td colspan="3" style="border: 1px #000 solid; padding: 5px"><span style="font-size: 8px">5. DIRECCION FISCAL DEL AGENTE DE RETENCION</span><br>
          <br>
          <strong><?php echo sistema('direccion').", ".sistema('ciudad').", ".sistema('estado'); ?></strong></td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td style="border: 1px #000 solid; padding: 5px"><span style="font-size: 8px">6. NOMBRE O RAZÓN SOCIAL DEL SUJETO RETENIDO</span><br>
          <br>
          <strong><?php echo beneficiario($movimiento["id_beneficiario"],'nombre'); ?></strong></td>
        <td>&nbsp;</td>
        <td style="border: 1px #000 solid; padding: 5px"><span style="font-size: 8px">7. REGISTRO DE INFORMACION FISCAL DEL CONTRIBUYENTE( R.I.F )</span><br>
          <br>
          <strong><?php echo beneficiario($movimiento["id_beneficiario"],'rif_cedula'); ?></strong></td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
    </table>
    <br>
    <br>
    <table width="1200"    style="font-size: 8px; text-align:center; border-collapse:collapse">
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td colspan="3" style="border: 1px #000 solid; padding: 2px; font-size:10px" bgcolor="#CCCCCC">COMPRAS INTERNAS  Ó IMPORTACIONES</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      <tr bgcolor="#CCCCCC">
        <td style="border: 1px #000 solid; padding: 2px; font-size:10px">Oper.   Nro.</td>
        <td style="border: 1px #000 solid; padding: 2px; font-size:10px">Fecha de la  Factura</td>
        <td style="border: 1px #000 solid; padding: 2px; font-size:10px">Número   de  Comprobt.</td>
        <td style="border: 1px #000 solid; padding: 2px; font-size:10px">Número   de  Factura</td>
        <td style="border: 1px #000 solid; padding: 2px; font-size:10px">Núm. Ctrol.  de Factura</td>
        <td style="border: 1px #000 solid; padding: 2px; font-size:10px">Número<br>
Nota Débito </td>
        <td style="border: 1px #000 solid; padding: 2px; font-size:10px">Número<br>
          Nota Crdto</td>
        <td style="border: 1px #000 solid; padding: 2px; font-size:10px">Tipo de  Transacc.</td>
        <td style="border: 1px #000 solid; padding: 2px; font-size:10px">Número  de Factura  Afectada</td>
        <td style="border: 1px #000 solid; padding: 2px; font-size:10px">Total Compras Incluyendo el IVA</td>
        <td style="border: 1px #000 solid; padding: 2px; font-size:10px">Compras sin  derecho a Crédito  IVA</td>
        <td style="border: 1px #000 solid; padding: 2px; font-size:10px">Base Imponible</td>
        <td style="border: 1px #000 solid; padding: 2px; font-size:10px">%  Alícuota</td>
        <td style="border: 1px #000 solid; padding: 2px; font-size:10px">Impuesto  IVA</td>
        <td bgcolor="#FFFFFF">&nbsp;</td>
        <td style="border: 1px #000 solid; padding: 2px; font-size:10px">IVA  Retenido </td>
      </tr>
      
<?php



echo "
	 <tr>
        <td style='border: 1px #000 solid; padding: 2px; font-size:10px'>1</td>
        <td style='border: 1px #000 solid; padding: 2px; font-size:10px'>".fecha($factura["fecha"],'corto')."</td>
        <td style='border: 1px #000 solid; padding: 2px; font-size:10px'>&nbsp;</td>
        <td style='border: 1px #000 solid; padding: 2px; font-size:10px'>".$factura["nro_factura"]."</td>
        <td style='border: 1px #000 solid; padding: 2px; font-size:10px'>".$factura["nro_control"]."</td>
        <td style='border: 1px #000 solid; padding: 2px; font-size:10px'>	</td>
        <td style='border: 1px #000 solid; padding: 2px; font-size:10px'>&nbsp;</td>
        <td style='border: 1px #000 solid; padding: 2px; font-size:10px'>&nbsp;</td>
        <td style='border: 1px #000 solid; padding: 2px; font-size:10px'>&nbsp;</td>
        <td style='border: 1px #000 solid; padding: 2px; font-size:10px'>".(moneda($factura["total"],"NO"))."</td>
        <td style='border: 1px #000 solid; padding: 2px; font-size:10px'>".(moneda($factura["exento"],"NO"))."</td>
        <td style='border: 1px #000 solid; padding: 2px; font-size:10px'>".(moneda($factura["base"],"NO"))."</td>
        <td style='border: 1px #000 solid; padding: 2px; font-size:10px'>".$factura["por_iva"]."%</td>
        <td style='border: 1px #000 solid; padding: 2px; font-size:10px'>".(moneda($factura["monto_iva"],"NO"))."</td>
        <td>&nbsp;</td>
        <td style='border: 1px #000 solid; padding: 2px; font-size:10px'>".(moneda($movimiento["monto"],"NO"))."</td>
      </tr>
		";		
?>
     <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td><strong>TOTALES</strong></td>
        <td style="border: 1px #000 solid; padding: 2px; font-size:10px"><strong><?php echo moneda($factura["total"],"NO") ?></strong></td>
        <td style="border: 1px #000 solid; padding: 2px; font-size:10px"><strong><?php echo moneda($factura["exento"],"NO") ?></strong></td>
        <td style="border: 1px #000 solid; padding: 2px; font-size:10px"><strong><?php echo moneda($factura["base"],"NO") ?></strong></td>
        <td>&nbsp;</td>
        <td style="border: 1px #000 solid; padding: 2px; font-size:10px"><strong><?php echo moneda($factura["monto_iva"],"NO") ?></strong></td>
        <td>&nbsp;</td>
        <td style="border: 1px #000 solid; padding: 2px; font-size:10px"><strong><?php echo moneda($movimiento["monto"],"NO") ?></strong></td>
      </tr>
    </table>
    <br>
    <br>
    <table width="1200"   >
      <tr>
        <td height="50"  align="center">&nbsp;</td>
        <td  align="center">&nbsp;</td>
      </tr>
      <tr>
        <td width="400" height="49"  align="center">          _________________________<br>
          <font size="2"><strong>FIRMA AUTORIZADA DEL AGENTE DE RETENCIÓN</strong></font><br>          <?php echo sistema('razon_social'); ?><br>
          <?php echo sistema('rif'); ?></td>
        <td width="400"  align="center">          _________________________<br>
          <font size="2"><strong>FIRMA DEL SUJETO RETENIDO</strong></font><br>          <?php echo beneficiario($movimiento["id_beneficiario"],'nombre'); ?><br>
          <?php echo beneficiario($movimiento["id_beneficiario"],'rif_cedula'); ?></td>
      </tr>
    </table>
    <br>
    <br>
    <table width="1200"   >
      <tr>
        <td align="left" style="font-size: 10px"><strong>Ley del Impuesto sobre el Valor Agregado (IVA).</strong><br>
          Artículo 11: "Serán responsables del pago del impuesto en calidad de agentes de retención, 
          los compradores o adquirientes de 
          determinados bienes muebles y los receptores de ciertos 
          servicios,
          a quienes la Administración Tributaria designe como tal.&quot;<br>
          <br>
          <strong>Providencia Administrativa Nro SNAT/2015/0049, emitida por el SENIAT.</strong><br>
          Artículo  1: &quot;Se designan responsables del pago del Impuesto al Valor Agregado, en calidad 
          de Agentes de Retención, a los sujetos pasivos, distintos a personas naturales, a los cuales 
          el Servicio Nacional Integrado de Administración Aduanera y<br>
          Tributaria hubiere sido 
          calificado y notificado como especiales.&quot;</td>
      </tr>
</table></td>
</table>
</body>
</html>