<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
$sistema = mysqli_fetch_array(mysqli_query($conf,"SELECT * FROM sistema WHERE 1"));
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
</head>

<body>
<table width="100%" height="100%">
  <tr>
    <td align="center">
  <form action="conf_sistema2.php" method="post" name="formulario" id="formulario">
  <table width="300" align="center" class="tabla_formulario">
    <thead><tr>
      <td align="center">CONFIGURAR SISTEMA</td>
    </tr></thead>
    <tr class="espaciar_row">
      <td align="center"><strong>TIEMPO DE SESION</strong>
        <input type="text" name="inactivo" id="inactivo" value="<?php echo $sistema['inactivo'] ;?>" size="5" required
        onKeyPress="return solo_numeros(event)"> 
        segundos</td>
      </tr>

    <tfoot><tr>
      <td align="center"><input name="cambiar" type="submit" id="cambiar" value="CAMBIAR"/></td>
    </tr></tfoot>
  </table>
</form>    
    </td>
  </tr>
</table>
</body>
</html>