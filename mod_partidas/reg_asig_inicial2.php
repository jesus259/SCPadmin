<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
?>

<html>
<head>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<body>
<table width="100%" height="100%">
  <tr>
    <td>
<p align="center">
<?php

if(isset($_REQUEST['registrar']))
	{
	set_time_limit(0);
	$verifica_sql = "SELECT * FROM movimientos WHERE id_operacion = 1";
	$verifica = mysqli_num_rows(mysqli_query($bd,$verifica_sql));
	
	if($verifica = 0)
		{// SI NO EXISTE EL MOVIMIENTO DE ASIGNACION, SE CREA
		$fecha_movimiento = sistema('periodo_inicio');
		$fecha_oficio = sistema('periodo_inicio');
		$id_departamento = 1;	
		$nro_oficio = 0001;
		$id_operacion = 1;	
		$nro_movimiento = 0001;
		$id_beneficiario = 1;
		$concepto = "ASIGNACION INICIAL CORRESPONDIENTE AL PERIODO ".sistema('periodo');
		$cedula_usu = $_SESSION[$bd_base.'_cedula_usu'];
			
		$sql_mov = "INSERT INTO movimientos (
					fecha_movimiento,fecha_oficio,id_departamento,nro_oficio,
					id_operacion,nro_movimiento,id_beneficiario,concepto)
					VALUES (
					'$fecha_movimiento','$fecha_oficio','$id_departamento','$nro_oficio',
					'$id_operacion','$nro_movimiento','$id_beneficiario','$concepto')";
				
		$res_mov = mysqli_query($bd,$sql_mov);
		mensaje("exito","ASIGNACION INICIAL REGISTRADA EXITOSAMENTE");
		}
	else{
		mensaje("error","YA EXISTE UNA ASIGNACION INICIAL REGISTRADA");
		}
	}
?>
</p></td>
  </tr>
</table>
</body>