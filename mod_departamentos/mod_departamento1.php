<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

$id_departamento = @$_REQUEST['id_departamento'];
$row = mysqli_fetch_array(mysqli_query($bd,"SELECT departamento, referencia FROM departamentos WHERE id_departamento = $id_departamento"));
$departamento = $row['departamento'];
$referencia = $row['referencia'];
?>

<html>
<head>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<script type="text/javascript" src="../funciones/funciones.js"></script>

<body>
<table width="100%" height="100%">
  <tr>
    <td>
<form action="mod_departamento2.php" method="post" name="formulario" id="formulario" onSubmit="return confirm('ESTA SEGURO DE QUE TODOS LOS DATOS SON CORRECTOS')">
    <table width="450" class="tabla_formulario" align="center">
      <thead><tr>
        <td colspan="2" align="center">MODIFICAR DEPARTAMENTO</td>
      </tr></thead>
      <tr>
        <td colspan="2" align="center">
        <input type="hidden" name="id_departamento" value="<?php echo $id_departamento?>">&nbsp;</td>
        </tr>
      <tr>
        <td width="133" align="right"><strong>DEPARTAMENTO</strong></td>
        <td width="305" align="lfet"><input name="departamento" type="text" onKeyPress="return solo_letras(event)" size="40"
        required   value="<?php echo $departamento?>"
        placeholder="" autocomplete="off"></td>
      </tr>
      <tr>
        <td align="right"><strong>REFERENCIA</strong></td>
        <td><input name="referencia" type="text" id="referencia" onKeyPress="return solo_letras(event)"
        required   maxlength="20"
        placeholder="" autocomplete="off" value="<?php echo $referencia?>"></td>
      </tr>
      <tr>
        <td colspan="2" align="right">&nbsp;</td>
      </tr>
      <tfoot><tr>
        <td colspan="2" align="center"><?php boton_volver(); ?>&nbsp;<input name="modificar" type="submit" value="GUARDAR"/></td>
        </tr></tfoot>
    </table>
</form>
</td>
  </tr>
</table>

</body>
</html>