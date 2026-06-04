<html>
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>
<link href="../main/estilo.php" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="../funciones/funciones.js"></script>


<body>
<table width="100%" height="95%" >
  <tr>
    <td>
    
    <form action="rec_clave2.php" method="post" name="formulario" id="formulario" onSubmit="return longitud('cedula_usu',6,8)">
    <table width="400" align="center" class="tabla_formulario">
      <thead><tr>
        <td align="center">RECUPERACION DE CLAVE DE USUARIO</td>
      </tr></thead>
      <tr>
        <td height="80" align="center"><strong>CEDULA </strong><strong>
          <input name="cedula_usu" id="cedula_usu" type="input" maxlength="8" required autofocus autocomplete="off" 
          onKeyPress="return solo_numeros(event)"/>&nbsp;</td>
      </tr>
      <tfoot><tr>
        <td align="center">
          <input type="button" name="volver" id="volver" value="VOLVER" onClick="window.location='login.php'">
          &nbsp;&nbsp;
          <input name="continuar" type="submit"  id="continuar" value="CONTINUAR"/></td>
      </tr></tfoot>
    </table>
</form>
    </td>
  </tr>
</table>
</body>
</html>

