<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

$identificador = $_REQUEST['identificador'];
$rif_cedula = $_REQUEST['rif_cedula'];
$nro_chequeo = @$_REQUEST['nro_chequeo'];
?>

<html>
<head>
<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<script type="text/javascript" src="../funciones/funciones.js"></script>

<body>

  <table width="100%" height="100%">
  <tr>
    <td align="center">
<form action="reg_ben4.php" method="post" name="formulario" id="formulario" onSubmit="return longitud('tel_cel',11,11)">
    <table width="400" class="tabla_formulario">
      <thead><tr>
        <td colspan="2" align="center">REGISTRO DEL BENEFICIARIO</td>
      </tr></thead>
      <tr>
        <td colspan="2" align="right">&nbsp;</td>
      </tr>
      <tr>
        <td width="193" align="right"><strong>RIF / CEDULA</strong></td>
        <td width="199" align="left"><strong>
          <select name="identificador" id="identificador" style="height: 23px">
            <option selected><?php echo $identificador; ?></option>
            <option>V</option>
            <option>E</option>
            <option>J</option>
            <option>G</option>
          </select>
        </strong>
          <input name="rif_cedula" type="text" id="rif_cedula" style="width: 75px; text-align: center"
        autocomplete="off" value="<?php echo $rif_cedula; ?>" required
         maxlength="9" onKeyPress="return solo_numeros(event)" />
          <input name="nro_chequeo" type="text" id="nro_chequeo" autocomplete="off" style="width: 30px; text-align: center"
        value="<?php echo $nro_chequeo; ?>" maxlength="1" onKeyPress="return solo_numeros(event)" /></td>
      </tr>
      <tr>
        <td align="right"><strong>NOMBRE / RAZON SOCIAL</strong></td> 
        <td><input name="nombres" type="text" id="nombres" autocomplete="off" required></td>
      </tr>
      <tr>
        <td align="right"><strong>TELEFONO 1</strong></td>
        <td><input name="telefono1" type="text" id="telefono1" maxlength="11" onKeyPress="return solo_numeros(event)"
        autocomplete="off" required  /></td>
      </tr>
      <tr>
        <td align="right"><strong>TELEFONO 2</strong></td>
        <td><input name="telefono2" type="text" id="telefono2" maxlength="11" onKeyPress="return solo_numeros(event)"
        autocomplete="off"  /></td>
      </tr>
      <tr>
        <td align="right"><strong>EMAIL</strong></td>
        <td><input name="email" type="text" id="email" autocomplete="off"/></td>
      </tr>
      <tr>
        <td align="right"><strong>TIPO</strong></td>
        <td>
          <?php
		$tipo = @$_REQUEST['tipo'];	
		echo $tipo;
		echo "<input name='tipo' type='hidden' id='tipo' value='$tipo'>";
		?>
        </td>
      </tr>
      <tr>
        <td colspan="2">&nbsp;</td>
      </tr>
      <tr>
        <td colspan="2" align="center" class="subtitulo">DIRECCION</td>
      </tr>
      <tr height="90px">
        <td colspan="2" align="center"><textarea name="direccion" id="direccion" cols="55" rows="4" required></textarea>
        </td>
      </tr>
      <tfoot><tr>
        <td colspan="2" align="center">
        <input name="registrar" type="submit"  id="registrar" value="REGISTRAR"/>
        </td>
      </tr></tfoot>
    </table>
    </form>    
	</td>
  </tr>
</table>

</body>
</html>