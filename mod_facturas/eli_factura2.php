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
<table width="100%" height="95%">
  <tr>
    <td><p align="center">
<?php
if(isset($_REQUEST['eliminar']))
	{
	$id_factura = $_REQUEST['id_factura'];
	$a = mysqli_fetch_array(mysqli_query($bd,"SELECT id_movimiento FROM facturas WHERE id_factura = $id_factura"));
	$id_movimiento = $a['id_movimiento'];
	$sql = "DELETE FROM facturas WHERE id_factura = '$id_factura'";
	$res = mysqli_query($bd,$sql);
		
	if($res)
		{
		mensaje("exito","FACTURA ELIMINADA EXITOSAMENTE");
		saltar("reg_factura1.php?id_movimiento=$id_movimiento",1000);
		}
	else
		{
		mensaje("error","NO SE HA PODIDO ELIMINAR ESTA FACTURA, CONSULTE AL ADMINISTRADOR DEL SISTEMA");
		saltar("reg_factura1.php?id_movimiento=$id_movimiento",4000);
		}
}
?>

 </td>
  </tr>
</table>
</body>
</html>