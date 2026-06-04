<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

$id_beneficiario = $_REQUEST['id_beneficiario'];
$beneficiario = array_beneficiarios('id_beneficiario',$id_beneficiario);
$id_beneficiario = $beneficiario['id_beneficiario'];
?>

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
    <td>
<form action="mod_ben2.php" method="post" name="formulario" id="formulario" onSubmit="return confirm('ESTA SEGURO DE QUE TODOS LOS DATOS SON CORRECTOS')">
    <table width="500" align="center" class="tabla_formulario">
      <thead><tr>
        <td colspan="2" align="center">MODIFICAR BENEFICIARIO</td>
      </tr></thead>
      <tr>
        <td colspan="2" align="center">&nbsp;
        <input name="id_beneficiario" type="hidden" id="id_beneficiario" value="<?php echo $beneficiario['id_beneficiario']; ?>"/>
        </td>
      </tr>
      <tr>
        <td width="214" align="right"><strong>RIF / CEDULA
          
          </strong></td>
        <td width="274" align="left">
        <strong>
        <select name="identificador" id="identificador" style="height: 23px">
          <option selected><?php echo $beneficiario['identificador']; ?></option>
          <option>V</option>
          <option>E</option>
          <option>J</option>
          <option>G</option>
        </select>
        </strong>
        <input name="rif_cedula" type="text" id="rif_cedula" style="width: 75px; text-align: center"
        autocomplete="off" value="<?php echo $beneficiario['rif_cedula']; ?>" required
         maxlength="9" onKeyPress="return solo_numeros(event)" />
        <input name="nro_chequeo" type="text" id="nro_chequeo" autocomplete="off" style="width: 30px; text-align: center"
        value="<?php echo $beneficiario['nro_chequeo']; ?>" maxlength="1" onKeyPress="return solo_numeros(event)" />
        </td>
      </tr>
      <tr>
        <td align="right"><strong>NOMBRE / RAZON SOCIAL</strong></td>
        <td><input name="nombres" type="text" id="nombre" style="width: 200px"
        value="<?php echo $beneficiario['nombres']; ?>"  autocomplete="off" required
           ></td>
      </tr>
      <tr>
        <td align="right"><strong>TELEFONO 1</strong></td>
        <td><input name="telefono1" type="text" id="telefono1" maxlength="11" onKeyPress="return solo_numeros(event)" 
        value="<?php echo $beneficiario['telefono1']; ?>" autocomplete="off" required
         /></td>
      </tr>
      <tr>
        <td align="right"><strong>TELEFONO 2</strong></td>
        <td><input name="telefono2" type="text" id="telefono2" maxlength="11" onKeyPress="return solo_numeros(event)" 
        value="<?php echo $beneficiario['telefono2']; ?>" autocomplete="off"
         /></td>
      </tr>
      <tr>
        <td align="right"><strong>EMAIL</strong></td>
        <td>
        <input name="email" type="text" id="email" autocomplete="off" value="<?php echo $beneficiario['email']; ?>"
           /></td>
      </tr>
      <tr>
        <td align="right"><strong>TIPO</strong></td>
        <td><select name="tipo" id="tipo" required>
          <option value="<?php echo $beneficiario['tipo']; ?>" selected><?php echo $beneficiario['tipo']; ?></option>
          <option value="PROVEEDOR">PROVEEDOR</option>
          <option value="GOBIERNO">GOBIERNO</option>
        </select></td>
      </tr>
      <tr>
        <td colspan="2">&nbsp;</td>
      </tr>
      <tr>
        <td colspan="2" align="center" class="subtitulo">DIRECCION</td>
      </tr>
      <tr height="90px">
        <td colspan="2" align="center">
          <textarea name="direccion" id="direccion" cols="55" rows="4" required><?php echo $beneficiario['direccion']; ?></textarea></td>
      </tr>
      <tr>
        <td height="31" colspan="2" align="center" class="subtitulo"><input type="button" value="CUENTAS BANCARIAS"
          onClick="window.location='lis_ben_cuentas.php?id_beneficiario=<?php echo $beneficiario['id_beneficiario']; ?>'"/></td>
        </tr>
      <tfoot>
      </tfoot	>
<tr>
  <td colspan="2" align="center">&nbsp;</td>
</tr>
        <tfoot>
          
          <tr>
            <td colspan="2" align="center"><input name="guardar" type="submit"  id="guardar" value="GUARDAR"/></td>
          </tr></tfoot	>
    </table>
</form>
</td>
  </tr>
</table>

</body>
</html>