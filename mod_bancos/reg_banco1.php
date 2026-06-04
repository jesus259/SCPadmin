<html>
<head>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<script type="text/javascript" src="../funciones/funciones.js"></script>
<link rel="stylesheet" media="screen" href="../funciones/calendar.css?random=20051112"></link>
<script type="text/javascript" language="javascript" src="../funciones/calendar.js?random=20060118"></script>

<body>
  <table width="100%" height="100%">
  <tr>
    <td align="center">
<form action="reg_banco2.php" method="post" name="formulario" id="formulario" onSubmit="return longitud('tel_cel',11,11)">
    <table width="400" class="tabla_formulario">
      <thead><tr>
        <td colspan="2" align="center">REGISTRAR BANCO</td>
      </tr></thead>
      <tr>
        <td colspan="2" align="right">&nbsp;</td>
        </tr>
      <tr>
        <td width="155" align="right"><strong>BANCO</strong></td>
        <td width="233" align="left"><input name="banco" type="text" id="banco" onKeyPress="return solo_letras(event)" size="30"
        required autocomplete="off"></td> 
        </tr>
      <tr>
        <td align="right"><strong>NUMERO DE CUENTA</strong></td>
        <td><input name="nro_cuenta" type="text" id="nro_cuenta" onKeyPress="return solo_numeros(event)" size="30"
        required maxlength="20" autocomplete="off"></td>
      </tr>
      <tr>
        <td width="155" align="right"><strong>TIPO DE CUENTA</strong></td>
        <td width="233" align="left">
          <select name="tipo_cuenta" id="tipo_cuenta" required>
            <option value=""></option>
            <option value="CORRIENTE">CORRIENTE</option>
            <option value="AHORRO">AHORRO</option>
          </select>
        </td> 
      </tr>
      <tr>
        <td width="154" align="right"><strong>ASIGNACION</strong></td>
        <td width="234" align="lfet"><input name="asignacion" type="text" id="asignacion" onKeyPress="return solo_letras(event)" size="30"
        required"
        placeholder="" autocomplete="off"></td>
      </tr>
      <tr>
        <td colspan="2">&nbsp;</td>
      </tr>
      <tfoot><tr>
        <td colspan="2" align="center">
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