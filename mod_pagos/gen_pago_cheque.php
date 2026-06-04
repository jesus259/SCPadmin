<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
include("../funciones/convertir_numeros.php");
$id_pago = $_REQUEST['id_pago'];

$sql = "SELECT * FROM pagos, pagos_mov, movimientos
        WHERE pagos.id_pago = pagos_mov.id_pago
        AND pagos_mov.id_movimiento = movimientos.id_movimiento
        AND pagos_mov.id_pago = $id_pago";
$pago = mysqli_fetch_array(mysqli_query($bd,$sql));

$id_movimiento = $pago['id_movimiento'];
$total_movimiento = total_movimiento($id_movimiento);
?>

<html>
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>

<body style="font-family: Arial; font-size:9px">
<!-- <body  style="font-family: Arial"> -->

<table width="800"  align="center"    style="font-size:12px"> 
  <tr>
    <td align="center">
    <table width="100%" align="center"   style="font-size:12px">
  <tr>
    <td width="100" rowspan="2" align="center"><img src="../entidad/logo_izq.jpg" height="80"></td>
    <td width="379" rowspan="2" align="center"><strong>REPUBLICA BOLIVARIANA DE VENEZUELA<br>
        <?php echo sistema('razon_social') ;?><br>
        <?php echo sistema('ciudad') ;?>, EDO.<?php echo sistema('estado') ;?><br>
ADMINISTRACION<br>
RIF: <?php echo sistema('rif') ;?></strong></td>
    <td width="184" align="center" style="border: 1px solid #000; background-color:#CCC">
    <p style="text-align: center; font-size: 16px; font-weight:bold"><?php echo $pago['tipo'] ?></p></td>
    <td width="121" rowspan="2" align="center"><img src="../entidad/logo_der.jpg"  height="80"></td>
  </tr>
  <tr>
    <td align="center" style="border: 1px solid #000">
    <p style="text-align: center; font-size: 20px; font-weight:bold">
    <?php echo nro_pago($id_pago);?>
    </p>
    </td>
  </tr>
    </table></td>
  </tr>
    <tr height="30px">
      <td align="right"><?php echo strtoupper(sistema('ciudad').", ".fecha($pago['fecha_movimiento'],'largo'));?></td>
    </tr>
    <tr height="30px">
      <td valign="top" align="" height="335px" style="border: 1px solid #000">
      <!-- GENERACION DE CHEQUE -->
      <table width="700px"    style="font-family: 'Times New Roman'; font-size:14px">
        <tr>
          <td style="width: 500px; vertical-align:bottom" height="43">
		  <?php for($i=1;$i<=135;$i++){echo "&nbsp;";} ?>
          <?php echo moneda(abs($pago['monto']),"NO");?></td>
        </tr>
        <tr>
          <td style="width: 500px; vertical-align:bottom" height="68">
		  <?php for($i=1;$i<=35;$i++){echo "&nbsp;";} ?>
		  <?php echo beneficiario($pago['id_beneficiario'],'nombre'); ?>
          </td>
        </tr>
        <tr>
          <td style="width: 500px; vertical-align:bottom" height="23">
		  <?php for($i=1;$i<=35;$i++){echo "&nbsp;";} ?>
		  <font style="font-size:12px">
		  <?php echo convertir_numeros(abs($pago['monto']));  ?>
          </font></td>
        </tr>
        <tr>
          <td style="text-align:right; width: 500px; vertical-align:bottom" height="50"><font style="font-size:12px"><?php echo fecha_cheque($pago['fecha_emision'],'dia');?>
              <?php for($i=1;$i<=15;$i++){echo "&nbsp;";} ?>
              <?php echo fecha_cheque($pago['fecha_emision'],'anio');?>
              <?php for($i=1;$i<=116;$i++){echo "&nbsp;";} ?>
          </font></td>
        </tr>
      </table>
      <!-- FIN DE CHEQUE -->
	  <br><br></td>
    </tr>
    <tr height="30px">
      <td align="left"><font color="#666666">< ALINEAR CHEQUE A LA IZQUIERDA</font></td>
    </tr>
  <tr>
    <td align="center">
    <table width="100%"    style="font-size:12px; border-top: 1px solid #000">
      <tr>
        <td width="20%"><strong>PAGUESE A LA ORDEN DE:</strong></td>
        <td width="80%"><?php echo beneficiario($pago['id_beneficiario'],'nombre'); ?></td>
      </tr>
      <tr>
        <td><strong>DIRECCION:</strong></td>
        <td><?php echo beneficiario($pago['id_beneficiario'],'direccion'); ?></td>
      </tr>
      <tr>
        <td><strong>LA CANTIDAD DE:</strong></td>
        <td><font style="font-size:12px"><?php echo convertir_numeros(abs($pago['monto']));  ?></font></td>
      </tr>	
      <tr>
        <td><strong>POR CONCEPTO DE:</strong></td>
        <td><?php echo mayusculas($pago['concepto']); ?></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td valign="top">
    <table width="100%"  align='center' style="font-size:12px; border-top: 1px solid #000">
      <tr bgcolor="#CCCCCC">
        <td width='148'><b>SE.PR.AC.PA.GE.ES.SE</b></td>
        <td width='510'><p align="left"><b>PARTIDA</b></p></td>
        <td width='130'><p align="right"><b>MONTO</b></p></td>
        </tr>
      <?php

$sql = "SELECT * FROM movimientos_detalles WHERE id_movimiento = $id_movimiento ORDER BY id_detalle ASC";
$res = mysqli_query($bd,$sql);
				   
while($row=mysqli_fetch_array($res)){
echo "	<tr height='20'>
			<td align='left'><b>".formato_cod_partida(cod_partida($row["id_partida"]))."</b></td>
			<td align='left'>".recortar_texto(partida($row["id_partida"]),70)."</td>
			<td align='right'>".moneda($row["monto"]*-1,"NO")."</td>
			</tr>\n
			";		
			
		@$cantidad++;
		};
?>
      <tr>
        <td colspan='3' style="border-top: 1px solid #000"><p align="right"><strong>TOTAL A PAGAR: Bs. </strong><?php echo moneda($total_movimiento["total_movimiento"]*-1,"NO") ?></p></td>
        </tr>
    </table></td>
  </tr>
  
  <tr>
    <td></td>
  </tr>
  <tr>
    <td>
    <table width="100%"   style="border-collapse:collapse ">
     <tr valign="middle" style="font-size:10px; border: 1px solid #000">
    <td width="25%" align="center" style="border: 1px solid #000"><p><strong>ELABORADO POR</strong><br>
      <br>
      ___________________</br>
      <br>
      FECHA:   ___ / ___ / ___
    </p></td>
    <td width="25%" align="center" style="border: 1px solid #000"><p><strong>ADMINISTRACION</strong><br>
        <br>
___________________<br>
<?php //echo configuracion('firma_admon') ?><br>
FECHA:   ___ / ___ / ___ <br>
    </p></td>
    <td width="25%" align="center" style="border: 1px solid #000"><?php echo sistema('cargo_principal') ?><br>
      <br>
___________________<br>
<?php echo configuracion('firma_principal') ?><br>
FECHA:   ___ / ___ / ___ </td>
    <td width="25%" align="center" style="border: 1px solid #000">RECIBE CONFORME<br>
      <br>
      ___________________</br>
      <br>
      <?php echo "<b>".beneficiario($pago['id_beneficiario'],'rif_cedula')?><br>
    FECHA:   ___ / ___ / ___ </td>
  </tr>
    </table>
      </td>
  </tr>
</table>
<p>&nbsp;</p>
