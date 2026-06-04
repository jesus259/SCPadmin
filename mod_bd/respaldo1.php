<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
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
<form action="respaldo2.php" method="post" name="formulario" id="formulario"
onSubmit="return confirm('Esta seguro que los parametros suministrados son correctos?')">
    <table width="400" class="tabla_formulario">
      <thead><tr>
        <td align="center">RESPALDAR BASES DE DATOS</td>
      </tr></thead>
      <tr>
        <td align="right">&nbsp;</td>
      </tr>
      <tr>
        <td align="center">
        <h3>HAGA CLICK EN EL BOTON RESPALDAR PARA<br>
        EFECTUAR UN RESPALDO COMPLETO DE LA BASE DE<br>
        DATOS ACTUALIZADA HASTA ESTE MOMENTO</h3>
         </td>
      </tr>
      <tfoot><tr>
        <td align="center">
        <input name="respaldar" type="submit"  id="respaldar" value="RESPALDAR"/></td>
      </tr></tfoot>
    </table>
</form>
</td>
</tr>
</table>
</body>
</html>