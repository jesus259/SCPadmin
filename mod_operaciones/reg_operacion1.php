<html>
<head>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<script type="text/javascript" src="../funciones/funciones.js"></script>

<body>
  <table width="100%" height="100%">
  <tr>
    <td align="center">
<form action="reg_operacion2.php" method="post" name="formulario" id="formulario" onSubmit="return confirm('ESTA SEGURO DE QUE TODOS LOS DATOS SON CORRECTOS')">
    <table width="400" class="tabla_formulario">
      <thead><tr>
        <td align="center">REGISTRAR TIPO DE OPERACION</td>
      </tr></thead>
      <tr>
        <td align="right">&nbsp;</td>
        </tr>
      <tr>
        <td align="center">
        <input name="operacion" type="text" id="operacion" onKeyPress="return solo_letras(event)" size="40"
        required
        placeholder="ESCRIBA AQUI..." autocomplete="off"></td>
        </tr>
      <tr>
        <td align="center"><strong>PARAMETRO </strong>
          <select name="parametro" id="parametro" required
           >
          <option value="" selected></option>
          <option value="+">+</option>
          <option value="-">-</option>
        </select>
        </td>
      </tr>
      <tr>
        <td>&nbsp;</td>
      </tr>
      <tfoot><tr>
        <td align="center">
          <input name="boton_registrar" type="submit" id="boton_registrar" value="REGISTRAR"/>
          </td>
      </tr></tfoot>
    </table>
    </form>
   	</td>
  </tr>
</table>
</body>
</html>