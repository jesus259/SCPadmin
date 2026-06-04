<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<script type="text/javascript" src="../funciones/funciones.js"></script>
<link rel="stylesheet" media="screen" href="../funciones/calendar.css?random=20051112"></link>
<script type="text/javascript" language="javascript" src="../funciones/calendar.js?random=20060118"></script>

<script language="javascript">
function ContarCaracteres(field, count, max) {
if (field.value.length > max)
field.value = field.value.substring(0, max);
else
count.value = max - field.value.length;
}
</script>
</head>

<body>
<table width="100%" height="100%"   >
  <tr>
    <td align="center">
  
<!-- onSubmit="return (valida() && confirm('Esta seguro que todos los datos suministrados son correctos?'))"> -->

<form action="gen_xml_islr2.php" method="post" name="formulario" id="formulario"
onSubmit="return confirm('Esta seguro que los parametros suministrados son correctos?')">
    <table width="400" class="tabla_formulario">
      <thead><tr>
        <td width="642" align="center">GENERAR ARCHIVO XML RETENCIONES ISLR</td>
      </tr></thead>
      <tr>
        <td align="center">&nbsp;</td>
      </tr>
      <tr>
        <td align="center"><strong>MES 
          <select name="mes" id="mes" required style="width:150px; text-align:center">
            <option value="" selected>SELECCIONE...</option>
            <option value="ENERO">ENERO</option>
            <option value="FEBRERO">FEBRERO</option>
            <option value="MARZO">MARZO</option>
            <option value="ABRIL">ABRIL</option>
            <option value="MAYO">MAYO</option>
            <option value="JUNIO">JUNIO</option>
            <option value="JULIO">JULIO</option>
            <option value="AGOSTO">AGOSTO</option>
            <option value="SEPTIEMBRE">SEPTIEMBRE</option>
            <option value="OCTUBRE">OCTUBRE</option>
            <option value="NOVIEMBRE">NOVIEMBRE</option>
            <option value="DICIEMBRE">DICIEMBRE</option>
            </select>
          &nbsp;<img src="../images/calendario.png"  height="15"></strong></td>
      </tr>
      <tr>
        <td align="center">&nbsp;</td>
      </tr>
      <tr>
        <td align="center"><strong>SUSTRANEDO PARA PERSONAS NATURALES</strong></td>
      </tr>
      <tr>
        <td align="center"><input name="base" id="base" type="text" required autocomplete="off" class="monto" maxlength="20"
              placeholder="0,00" onKeyPress="return solo_numeros(event)" onKeyUp="AmountFormatter(this.id);">
        </td>
      </tr>
      <tr>
        <td align="center">&nbsp;</td>
      </tr>
      <tfoot><tr>
        <td align="center"><input name="generar" type="submit"  id="generar" value="GENERAR"/></td>
      </tr></tfoot>
    </table>
</form>
</td>
</tr>
</table>
</body>
</html>