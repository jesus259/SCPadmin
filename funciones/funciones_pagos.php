<?php

function cant_pagos_banco($id_banco)
	{
	global $bd;
	$sql = "SELECT * FROM pagos	WHERE pagos.id_banco = $id_banco";
	$retorno = @mysqli_num_rows(mysqli_query($bd,$sql));
	return $retorno;
	}
	
function estado_pago($estado)
	{
	switch($estado)	
		{	
		case 'ANULADO':			$color = 'red';		break;
		case 'REVERSADO':		$color = 'red';		break;	
		case 'TRANSITO':		$color = 'orange';	break;
		case 'PAGADO':			$color = 'green';	break;
		case 'DEBITADO':		$color = 'green';	break;		
		case 'ABONADO':			$color = 'green';	break;
		case 'SALDO INICIAL':	$color = 'blue';	break;
		}
		
	$retorno = "<font color='$color'><strong>$estado</strong></font>";	
	return $retorno;
	}
	
function nro_pago($id_pago)
	{
	global $bd;
	$sql = "SELECT * FROM pagos, pagos_mov, movimientos
			WHERE pagos.id_pago = pagos_mov.id_pago
			AND pagos_mov.id_movimiento = movimientos.id_movimiento
			AND pagos.id_pago = $id_pago";
	$row = mysqli_fetch_array(mysqli_query($bd,$sql));
	$retorno = "Nro. ".str_repeat("0",(4-strlen($id_pago))).$id_pago."-".sistema('periodo'); 
	return $retorno;
	}

function totales_banco($id_banco)
	{
	global $bd;
	//Ingresos
	$saldo_inicial=0;
	$abonado=0;
	$ingresos=0;
	//Transito
	$transito=0;
	//Egresos		
	$pagado=0;	
	$debitado=0;
	$reversado=0;
	$anulado=0;	
	$egresos=0;
	//Disponibilidad
	$enbanco=0; // SALDO INICIAL +  ABONADO + PAGADO + DEBITADO;	
	$disponible=0; // SALDO INICIAL +  ABONADO + PAGADO + DEBITADO + TRANSITO;	
	
	//PAGOS
	$sql = "SELECT * FROM pagos WHERE pagos.id_banco = $id_banco";
	$res = mysqli_query($bd,$sql);			
	
	while(@$row=mysqli_fetch_array($res)){
	$monto = $row['monto'];
		if($row['estado']=='SALDO INICIAL')	{$saldo_inicial+=$monto;}
		if($row['estado']=='ABONADO')		{$abonado+=$monto;}	
		if($row['estado']=='TRANSITO')		{$transito+=$monto;}
		if($row['estado']=='PAGADO')		{$pagado+=$monto;}					
		if($row['estado']=='DEBITADO')		{$debitado+=$monto;}		
		if($row['estado']=='REVERSADO')		{$reversado+=$monto;}
		if($row['estado']=='ANULADO')		{$anulado+=$monto;}	
		}
		
	$ingresos += $abonado;
	$egresos += $pagado + $debitado + $reversado;
	
	$enbanco += $saldo_inicial + $ingresos + $egresos;
	$disponible += $enbanco + $transito;

	$retorno = array("saldo_inicial" => $saldo_inicial,
					 "abonado"	=> $abonado,					 
					 "ingresos"	=> $ingresos,
					 "transito"	=> $transito,
					 "pagado"	=> $pagado,	
					 "debitado" => $debitado,
					 "reversado" => $reversado,
					 "egresos" => $egresos,
					 "anulado" => $anulado,	 
					 "enbanco" => $enbanco,
					 "disponible" => $disponible
					 );
	return $retorno;
	}
		
function select_estado_pago($id_pago)
	{
	global $bd;
	$sql = "SELECT * FROM pagos WHERE id_pago = $id_pago";
	$row = mysqli_fetch_array(mysqli_query($bd,$sql));
	$tipo = $row['tipo'];
	$estado_actual = $row['estado'];
	echo "<SELECT name='estado' id='estado'>";
	echo "<option value='$estado_actual'>$estado_actual</option>";
	echo "<option disabled>──────────</option>";
		switch($tipo)
			{
			//-----------------------------------------------------------------------------------------------
			case 'SALDO INICIAL':
			echo "<option value='SALDO INICIAL'>SALDO INICIAL</option>";		
			break;	
				
			//-----------------------------------------------------------------------------------------------
			case 'TRANSFERENCIA': 
			//PAGO RECIBIDO
			if($row['monto']>0) 
				{
				echo "<option value='ABONADO'>ABONADO</option>";
				}
			//PAGO ENVIADO /DEBITADO 
			else 
				{
				echo "<option value='TRANSITO'>TRANSITO</option>";
				echo "<option value='PAGADO'>PAGADO</option>";
				echo "<option value='REVERSADO'>REVERSADO</option>";
				}
			break;
			//-----------------------------------------------------------------------------------------------
			case 'CHEQUE':  
			//PAGO RECIBIDO
			if($row['monto']>0) 
				{
				echo "<option value='ABONADO'>ABONADO</option>";
				echo "<option value='ANULADO'>ANULADO</option>";
				}
			//PAGO ENVIADO /DEBITADO 
			else 
				{
				echo "<option value='TRANSITO'>TRANSITO</option>";
				echo "<option value='PAGADO'>PAGADO</option>";
				echo "<option value='ANULADO'>ANULADO</option>";
				}
			break;
			
			//-----------------------------------------------------------------------------------------------
			case 'COMISION':
			//PAGO RECIBIDO
			if($row['monto']>0) 
				{
				}
			//PAGO ENVIADO /DEBITADO 
			else 
				{
				echo "<option value='DEBITADO'>DEBITADO</option>";
				}
			break;

			//-----------------------------------------------------------------------------------------------
			case 'INTERES':
			//PAGO RECIBIDO
			if($row['monto']>0) 
				{
				echo "<option value='ABONADO'>ABONADO</option>";
				}
			//PAGO ENVIADO /DEBITADO 
			else 
				{
				}
			break;

			}	

		echo "</SELECT>";	
	}
	
function fecha_cheque($campo,$parametro){
	$campo = strtotime($campo);
	$fecha_d = date('d',$campo);
	$fecha_d2 = array('Domingo','Lunes','Martes','Miercoles','Jueves','Viernes','Sabado');
	$fecha_d3 = $fecha_d2[date('w',$campo)];
	$fecha_m = array('Diciembre','Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre');
	$fecha_m2 = $fecha_m[date('n',$campo)-1];
	$fecha_a = date('Y',$campo);
	$retorno = $fecha_d3.", ".$fecha_d." de ".$fecha_m2."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$fecha_a;
	if($parametro=='dia')
	{$retorno = $fecha_d3.", ".$fecha_d." de ".$fecha_m2;}
	if($parametro=='anio')
	{$retorno = $fecha_a;}
	return strtoupper($retorno);
}

function pago_tiene_mov($id_pago){
	global $bd;
	$id_movimiento = 0;
	$sql = "SELECT id_movimiento FROM pagos_mov WHERE id_pago = $id_pago";
	$res = mysqli_query($bd,$sql);
	if(mysqli_num_rows($res)>0)
		{
		$pago_mov = mysqli_fetch_array($res);
		$id_movimiento = $pago_mov["id_movimiento"];	
		}

	return $id_movimiento;
}

function tipo_pago_abreviado($tipo_pago)
	{
	switch($tipo_pago)	
		{	
		case 'SALDO INICIAL':	$retorno = 'S/I';	break;
		case 'TRANSFERENCIA':	$retorno = 'TRF';	break;	
		case 'CHEQUE':			$retorno = 'CH';	break;
		case 'COMISION':		$retorno = 'COM';	break;
		case 'INTERES':			$retorno = 'INT';	break;		
		}
	return $retorno;
	}

?>
