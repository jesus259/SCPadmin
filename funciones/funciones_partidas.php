<?php

function modificaciones($id_partida,$operacion,$fecha_inicio,$fecha_cierre)
	{
	global $bd;
	$fechas_sql = ""; $operacion_sql = "";
	
	if($fecha_inicio != "" && $fecha_cierre != "")
		{@$fechas_sql = "AND movimientos.fecha_movimiento BETWEEN '$fecha_inicio' AND '$fecha_cierre'";}

	switch($operacion) // ASIGNACION, ASIGNACION TOTAL, MODIFICACION, PAGO, DISPONIBLE
		{
		case 'ASIGNACION': 		@$operacion_sql = "AND operaciones.tipo = 'ASIGNACION'";break;		
		case 'MODIFICACION':	@$operacion_sql = "AND operaciones.tipo = 'MODIFICACION'";break;	
		case 'ASIGNACION TOTAL':@$operacion_sql = "AND operaciones.tipo = 'ASIGNACION' AND operaciones.tipo = 'MODIFICACION'";break;
		case 'PAGO':			@$operacion_sql = "AND operaciones.tipo = 'PAGO' ";break;
		case 'TOTAL':			@$operacion_sql = "";break;		
		}
	
	$sql = "SELECT monto, SUM(monto) as total FROM movimientos_detalles, movimientos, operaciones
			WHERE movimientos_detalles.id_movimiento = movimientos.id_movimiento		
			AND movimientos.id_operacion = operaciones.id_operacion			
			$operacion_sql
			$fechas_sql
			AND movimientos.estado_mov != 'ANULADA'
			AND movimientos_detalles.id_partida = $id_partida
			ORDER BY movimientos_detalles.id_detalle ASC";
	//echo $sql;
	$row = @mysqli_fetch_array(mysqli_query($bd,$sql));
	$retorno = round($row['total'],2);
	return $retorno;
	}	
		
function cod_partida($id_partida)
	{
	global $bd;
	$sql = "SELECT * FROM partidas WHERE id_partida = $id_partida";
	$row = mysqli_fetch_array(mysqli_query($bd,$sql));
	$retorno = $row['cod_partida'];
	//echo $sql;
	return $retorno;
	}

function formato_cod_partida($cod_partida,$forma='completo')
	{
	$sec = sistema('sector');
	$pro = sistema('programa');
	
	if(strlen($cod_partida)==11)
		{	
		$act = substr($cod_partida,0,2);	
		$par = substr($cod_partida,2,3);
		$gen = substr($cod_partida,5,2);
		$esp = substr($cod_partida,7,2);		
		$sub = substr($cod_partida,9,2);
		}
	if(strlen($cod_partida)==9)
		{	
		$par = substr($cod_partida,0,3);
		$gen = substr($cod_partida,3,2);
		$esp = substr($cod_partida,5,2);		
		$sub = substr($cod_partida,7,2);
		}

	switch($forma)
		{
		case 'sec':			{$retorno = $sec;} break;
		case 'pro':			{$retorno = $pro;} break;
		case 'act':			{$retorno = $act;} break;
		case 'par':			{$retorno = $par;} break;
		case 'gen':			{$retorno = $gen;} break;
		case 'esp':			{$retorno = $esp;} break;
		case 'sub':			{$retorno = $sub;} break;
		case 'partida':		{$retorno = $par.".".$gen.".".$esp.".".$sub;} break;
		case 'actividad':	{$retorno = $act.".".$par.".".$gen.".".$esp.".".$sub;} break;
		case 'completo':	{$retorno = $sec.".".$pro.".".$act.".".$par.".".$gen.".".$esp.".".$sub;} break;
		}		
	return $retorno;
	}

function partida($id_partida)
	{
	global $bd;
	$sql = "SELECT * FROM partidas WHERE id_partida = $id_partida";
	$row = mysqli_fetch_array(mysqli_query($bd,$sql));
	$retorno = $row['partida'];
	//echo $sql;
	return $retorno;
	}

function id_partida($cod_partida)
	{
	global $bd;
	$sql = "SELECT * FROM partidas WHERE cod_partida = $cod_partida";
	$row = mysqli_fetch_array(mysqli_query($bd,$sql));
	$retorno = $row['id_partida'];
	//echo $sql;
	return $retorno;
	}

?>
