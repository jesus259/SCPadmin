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
$id_movimiento = $_REQUEST['id_movimiento'];
$id_detalle = $_REQUEST['id_detalle'];
$cant_pagos = @mysqli_num_rows(mysqli_query($bd,"SELECT id_movimiento FROM pagos WHERE id_movimiento = $id_movimiento"));
if($cant_pagos == 0)
	{
	saltar("eli_retencion2.php?id_movimiento=$id_movimiento&id_detalle=$id_detalle",0);
	}
else
	{
	mensaje("error","NO SE HA PODIDO ELIMINAR ESTE MOVIMIENTO POR QUE EXISTEN PAGOS ASOCIADOS A ESTE MOVIMIENTO");
	saltar("reg_movimiento_detalle1.php?id_movimiento=$id_movimiento",4000);
	}
?>

 </td>
  </tr>
</table>
</body>
</html>