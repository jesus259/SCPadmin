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
	$fecha_movimiento = $_REQUEST['fecha_movimiento'];
	$fecha_oficio = $_REQUEST['fecha_oficio'];
	$id_departamento = $_REQUEST['id_departamento'];	
	$nro_oficio = str_pad($_REQUEST['nro_oficio'],4,"0",STR_PAD_LEFT);
	$id_operacion = $_REQUEST['id_operacion'];	
	$nro_movimiento = nro_ultimo_movimiento($id_operacion)+1;
	$id_beneficiario = $_REQUEST['id_beneficiario'];
	$concepto = strtoupper($_REQUEST['concepto']);
	$cedula_usu = $_SESSION[$bd_base.'_cedula_usu'];
		//echo $nro_movimiento;exit();
$sql = "INSERT INTO movimientos
		(fecha_movimiento, fecha_oficio, id_departamento, nro_oficio, id_operacion, nro_movimiento, id_beneficiario, concepto, cedula_usu)
		VALUES
		('$fecha_movimiento','$fecha_oficio','$id_departamento','$nro_oficio','$id_operacion','$nro_movimiento','$id_beneficiario','$concepto','$cedula_usu')";
		
	if(mysqli_query($bd,$sql))
		{
		$id_movimiento = mysqli_insert_id($bd);
		mensaje("exito","TIPO DE MOVIMIENTO REGISTRADO CON EXITO");
		saltar("reg_movimiento_detalle1.php?id_movimiento=$id_movimiento",1000);
		}
	else
		{
		mensaje("error","NO SE HA REGISTRADO EL TIPO DE MOVIMIENTO, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
		saltar("lis_movimientos.php",10000);
		}
		
}
?>
</p></td>
  </tr>
</table>
</body>