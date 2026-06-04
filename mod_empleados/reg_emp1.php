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
    <form action="reg_emp2.php" method="post" name="formulario" onSubmit="return longitud('rif_cedula',6,8)" >
  <table width="300" align="center" class="tabla_formulario">
    <thead><tr>
      <td><strong>REGISTRAR EMPLEADO</strong></td>
    </tr></thead>
    <tr class="espaciar_row">
      <td align="center"><p><strong>CEDULA&nbsp;</strong>
          <select name="identificador" required style="height: 23px">
          <option selected></option>
          <option>V</option>
          <option>E</option>
        </select>
        &nbsp;
        <input name="rif_cedula" type="text" id="rif_cedula" style="width: 75px; text-align: center" autocomplete="off" required
         maxlength="9" onKeyPress="return solo_numeros(event)" />
        &nbsp;&nbsp;
        <input name="nro_chequeo" type="text" id="nro_chequeo" autocomplete="off" style="width: 30px; text-align: center"
        maxlength="1" onKeyPress="return solo_numeros(event)" />
      </p></td>
    </tr>
    <tfoot><tr>
      <td align="center">
        <input name="registrar" type="submit"  id="registrar" value="REGISTRAR"/></td>
    </tr></tfoot>
    </table>
</form>
</td>
  </tr>
</table>
</body>
</html>