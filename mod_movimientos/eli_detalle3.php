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
	$id_detalle = $_REQUEST['id_detalle'];
	$id_movimiento = $_REQUEST['id_movimiento'];
	$sql = "DELETE FROM movimientos_detalles WHERE id_detalle = '$id_detalle'";
	$res = mysqli_query($bd,$sql);
		
	if($res)
		{
		mensaje("exito","DETALLE ELIMINADO EXITOSAMENTE");
		saltar("reg_movimiento_detalle1.php?id_movimiento=$id_movimiento",1000);
		}
	else
		{
		mensaje("error","NO SE HA PODIDO ELIMINAR ESTE DETALLE, CONSULTE AL ADMINISTRADOR DEL SISTEMA");
		saltar("reg_movimiento_detalle1.php?id_movimiento=$id_movimiento",4000);
		}
}
?>

 </td>
  </tr>
</table>
</body>
</html>