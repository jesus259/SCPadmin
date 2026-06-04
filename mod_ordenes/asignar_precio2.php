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

if(isset($_REQUEST['asignar']))
	{
	$precio = formato_moneda($_REQUEST['precio'],"AMERICANO");
	if($precio!=0.00){
		$id_req = $_REQUEST['id_req'];
		$id_req_det = $_REQUEST['id_req_det'];
		$id_partida = $_REQUEST['id_partida'];
		
			
		$sql = "UPDATE requisiciones_detalles SET id_partida = $id_partida, precio = $precio WHERE id_req_det = $id_req_det";
		
		if(mysqli_query($bd,$sql))
			{
			mensaje("exito","ASIGNACION REALIZADA CON EXITO");
			saltar("reg_orden_det1.php?id_req=$id_req",1000);
			}
		else
			{
			mensaje("error","ERROR AL REALIZAR LA ASIGNACION<br>CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
			saltar("reg_orden_det1.php?id_req=$id_req",3000);
			echo mysqli_error();
			}	
		}
	else
		{
		mensaje("error","EL PRECIO UNITARIO DEBE SER MAYOR A CERO");
		volver(3000);
		}	
	}
?>
</p>
</td>
  </tr>
</table>
</body>
</html>