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
	$id_pago = $_REQUEST['id_pago'];
	$pago = mysqli_fetch_array(mysqli_query($bd,"SELECT id_movimiento FROM pagos, pagos_mov WHERE pagos.id_pago = pagos_mov.id_pago AND pagos.id_pago = $id_pago"));
	$id_movimiento = $pago['id_movimiento'];
	$sql = "DELETE FROM pagos WHERE id_pago = $id_pago";
	$res = mysqli_query($bd,$sql);
		
	if($res)
		{
		mensaje("exito","PAGO ELIMINADO EXITOSAMENTE");
		saltar("reg_pago1.php?id_movimiento=$id_movimiento",1000);
		}
	else
		{
		mensaje("error","NO SE HA PODIDO ELIMINAR ESTE DETALLE, CONSULTE AL ADMINISTRADOR DEL SISTEMA");
		saltar("reg_pago1.php?id_movimiento=$id_movimiento",4000);
		}
}
?>

 </td>
  </tr>
</table>
</body>
</html>