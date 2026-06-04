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
$id_req = $_REQUEST['id_req'];
@$cant_detalles = mysqli_num_rows(mysqli_query($bd,"SELECT id_req_det FROM requisiciones_detalles WHERE id_req = $id_req"));
if($cant_detalles == 0)
	{
	saltar("eli_req2.php?id_req=$id_req",0);
	}
else
	{
	mensaje("error","NO SE HA PODIDO ELIMINAR ESTE MOVIMIENTO POR QUE EXISTEN DETALLES ASOCIADOS A ESTA REQUISICION");
	saltar("reg_req_det1.php?id_req=$id_req",3000);
	}
?>

 </td>
  </tr>
</table>
</body>
</html>