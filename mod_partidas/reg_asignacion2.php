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
	$verifica_sql = "SELECT * FROM movimientos WHERE id_operacion = 1";
	$verifica = mysqli_num_rows(mysqli_query($bd,$verifica_sql));
	set_time_limit(0);
	
	if($verifica == 0)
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
		}
	
		//SE IDENTIFICA EL id_movimiento DE LA ASIGNACION
		
		$movimiento = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM movimientos WHERE id_operacion = 1"));
		$id_movimiento = $movimiento['id_movimiento'];
			
		$sql_par = "SELECT * FROM partidas WHERE NOT id_partida IN (SELECT id_partida FROM movimientos_detalles)";
		$res_par = mysqli_query($bd,$sql_par);
								   
		$cantidad = 1; $exito = 0;

		while($row=mysqli_fetch_array($res_par))
			{
			$id_partida = $_REQUEST["id_partida_".$cantidad];
			$activado = $_REQUEST["activado_".$cantidad];
			$monto = 0;

			if($activado==1)
				{
				$sql_det = "INSERT INTO movimientos_detalles (id_movimiento, id_partida, monto)
							VALUES ('$id_movimiento','$id_partida','$monto')";
				$res_det = mysqli_query($bd,$sql_det);
				$exito++;
				}
			
			$cantidad++;
			}
		mensaje("exito","SE REGISTRARON $exito DE ASIGNACIONES CON EXITO");
	saltar("../mod_movimientos/reg_movimiento_detalle1.php?id_movimiento=$id_movimiento",3000);
	}
?>
</p></td>
  </tr>
</table>
</body>