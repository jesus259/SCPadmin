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
	
	//PONER PRECIOS A 0
	mysqli_query($bd,"UPDATE requisiciones_detalles SET precio=0 WHERE id_req = $id_req");
	
	//PONER PRECIOS A 0
	$sql = "UPDATE requisiciones
			SET fecha_orden='0000-00-00', nro_orden=0, id_beneficiario=1, estado='EMITIDA'
			WHERE id_req = $id_req";
	$res = mysqli_query($bd,$sql);
		
	if($res)
		{
		mensaje("exito","ORDEN ELIMINADA EXITOSAMENTE");
		saltar("lis_ordenes.php",1000);
		}
	else
		{
		mensaje("error","NO SE HA PODIDO ELIMINAR ESTA ORDEN, CONSULTE AL ADMINISTRADOR DEL SISTEMA");
		saltar("reg_orden_det1.php?id_req=$id_req",3000);
		}
}
?>

 </td>
  </tr>
</table>
</body>
</html>