<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
$id_req = $_REQUEST['id_req'];
$id_req_det = $_REQUEST['id_req_det'];
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
</head>

<body>
<table width="100%" height="100%"   >
  <tr>
    <td>
	<form action="eli_req_det2.php" method="post" name="formulario" id="formulario" >
    <table width="500" class="tabla_formulario fondo_claro" align="center">
      <thead><tr>
        <td colspan="3" align="center"><strong>¿ESTA SEGURO QUE DESEA ELIMININAR ESTE REGISTRO?</strong></td>
      </tr></thead>
      <tr>
        <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
        <td width="91" align="center"><p><img src="../images/mensajes/error.png" width="32" height="32"></p></td>
        <td width="286" align="center">RECUERDE QUE NO PODRA SER RECUPERADO</td>
        <td width="111" align="center"><input name="eliminar" type="submit"  value="ELIMINAR" style="width: 80px; height: 50px"/></td>
      </tr>
      <tr>
        <td colspan="3" align="center"><input type="hidden" name="id_req"value="<?php echo $id_req; ?>">
          &nbsp;<input type="hidden" name="id_req_det" value="<?php echo $id_req_det; ?>"></td>
      </tr>
    </table>
  </form>
 </td>
  </tr>
</table>
</body>
</html>