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
    <form action="reordenar2.php" method="post" name="formulario" id="formulario" onSubmit="return confirm('¿ESTA SEGURO QUE DESEA CONTINUAR?')" >
  <table width="400" align="center" class="tabla_formulario">
    <thead><tr>
      <td>REORDENAR Y NUMERAR</td>
    </tr></thead>
    <tr>
      <td align="center">&nbsp;</td>
    </tr>
    <tr>
      <td align="center"><strong>TABLA&nbsp;</strong>
        <input name="tabla" type="text" required/></td>
    </tr>
      <tr>
        <td align="center"><strong>CAMPO AUTONUMERICO</strong> &nbsp;
          <input name="autonumerico" type="text" required/></td>
      </tr>
      <tr>
        <td align="center"><strong>CAMPO DE ORDENADO</strong>
          <input name="campo_orden" type="text" required/></td>
      </tr>
      <tr>
        <td align="center"><strong>NUMERO DE INICIO </strong>
          <input name="inicio" type="text"  required/></td>
      </tr>
      
        <tr>
          <td align="center">&nbsp;</td>
        </tr>
        <tfoot>
        <tr>
      <td align="center"><input name="reordenar" type="submit" value="RE-ORDENAR"/></td>
    </tr></tfoot>
    </table>
</form>

</td>
  </tr>
</table>

</body>
</html>