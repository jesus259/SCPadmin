<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
?>
        
<html>
<head>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>
<script type="text/javascript" src="../funciones/funciones.js"></script>

<body>

<table width="100%" height="100%" >
  <tr>
    <td>
    <form action="reconvertir2.php" method="post" name="formulario" id="formulario"  >
  <table width="400" align="center" class="tabla_formulario">
    <thead><tr>
      <td>RECONVERSION</td>
    </tr></thead>
    <tr>
      <td align="center"><p><strong><br>
        TABLA&nbsp;</strong>
        <input name="tabla" type="text"  id="tabla"  required/>
        </p>
        <p><strong>CAMPO AUTONUMERICO</strong> &nbsp;
          <input name="autonumerico" type="text"  id="autonumerico" required/>
  <br>
          <br>
          <strong>CAMPO</strong> &nbsp;
          <input name="campo" type="text" id="campo" required/>
          </p>
        <p><strong>OPERADOR</strong>
  <select name="operador" id="operador">
    <option>*</option>
    <option>/</option>
  </select>
          &nbsp;<input name="valor" type="text"  id="valor" required/>
          <br>
          <br>
          </p></td>
    </tr>
    <tfoot><tr>
      <td align="center"><input name="reconvertir" type="submit"  id="reconvertir" value="RE-CONVERTIR"/></td>
    </tr></tfoot>
    </table>
</form>

</td>
  </tr>
</table>

</body>
</html>