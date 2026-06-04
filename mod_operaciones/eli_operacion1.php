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
<form action="eli_operacion2.php" method="post" name="formulario" id="formulario" onSubmit="return confirm('ESTA SEGURO DE QUE DESEA ELIMINAR ESTE TIPO DE OPERACION')">
    <table width="350" align="center" class="tabla_formulario">
      <thead><tr>
        <td align="center">ELIMINAR TIPO DE OPERACION
          <input type="hidden" name="id_operacion" id="id_operacion" value="<?php echo $id_operacion?>">
        </td>
      </tr></thead>
      <tr class="espaciar_row">
        <td align="center"><strong><?php echo $operacion." (".$parametro.")"; ?></strong></td>
      </tr>
      <tfoot><tr>
        <td align="center">
          <input type="button" name="cancelar" id="cancelar" value="CANCELAR" onClick="window.location='lis_operaciones.php'">&nbsp;&nbsp;
          <input name="eliminar" type="submit"  id="eliminar" value="ELIMINAR"/>
          </td>
      </tr></tfoot>
    </table>
</form>
</td>
  </tr>
</table>
</body>
</html>