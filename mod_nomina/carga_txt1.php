<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<script type="text/javascript" src="../funciones/funciones.js"></script>
</head>

<body>
<table width="100%" height="100%">
  <tr>
    <td>
<form action="carga_txt2.php" method="post" name="formulario" id="formulario" enctype="multipart/form-data"
onSubmit="return confirm('Esta seguro que desea continuar?')">
    <table width="400px" class="tabla_formulario" align="center">
      <thead>
     	<tr>
        <td>CARGAR ARCHIVO TXT</td>
        </tr>
      </thead>
      <tbody>
      <tr>
        <td align="center"><input name="id_movimiento" type="hidden" value="<?php echo $_REQUEST['id_movimiento']; ?>">&nbsp;</td>
        </tr>
      <tr>
        <td align="center"><input id="txt" name="txt" size="30" type="file" accept="text/txt"/></td>
        </tr>
      <tr>
        <td>&nbsp;</td>
        </tr>
      </tbody>
      <tfoot>
      <tr>      
        <td align="center">
        <input name="boton_limpiar" type="reset" id="boton_limpiar" value="LIMPIAR"/>
&nbsp;
<input name="registrar" type="submit" id="registrar" value="REGISTRAR"/></td>
        </tr>
       </tfoot>
    </table>
</form>
</td>
</tr>
</table>
</body>
</html>