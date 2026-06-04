<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
?>

<html>
<head>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<script type="text/javascript" src="../funciones/funciones.js"></script>
<link rel="stylesheet" media="screen" href="../funciones/calendar.css?random=20051112"></link>
<script type="text/javascript" language="javascript" src="../funciones/calendar.js?random=20060118"></script>

<body>

  <table width="100%" height="100%"   >
  <tr>
    <td align="center">
<form action="reg_departamento2.php" method="post" name="formulario" id="formulario" onSubmit="return longitud('tel_cel',11,11)">
    <table width="450" class="tabla_formulario">
      <thead><tr>
        <td colspan="2" align="center">REGISTRAR DEPARTAMENTO</td>
      </tr></thead>
      <tr>
        <td colspan="2" align="right">&nbsp;</td>
        </tr>
      <tr>
        <td width="133" align="right"><strong>DEPARTAMENTO</strong></td>
        <td width="305" align="lfet">
        <input name="departamento" type="text" id="departamento" onKeyPress="return solo_letras(event)" size="40"
        required  
        autocomplete="off"></td> 
        </tr>
      <tr>
        <td align="right"><strong>REFERENCIA</strong></td>
        <td><input name="referencia" type="text" id="referencia" onKeyPress="return solo_letras(event)"
        required   maxlength="20"
        autocomplete="off"></td>
      </tr>
      <tr>
        <td colspan="2">&nbsp;</td>
      </tr>
      <tfoot><tr>
        <td colspan="2" align="center"><?php boton_volver(); ?>&nbsp;
          <input name="boton_registrar" type="submit"  id="boton_registrar" value="REGISTRAR"/>
          </td>
      </tr></tfoot>
    </table>
    </form>    
	</td>
  </tr>

</table>
</body>
</html>