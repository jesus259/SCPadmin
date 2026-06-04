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
    <td align="center">    
    <form action="reg_usu2.php" method="post" name="formulario" id="formulario" onSubmit="return longitud('cedula_usu',6,8)" >
  <table width="350" class="tabla_formulario">
    <thead><tr><td width="247">REGISTRAR USUARIO</td></tr></thead>
    <tr class="fondo_claro">
      <td height="50" align="center" nowrap><strong>CEDULA</strong>
        <select name="nac" id="nac">
          <option>V</option>
          <option>E</option>
          </select>
        &nbsp;   
        <input name="cedula_usu" type="text" id="cedula_usu" maxlength="8" required autocomplete="off"
        onKeyPress="return solo_numeros(event)"/>&nbsp;&nbsp;
        <input name="registrar" type="submit"  id="registrar" value="REGISTRAR"/></td>
    </tr>
    </table>
</form>
</td>
  </tr>
</table>
</body>
</html>