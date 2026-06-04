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
?>

<html>
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>

<body style="font-family: Arial; font-size:9px">
<!-- <body  style="font-family: Arial"> -->

<table width="817"  align="center"    style="font-size:12px"> 
  <tr>
    <td align="right" height="110px">&nbsp;</td>
    </tr>
    <tr height="30px">
      <td valign="top" align="" height="335px" style="border: 1px solid #FFF">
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
          <td style="text-align:right; width: 500px; vertical-align:bottom" height="50">
		  <font style="font-size:12px">
		  <?php echo fecha_cheque($pago['fecha_emision'],'dia');?>
          <?php for($i=1;$i<=10;$i++){echo "&nbsp;";} ?>
		  <?php echo fecha_cheque($pago['fecha_emision'],'anio');?>
          <?php for($i=1;$i<=116;$i++){echo "&nbsp;";} ?>
          </font></td>
        </tr>
      </table>
      <!-- FIN DE CHEQUE -->
	  <br><br></td>
    </tr>
</table>
<p>&nbsp;</p>
