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

if(isset($_REQUEST['modificar']))
	{
	$fecha_movimiento = $_REQUEST['fecha_movimiento'];
	$fecha_oficio = $_REQUEST['fecha_oficio'];
	$id_departamento = $_REQUEST['id_departamento'];	
	$nro_oficio = str_pad($_REQUEST['nro_oficio'],4,"0",STR_PAD_LEFT);
	$id_operacion = $_REQUEST['id_operacion'];
	$nuevo_id_movimiento = $_REQUEST['nuevo_id_movimiento'];
	$nro_movimiento = $_REQUEST['nro_movimiento'];
	$estado_mov = $_REQUEST['estado_mov'];
	$id_beneficiario = $_REQUEST['id_beneficiario'];
	$concepto = strtoupper($_REQUEST['concepto']);
	$cedula_usu = $_SESSION[$bd_base.'_cedula_usu'];
	$id_movimiento = $_REQUEST['id_movimiento'];
	
	$sql = "UPDATE movimientos SET
			id_movimiento = '$nuevo_id_movimiento', 
			fecha_movimiento = '$fecha_movimiento', 
			fecha_oficio = '$fecha_oficio',
			id_departamento = '$id_departamento',
			nro_oficio = '$nro_oficio',
			id_operacion = '$id_operacion',
			nro_movimiento = '$nro_movimiento',
			estado_mov = '$estado_mov',	
			id_beneficiario = '$id_beneficiario',
			concepto = '$concepto',
			cedula_usu = '$cedula_usu'
			WHERE id_movimiento = $id_movimiento";
		
	$res = mysqli_query($bd,$sql);

	if($res)
		{
		mensaje("exito","MOVIMIENTO MODIFICADO CON EXITO");
		saltar("reg_movimiento_detalle1.php?id_movimiento=$nuevo_id_movimiento",1000);
		}
	else
		{
		mensaje("error","NO SE HA MODIFICADO EL MOVIMIENTO, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
		saltar("lis_movimientos.php",3000);
		}
}
?>
</p></td>
  </tr>
</table>
</body>