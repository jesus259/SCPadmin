<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

$id_factura = $_REQUEST['id_factura'];
$factura = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM facturas WHERE id_factura = '$id_factura'"));
$id_movimiento = $factura['id_movimiento'];

$base = formato_moneda($factura['base'],"ITALIANO");
$exento = formato_moneda($factura['exento'],"ITALIANO");
?>

<html>
<head>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<script type="text/javascript" src="../funciones/funciones.js"></script>
<link rel="stylesheet" media="screen" href="../funciones/calendar.css?random=20051112"></link>
<script type="text/javascript" language="javascript" src="../funciones/calendar.js?random=20060118"></script>

<body>
<table width="100%" height="100%">
  <tr>
    <td  align="center">
<form action="mod_factura2.php" method="post" name="formulario" id="formulario" onSubmit="return confirm('ESTA SEGURO DE QUE TODOS LOS DATOS SON CORRECTOS')">
    <table width="400" class="tabla_formulario">
      <thead><tr>
        <td colspan="2" align="center">MODIFICAR FACTURA</td>
      </tr></thead>
      <tr>
        <td colspan="2" align="center"><strong>
          <input name="id_factura" type="hidden" id="id_factura" value="<?php echo $factura['id_factura']; ?>"/>
        </strong></td>
        </tr>
      <tr>
        <td align="right"><strong>FECHA</strong></td>
        <td width="217" align="left">
          <input name="fecha" type="text" class="fecha" id="fecha"
        required maxlength="0" autocomplete="off" value="<?php echo $factura['fecha'] ?>"
        onClick="displayCalendar(document.forms[0].fecha,'yyyy-mm-dd',this)"
         />
          <img src="../images/calendario.png"  height="15"></td>
      </tr>
      <tr>
        <td align="right"><strong><strong>NRO FACTURA </strong><br>
        </strong></td>
        <td align="left">
          <input name="nro_factura" type="text" id="nro_factura" maxlength="15"
          required value="<?php echo $factura['nro_factura']; ?>"
          autocomplete="off" style="width:100px; text-align:center" onKeyPress="return solo_montos(event)">
       </td>
      </tr>
      <tr>
        <td align="right"><strong>NRO CONTROL</strong></td>
        <td align="left"><input name="nro_control" type="text" id="nro_control" maxlength="15"
        required value="<?php echo $factura['nro_control']; ?>"
         autocomplete="off" style="width:100px; text-align:center"></td>
      </tr>
      <tr>
        <td align="right"><strong>BASE</strong></td>
        <td align="left">
        <input name="base" id="base" type="text" class="monto" autocomplete="off" placeholder="0.00" required autofocus
        onKeyPress="return solo_numeros(event)" onKeyUp="AmountFormatter(this.id);" 
        value="<?php echo $base; ?>"></td>
      </tr>
      <tr>
        <td align="right"><strong>EXENTO</strong></td>
        <td align="left">
        <input name="exento" id="exento" type="text" class="monto" autocomplete="off" placeholder="0.00" required autofocus
        onKeyPress="return solo_numeros(event)" onKeyUp="AmountFormatter(this.id);" 
        value="<?php echo $exento; ?>"></td>
      </tr>
      <tr>
        <td width="171" align="right"><strong>IVA %</strong></td>
        <td align="left">
          <input name="por_iva" type="text" id="por_iva" maxlength="3"
          required value="<?php echo $factura['por_iva']; ?>"
                autocomplete="off" style="text-align:center; width:50px" onKeyPress="return solo_montos(event)">
          </td>
      </tr>
      <tr>
          <td colspan="2" align="center"><strong>
            <input name="id_movimiento" type="hidden" id="id_movimiento" value="<?php echo $factura['id_movimiento']; ?>"/>
          </strong></td>
        </tr>
      <tfoot>
        <tr>
        <td colspan="2" align="center"><input name="guardar" type="submit"  id="guardar" value="GUARDAR"/></td>
      </tr></tfoot>
    </table>
</form>
</td>
  </tr>
</table>

</body>
</html>