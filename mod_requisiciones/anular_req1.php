<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
$id_req = $_REQUEST['id_req'];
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
	<form action="anular_req2.php" method="post" name="formulario" id="formulario" >
    <table width="500" align="center" class="tabla_formulario fondo_claro">
      <thead><tr>
        <td colspan="3" align="center"><strong>¿ESTA SEGURO QUE DESEA ANULAR ESTA REQUISICION?</strong></td>
      </tr></thead>
      <tr>
        <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
        <td width="91" align="center"><p><img src="../images/mensajes/error.png" width="32" height="32"></p></td>
        <td width="286" align="center"><strong>RECUERDE QUE NO PODRA SER RECUPERADA</strong></td>
        <td width="111" align="center"><input name="anular" type="submit"  id="anular" value="ANULAR" style="width: 80px; height: 50px"/></td>
      </tr>
      <tr>
        <td colspan="3" align="center">&nbsp;<input type="hidden" name="id_req" id="id_req" value="<?php echo $id_req ?>"></td>
      </tr>
    </table>
  </form>
 </td>
  </tr>
</table>
</body>
</html>