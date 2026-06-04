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

if(isset($_REQUEST['agregar']))
	{
	$base = formato_moneda($_REQUEST['base'],"AMERICANO");
	if($base!=0.00)
		{
		$id_req = $_REQUEST['id_req'];
		$por_iva = $_REQUEST['por_iva'];
		$iva = $base*($por_iva/100);
		$id_partida = id_partida('51403180100');
	
		
		$sql = "INSERT INTO requisiciones_detalles (id_req, item, unidad, cantidad, precio, id_partida)
				VALUES ($id_req,'IVA','%',$por_iva,$iva,$id_partida)";
		$res = mysqli_query($bd,$sql);
				
		if($res)
			{
			mensaje("exito","IVA REGISTRADO CON EXITO");
			saltar("reg_orden_det1.php?id_req=$id_req",1000);
			}
		else
			{
			mensaje("error","NO SE HA REGISTRADO EL IVA, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
			volver(3000);
			}
		}
	else
		{
		mensaje("error","EL MONTO BASE DEL IVA DEBE SER MAYOR CERO");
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