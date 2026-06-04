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
	$id_movimiento = $_REQUEST['id_movimiento'];
	$id_partida = $_REQUEST['id_partida'];
		
	$parametro = parametro($id_movimiento);	
	$monto = formato_moneda($_REQUEST['monto'],"AMERICANO");
	$monto = $parametro.$monto;
	
	$existe_partida = mysqli_num_rows(mysqli_query($bd,"SELECT * FROM movimientos_detalles WHERE id_movimiento = $id_movimiento AND id_partida = $id_partida"));
	
	if($existe_partida==0)
		{		
		$sql = "INSERT INTO movimientos_detalles (id_movimiento, id_partida, monto)	VALUES ('$id_movimiento','$id_partida','$monto')";
		$res = mysqli_query($bd,$sql);
			
		if($res)
			{
			mensaje("exito","MOVIMIENTO REGISTRADO CON EXITO");
			saltar("reg_movimiento_detalle1.php?id_movimiento=$id_movimiento",1000);
			}
		else
			{
			mensaje("error","NO SE HA REGISTRADO EL MOVIMIENTO, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
			volver(3000);
			}
		}
	else
		{
		mensaje("error","ESTA PARTIDA YA SE ENCUENTRA REGISTRADA");
		volver(3000);
		}
}
?>
</p></td>
  </tr>
</table>
</body>