<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

$id_banco = @$_REQUEST['id_banco'];
$row = mysqli_fetch_array(mysqli_query($bd,"SELECT banco, nro_cuenta, tipo_cuenta, asignacion FROM bancos WHERE id_banco = $id_banco"));
$banco = $row['banco'];
$nro_cuenta = $row['nro_cuenta'];
$tipo_cuenta = $row['tipo_cuenta']; 
$asignacion = $row['asignacion'];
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
<form action="mod_banco2.php" method="post" name="formulario" id="formulario" onSubmit="return confirm('ESTA SEGURO DE QUE TODOS LOS DATOS SON CORRECTOS')">
    <table width="400" align="center" class="tabla_formulario">
      <thead><tr>
        <td colspan="2" align="center">MODIFICAR  BANCO</td>
      </tr></thead>
      <tr>
        <td colspan="2" align="center"><input type="hidden" name="id_banco" id="id_banco" value="<?php echo $id_banco?>">&nbsp;</td>
        </tr>
      <tr>
        <td width="154" align="right"><strong>BANCO</strong></td>
        <td width="234" align="lfet"><input name="banco" type="text" id="banco" onKeyPress="return solo_letras(event)" size="30"
        required   value="<?php echo $banco?>"
        placeholder="" autocomplete="off"></td>
      </tr>
      <tr>
        <td align="right"><strong>NUMERO DE CUENTA</strong></td>
        <td><input name="nro_cuenta" type="text" id="nro_cuenta" onKeyPress="return solo_letras(event)" size="30"
        required   maxlength="20"
        placeholder="" autocomplete="off" value="<?php echo $nro_cuenta?>"></td>
      </tr>

      <tr>
        <td width="155" align="right"><strong>TIPO DE CUENTA</strong></td>
        <td width="233" align="left">
          <select name="tipo_cuenta" id="tipo_cuenta" required>
            <option value="<?php echo $tipo_cuenta?>"><?php echo $tipo_cuenta?></option>
            <option value="CORRIENTE">CORRIENTE</option>
            <option value="AHORRO">AHORRO</option>
          </select>
        </td> 
      </tr>

      <tr>
        <td width="154" align="right"><strong>ASIGNACION</strong></td>
        <td width="234" align="lfet"><input name="asignacion" type="text" id="asignacion" onKeyPress="return solo_letras(event)" size="30"
        required  value="<?php echo $asignacion?>"
        placeholder="" autocomplete="off"></td>
      </tr>
      <tr>
        <td colspan="2" align="right">&nbsp;</td>
      </tr>
      <tfoot><tr>
        <td colspan="2" align="center">
        	<input name="modificar" type="submit"  id="modificar" value="GUARDAR"/></td>
        </tr><tfoot>
    </table>
</form>
</td>
  </tr>
</table>

</body>
</html>