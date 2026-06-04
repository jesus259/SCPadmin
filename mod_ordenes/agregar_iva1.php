<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

$id_req = $_REQUEST['id_req'];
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
<form action="agregar_iva2.php" method="post" name="formulario" id="formulario"
onSubmit="return confirm('Esta seguro que todos los datos suministrados son correctos?')">
    <table width="350" class="tabla_formulario">
      <thead><tr>
        <td align="center">AGREGAR IMPUESTO AL VALOR AGREGADO          (IVA)
          <input type="hidden" name="id_req" id="id_req" value="<?php echo $id_req; ?>"></td>
      </tr></thead>
      <tr>
        <td align="center">&nbsp;</td>
      </tr>
      <tr>
        <td align="center" ><strong>BASE IMPONIBLE</strong>
          <input name="base" id="base" type="text" maxlength="20" required autocomplete="off" placeholder="0,00"
          autofocus class="monto" onKeyPress="return solo_numeros(event)" onKeyUp="AmountFormatter(this.id);">
          </td>
      </tr>	
      <tr>
        <td align="center"><strong>IVA </strong>
          <input name="por_iva" type="text" id="por_iva" maxlength="20" required autocomplete="off" placeholder="0"
          style="width:50px; text-align: right" onKeyPress="return solo_numeros(event)" value="16">&nbsp;<b>%</b>
          </td>
      </tr>
      <tr>
        <td align="right">&nbsp;</td>
      </tr>
      <tfoot><tr>
        <td align="center"><input type="button" name="volver" id="volver" value="VOLVER" onClick="window.history.back()">&nbsp;&nbsp;<input name="agregar" type="submit"  id="agregar" value="AGREGAR"/></td>
      </tr></tfoot>
  </table>
</form>
</td>
</tr>
</table>
</body>
</html>