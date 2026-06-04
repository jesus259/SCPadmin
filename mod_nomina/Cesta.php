<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
?>
        
<html>
<head>
<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<script type="text/javascript" src="../funciones/funciones.js"></script>
</head>

<body>

<table width="100%" height="100%">
  <tr>
    <td>
    <form action="cestaticket.php" method="GET" name="formulario" id="formulario" onSubmit="return confirm('¿ESTA SEGURO QUE DESEA CONTINUAR?')" >
  <table width="400" align="center" class="tabla_formulario">
    <thead><tr>
      <td>GENERAR NOMINA-PAGO CESTA TICKET</td>
    </tr></thead>
    <tr>
      <td align="center">&nbsp;</td>
    </tr>
      <tr>
        <td align="center"><strong>MONTO INDIVIDUAL</strong>
          <input name="monto" type="number" required/></td>
      </tr>
        <tr>
          <td align="center">&nbsp;</td>
        </tr>
        <tfoot>
        <tr>
      <td align="center"><input name="cesta" type="submit" value="GENERAR"/></td>
    </tr></tfoot>
    </table>
</form>

</td>
  </tr>
</table>

</body>
</html>