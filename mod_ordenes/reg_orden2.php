<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
?>

<html>
<head>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<body>

<table width="100%" height="100%" >
  <tr>
    <td>
	<p align="center">
    <?php

if(isset($_REQUEST['registrar']))
	{
	$id_req = $_REQUEST['id_req'];		
	$fecha_orden = $_REQUEST['fecha_orden'];
	$tipo_req = $_REQUEST['tipo_req'];
	$nro_orden = nro_ultima_orden($tipo_req)+1;	
	$id_beneficiario = $_REQUEST['id_beneficiario'];
	$tipo_orden_req = tipo_orden_req($tipo_req);
	
	$sql = "UPDATE requisiciones SET
			fecha_orden = '$fecha_orden',
			id_beneficiario = $id_beneficiario,
			nro_orden = $nro_orden,
			estado = 'COMPROMETIDA'
			WHERE id_req = $id_req";
	//echo $sql;
	
	if(mysqli_query($bd,$sql))
		{
		mensaje("exito","ORDEN DE $tipo_orden_req REGISTADA EXITOSAMENTE");
		saltar("../mod_ordenes/reg_orden_det1.php?id_req=$id_req",1000);
		}
	else
		{
		mensaje("error","ERROR AL REGISTRAR LA ORDEN DE $tipo_orden_req, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
		saltar("reg_req_det1.php?id_req=$id_req",3000);
		}	
	}
?>
</p>
</td>
  </tr>
</table>
</body>
</html>