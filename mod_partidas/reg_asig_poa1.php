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
<form action="reg_asig_poa2.php" method="post" name="formulario" id="formulario" enctype="multipart/form-data"
onSubmit="return confirm('Esta seguro que todos los datos suministrados son correctos?')">
    <table width="100%" height="100%" class="tabla_formulario">
      <thead><tr>
        <td width="100%" align="center"><strong>REGISTRO DE ASIGNACION MEDIANTE  POA-TXT</strong></td>
      </tr></thead>
      <tr>
        <td align="center">
        <textarea name="txt" id="txt" style="width:100%; height: 100%; alignment-baseline: central"></textarea></td>
      </tr>
      <tfoot><tr>
        <td align="center">
          <input name="boton_limpiar" type="reset" id="boton_limpiar" value="LIMPIAR"/>
          &nbsp;
          <input name="registrar" type="submit" id="registrar" value="REGISTRAR"/></td>
      </tr></tfoot>
    </table>
</form>

</body>
</html>