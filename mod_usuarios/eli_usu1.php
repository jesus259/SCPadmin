<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
$cedula_usu = $_REQUEST['cedula_usu'];
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
</head>

<body>
<table width="100%" height="100%">
  <tr>
    <td>
	<form action="eli_usu2.php" method="post" name="formulario" id="formulario" >
    <table width="500" align="center" class="tabla_formulario fondo_claro">
      <thead><tr>
        <td colspan="3" align="center">¿ESTA SEGURO QUE DESEA ELIMININAR ESTE USUARIO?</td>
      </tr></thead>
      <tr>
        <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
        <td width="91" align="center"><p><img src="../images/mensajes/error.png" width="32" height="32"></p></td>
        <td width="286" align="center"><strong><?php echo "<strong>".datos($cedula_usu,'nombre')."</strong><br>"; ?></strong><br>
          <br>
          RECUERDE QUE 
          NO PODRA SER RECUPERADO</td>
        <td width="111" align="center"><input name="eliminar" type="submit"  id="eliminar" value="ELIMINAR" style="width: 80px; height: 50px"/></td>
      </tr>
      <tr>
        <td colspan="3" align="center">&nbsp;<input type="hidden" name="cedula_usu" id="cedula_usu" value="<?php echo $cedula_usu ?>"></td>
      </tr>
    </table>
  </form>
 </td>
  </tr>
</table>
</body>
</html>