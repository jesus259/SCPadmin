<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
$id_pago = $_REQUEST['id_pago'];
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
	<form action="eli_pago_lis2.php" method="post" name="formulario" id="formulario" >
    <table width="500" class="tabla_formulario fondo_claro" align="center">
      <thead><tr>
        <td colspan="3" align="center"><strong>¿ESTA SEGURO QUE DESEA ELIMININAR ESTE PAGO?</strong></td>
      </tr></thead>
      <tr>
        <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
        <td width="91" align="center"><p><img src="../images/mensajes/error.png" width="32" height="32"></p></td>
        <td width="286" align="center">RECUERDE QUE NO PODRA SER RECUPERADO</td>
        <td width="111" align="center"><input name="eliminar" type="submit" value="ELIMINAR" style="width: 80px; height: 50px"/></td>
      </tr>
      <tr>
        <td colspan="3" align="center">&nbsp;<input type="hidden" name="id_pago" value="<?php echo $id_pago ?>"></td>
      </tr>
    </table>
  </form>
 </td>
  </tr>
</table>
</body>
</html>