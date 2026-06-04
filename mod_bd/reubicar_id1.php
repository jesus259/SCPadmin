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
    <form action="reubicar_id2.php" method="post" name="formulario" id="formulario" onSubmit="return confirm('¿ESTA SEGURO QUE DESEA CONTINUAR?')" >
  <table width="400" align="center" class="tabla_formulario">
    <thead><tr>
      <td>REUBICAR ID MOVIMIENTO</td>
    </tr></thead>
    <tr>
      <td align="center">&nbsp;</td>
    </tr>
      <tr>
        <td align="center"><strong>ID MOVIMIENTO A REUBICAR </strong>
          <input name="id_movimiento" type="text" size="10" required/></td>
      </tr>
      
        <tr>
          <td align="center">&nbsp;</td>
        </tr>
        <tr>
          <td align="center"><strong> POSICION A REUBICAR</strong>
            <input name="id_reubicacion" type="text" size="10" required/></td>
        </tr>
        <tr>
          <td align="center">&nbsp;</td>
        </tr>
        <tfoot>
        <tr>
      <td align="center"><input name="reordenar" type="submit" value="RE-UBICAR"/></td>
    </tr></tfoot>
    </table>
</form>

</td>
  </tr>
</table>

</body>
</html>