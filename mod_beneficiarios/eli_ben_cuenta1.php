<?php
include("../login/logueado.php");

$id_beneficiario = $_REQUEST['id_beneficiario'];
$id_ben_cuenta = $_REQUEST['id_ben_cuenta'];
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
	<form action="eli_ben_cuenta2.php" method="post" name="formulario" id="formulario" >
    <table width="500" class="tabla_formulario fondo_claro" align="center">
      <thead><tr>
        <td colspan="3" align="center"><strong>¿ESTA SEGURO QUE DESEA ELIMININAR ESTA CUENTA?</strong></td>
      </tr></thead>
      <tr>
        <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
        <td width="91" align="center"><p><img src="../images/mensajes/error.png" width="32" height="32"></p></td>
        <td width="286" align="center">RECUERDE QUE NO PODRA SER RECUPERADA</td>
        <td width="111" align="center"><input name="eliminar" type="submit" value="ELIMINAR" style="width: 80px; height: 50px"/></td>
      </tr>
      <tr>
        <td colspan="3" align="center"><input type="hidden" name="id_beneficiario" value="<?php echo $id_beneficiario ?>">
          &nbsp;<input type="hidden" name="id_ben_cuenta" value="<?php echo $id_ben_cuenta ?>"></td>
      </tr>
    </table>
  </form>
 </td>
  </tr>
</table>
</body>
</html>