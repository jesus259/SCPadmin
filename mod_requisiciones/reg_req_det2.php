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
	$item = strtoupper($_REQUEST['item']);
	$unidad = strtoupper($_REQUEST['unidad']);		
	$cantidad = $_REQUEST['cantidad'];
	$array_partida = mysqli_fetch_array(mysqli_query($bd,"SELECT id_partida FROM `partidas` ORDER BY id_partida ASC LIMIT 1"));
	$id_partida = $array_partida['id_partida'];
	
		
	$sql = "INSERT INTO requisiciones_detalles (id_req, item, unidad, cantidad, id_partida)
			VALUES ($id_req,'$item','$unidad',$cantidad,$id_partida)";
	$res = mysqli_query($bd,$sql);
			
	if($res)
		{
		mensaje("exito","ITEM REGISTRADO CON EXITO");
		saltar("reg_req_det1.php?id_req=$id_req",1000);
		}
	else
		{
		mensaje("error","NO SE HA REGISTRADO EL ITEM, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA<BR>$sql");
		volver(3000);
		}
	}
?>
</p></td>
  </tr>
</table>
</body>