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
	$id_banco = $_REQUEST['id_banco'];
	$tipo = $_REQUEST['tipo'];
	
	$parametro = parametro($id_movimiento);	
	$monto = formato_moneda($_REQUEST['monto'],"AMERICANO");
	$monto = $parametro.$monto;
	$fecha_emision = $_REQUEST['fecha_emision'];
	$descripcion = operacion_movimiento($id_movimiento)." (".nro_movimiento($id_movimiento).")"; 			
	
	$sql = "INSERT INTO pagos (id_banco, tipo, monto, estado, fecha_emision, descripcion) 
			VALUES ('$id_banco','$tipo','$monto','TRANSITO','$fecha_emision','$descripcion')";
	
	if(mysqli_query($bd,$sql))
		{
		$id_pago = mysqli_insert_id($bd);
		$sql = "INSERT INTO pagos_mov (id_movimiento, id_pago) VALUES ('$id_movimiento','$id_pago')";
		
		if(mysqli_query($bd,$sql))
			{
			mensaje("exito","PAGO REGISTRADO CON EXITO");
			saltar("reg_pago1.php?id_movimiento=$id_movimiento",1000);
			}
		}	
	else
		{
		mensaje("error","NO SE HA REGISTRADO EL PAGO, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
		saltar("reg_pago1.php?id_movimiento=$id_movimiento",3000);
		//echo $sql;
		}
}
?>
</p></td>
  </tr>
</table>
</body>