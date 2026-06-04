<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
</head>

<body>
<table width="100%" height="95%"  >
  <tr>
    <td><p align="center">
<?php
if(isset($_REQUEST['eliminar']))
	{
	$id_req = $_REQUEST['id_req'];
	$id_req_det = $_REQUEST['id_req_det'];
	$sql = "DELETE FROM requisiciones_detalles WHERE id_req_det = $id_req_det";	
	if(mysqli_query($bd,$sql))
		{
		mensaje("exito","DETALLE ELIMINADO EXITOSAMENTE");
		saltar("reg_orden_det1.php?id_req=$id_req",1000);
		}
	else
		{
		mensaje("error","NO SE HA PODIDO ELIMINAR ESTE DETALLE, CONSULTE AL ADMINISTRADOR DEL SISTEMA");
		saltar("reg_orden_det1.php?id_req=$id_req",3000);
		}
	}
?>

 </td>
  </tr>
</table>
</body>
</html>