<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
$base = $_REQUEST['base'];

?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<script type="text/javascript" src="../funciones/funciones.js"></script>
</head>

<body>
<table width="100%" height="100%">
  <tr>
    <td align="center">
  
    <table width="500" class="tabla_formulario">
      <thead><tr>
        <td colspan="2" align="center"><strong>CALCULADORA DE IMPUESTOS</strong></td>
      </tr></thead>
      <tr>
        <td colspan="2" align="right">&nbsp;</td>
      </tr>
      <tr>
        <td width="250" align="right"><strong>BASE</strong></td>
        <td width="250" align="left">
          <input name="base" type="text" id="base" class="monto" maxlength="20" required autocomplete="off" placeholder="0,00"
            value="<?php echo $base ?>">
          </td>
      </tr>
      <tr>
        <td align="right"><strong>IVA
            <select name="por_iva" id="por_iva" required style="text-align:center">
              <option value="0" selected>NO CALCULAR</option>
              <option value="0.16">16%</option>
            </select>
        </strong></td>
        <td align="left">
        <input name="iva" type="text" id="iva" class="monto" placeholder="0,00" readonly></td>
      </tr>
      <tr>
        <td align="right"><strong>TOTAL FACTURA</strong></td>
        <td align="left">
        <input name="total_factura" type="text" id="total_factura" class="monto" placeholder="0,00" readonly></td>
      </tr>
      <tr>
        <td colspan="2" align="center">&nbsp;</td>
      </tr>
      <tr class="subtitulo">
        <td colspan="2" align="center"><strong>RETENCIONES</strong></td>
        </tr>
      <tr>
        <td colspan="2" align="center">&nbsp;</td>
        </tr>
      <tr>
        <td align="right"><strong>IVA
          <select name="por_ret_iva" id="por_ret_iva" required style="text-align:center">
            <option value="0" selected>NO CALCULAR</option>
            <option value="0.75">75%</option>
            <option value="0.100">100%</option>
          </select>
        </strong></td>
        <td align="left">DE  
          <input name="ret_iva" type="text" id="ret_iva" class="monto"  placeholder="0,00" readonly>
        </td>
      </tr>
      <tr>
        <td align="right"><strong>ISLR
          <select name="por_ret_islr" id="por_ret_islr" required style="text-align:center">
            <option value="0" selected>NO CALCULAR</option>
            <option value="0.02">JURIDICO (2%)</option>
            <option value="0.03">NATURAL (3%)</option>
          </select>
        </strong></td>
        <td align="left">
        DE  
          <input name="ret_islr" type="text" id="ret_islr" class="monto"  placeholder="0,00" readonly></td>
      </tr>
      <tr>
        <td align="right"><strong>EST. FIS. </strong>
            <select name="por_ret_est" id="por_ret_est" required style="text-align:center">
              <option value="0" selected>NO CALCULAR</option>
              <option value="0.01">1%</option>
            </select>
          </td>
        <td align="left">
        <input name="ret_est" type="text" id="ret_est" class="monto" placeholder="0,00" readonly></td>
      </tr>
      <tr>
        <td align="right"><strong>TOTAL RETENCIONES</strong></td>
        <td align="left">
        <input name="total_ret" type="text" id="total_ret" class="monto" placeholder="0,00" readonly></td>
      </tr>
      <tr>
        <td colspan="2">&nbsp;</td>
      </tr>
      <tr class="subtitulo">
        <td colspan="2" align="center"><strong>TOTAL
          <input name="total" type="text" id="total" class="monto" placeholder="0,00" readonly>
        </strong></td>
      </tr>
      <tr>
        <td colspan="2">&nbsp;</td>
      </tr>
      <tfoot><tr>
        <td colspan="2" align="center">
        <input name="volver" type="button" id="volver" value="VOLVER" onClick="window.history.back()"/></td>
      </tr></tfoot>
    </table>

</td>
</tr>
</table>
</body>
</html>