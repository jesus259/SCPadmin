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

if(isset($_REQUEST['guardar']))
	{
	//CAMPOS
	$id_pago = $_REQUEST['id_pago'];
	$tipo = $_REQUEST['tipo'];
	$fecha_emision = $_REQUEST['fecha_emision'];
	$referencia = $_REQUEST['referencia'];
	$parametro = $_REQUEST['parametro'];
	$monto = formato_moneda($_REQUEST['monto'],"AMERICANO");
	$monto = $monto * $parametro;
	$estado = $_REQUEST['estado'];
	$fecha_cobro = $_REQUEST['fecha_cobro'];
	$descripcion = strtoupper(trim($_REQUEST['descripcion1']." ".$_REQUEST['descripcion2']));
	
	//RETORNO
	$retorno = $_REQUEST['retorno'];
	$movimiento = mysqli_fetch_array(mysqli_query($bd,"SELECT id_movimiento FROM pagos, pagos_mov WHERE pagos.id_pago = pagos_mov.id_pago AND pagos.id_pago = $id_pago"));
	$id_movimiento = @$movimiento['id_movimiento'];
	
	$array_pago = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM pagos WHERE pagos.id_pago = $id_pago"));
	$id_banco = $array_pago['id_banco'];
	
	$sql = "UPDATE pagos SET
			fecha_emision = '$fecha_emision',
			referencia = '$referencia',
			monto = '$monto',
			estado = '$estado',
			fecha_cobro = '$fecha_cobro',
			descripcion = '$descripcion'
			WHERE id_pago = $id_pago";
	
		if(mysqli_query($bd,$sql))
			{
			mensaje("exito","EL PAGO SE HA ACTUALIZADO EXITOSAMENTE");
			@$retardo = 1000;
			}
		else
			{
			mensaje("error","ERROR AL ACTUALIZAR EL PAGO, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
			@$retardo = 3000;
			}
	if($retorno=="cierre")
		{
		echo "<script>setTimeout(\"opener.location.reload(); close();\",1000)</script>";
		}
	else{
		saltar("$retorno.php?id_banco=$id_banco&id_movimiento=$id_movimiento",$retardo);
		}
	}

?>
</p>
</td>
  </tr>
</table>
</body>
</html>