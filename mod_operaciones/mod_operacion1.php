<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

$id_operacion = @$_REQUEST['id_operacion'];
$row = mysqli_fetch_array(mysqli_query($bd,"SELECT operacion, parametro FROM operaciones WHERE id_operacion = $id_operacion"));
$parametro = $row['parametro'];
$operacion = $row['operacion'];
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
<form action="mod_operacion2.php" method="post" name="formulario" id="formulario" onSubmit="return confirm('ESTA SEGURO DE QUE TODOS LOS DATOS SON CORRECTOS')">
    <table width="400" align="center" class="tabla_formulario">
      <thead><tr>
        <td>MODIFICAR TIPO DE OPERACION          </td>
      </tr></thead>
      <tr>
        <td align="center"><input type="hidden" name="id_operacion" id="id_operacion" value="<?php echo $id_operacion?>"></td>
      </tr>
      <tr>
        <td align="center"><input name="operacion" type="text" id="operacion"
        onKeyPress="return solo_letras(event)" size="40" required 
        placeholder="Tipo de Operación..." autocomplete="off" value="<?php echo $operacion?>"></td>
        </tr>
      <tr>
        <td align="center"><strong>PARAMETRO </strong>
          <select name="parametro" id="parametro" required style="width: 40px">
            <option value="<?php echo $parametro?>" selected><?php echo $parametro?></option>
            <option value="+">+</option>
            <option value="-">-</option>
          </select></td>
      </tr>
      <tr>
        <td align="right">&nbsp;</td>
      </tr>
      <tfoot><tr>
        <td align="center" >
        <input type="button" name="cancelar" id="cancelar" value="CANCELAR" onClick="window.location='lis_operaciones.php'">
        &nbsp;&nbsp;
        <input name="modificar" type="submit" id="modificar" value="GUARDAR"/></td>
        </tr></tfoot>
    </table>
</form>
</td>
  </tr>
</table>

</body>
</html>