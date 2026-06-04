
<?php
function parametro($id_movimiento)
	{
	global $bd;
	$sql = "SELECT * FROM movimientos, operaciones
			WHERE movimientos.id_operacion = operaciones.id_operacion
			AND movimientos.id_movimiento = $id_movimiento
			ORDER BY id_movimiento ASC";
	$row = mysqli_fetch_array( mysqli_query($bd,$sql));
	$retorno = $row['parametro'];
	return $retorno;
	}

function nro_movimiento($id_movimiento)
	{
	global $bd;
	$sql = "SELECT * FROM movimientos WHERE movimientos.id_movimiento = $id_movimiento";
	$row = mysqli_fetch_array(mysqli_query($bd,$sql));
	$retorno = str_pad($row['nro_movimiento'],4,"0",STR_PAD_LEFT)."-".sistema('periodo');
	return $retorno;
	}
	
function nro_ultimo_movimiento($id_operacion)
	{
	global $bd;
	$retorno = 0;
	$sql = "SELECT * FROM movimientos
			WHERE id_operacion = $id_operacion
			ORDER BY nro_movimiento DESC LIMIT 0,1";
	//echo $sql;
	$row = @mysqli_fetch_array(mysqli_query($bd,$sql));
	$retorno = $row['nro_movimiento'];
	return $retorno;
	}

function estado_mov($id_movimiento)
	{
	global $bd;
	$sql = "SELECT estado_mov FROM movimientos WHERE movimientos.id_movimiento = $id_movimiento";
	$row = mysqli_fetch_array(mysqli_query($bd,$sql));
	$retorno = $row['estado_mov'];
	return $retorno;
	}

function total_movimiento($id_movimiento)
{
	global $bd;
	$total_movimiento=0;
	$total_movimiento_noabs=0;
	$total_transito=0;
	$total_pagado=0;
	$total_pagos=0;
	$total_deuda=0;
	$estado="";

 	if(estado_mov($id_movimiento) == "ANULADA")
	{
		$estado = "<font color='red'><b>ANULADA</b></font>";

		$retorno = array("total_movimiento" => $total_movimiento,
			 "total_movimiento_noabs" => $total_movimiento_noabs,
			 "total_transito" => $total_transito,
			 "total_pagado" => $total_pagado,
			 "total_pagos" => $total_pagos,
			 "total_deuda" => $total_deuda,
			 "estado" => $estado);		
	}
	else
	{		
		// TOTAL MOVIMIENTO;	
		$sql = "SELECT SUM(monto) as total FROM movimientos_detalles
				WHERE id_movimiento = $id_movimiento ORDER BY id_movimiento ASC";
				
		$row = @mysqli_fetch_array(mysqli_query($bd,$sql));
		if($row['total']!=NULL)
			{
				$total_movimiento = abs($row['total']);
				$total_movimiento_noabs = $row['total'];
			}
		
		// PAGOS MOVIMIENTO;	
		$sql = "SELECT * FROM pagos, pagos_mov, movimientos
				WHERE pagos.id_pago = pagos_mov.id_pago
				AND pagos_mov.id_movimiento =  movimientos.id_movimiento
				AND movimientos.id_movimiento = $id_movimiento
				ORDER BY pagos.id_pago ASC";
				
		$res = mysqli_query($bd,$sql);			
		while(@$row=mysqli_fetch_array($res)){
			@$monto = abs($row['monto']);
			if($row['estado']=='TRANSITO'){$total_transito += $monto ;} // SUMATORIA TRANSITO
			if($row['estado']=='PAGADO' || $row['estado']=='ABONADO'){$total_pagado += $monto;} // SUMATORIA PAGADO
			$total_pagos += $monto;
			}
			
		$total_movimiento = round($total_movimiento,2);
		$total_transito = round($total_transito,2);
		$total_pagado = round($total_pagado,2);
		$total_pagos = round($total_pagos,2);		
		$total_deuda = round($total_movimiento-$total_pagos,2);
		$resta_movimiento_pagado = round($total_movimiento-$total_pagado,2);
					
		// ESTADO MOVIMIENTO
		
		$operacion_movimiento = operacion_movimiento($id_movimiento);
		
		if($operacion_movimiento == "TRASLADO DE PARTIDA (-)" || $operacion_movimiento == "TRASLADO DE PARTIDA (+)")
			{
			$estado = "<font color='green'><b>TRASLADO</b></font>";
			}
		else{
			$estado = "<font color='blue'><b>VERIFICAR</b></font>";
			
			if($total_movimiento!=0)
				{
				if($total_movimiento==$total_deuda && $total_transito==0 && $total_pagado==0)
					{$estado = "<font color='red'><b>POR PAGAR</b></font>";}
		
				if($total_movimiento==$total_transito && $total_deuda==0 && $total_pagado==0)
				{$estado = "<font color='orange'><b>TRANSITO</b></font>";}
					
				if($resta_movimiento_pagado==0 && $total_deuda==0 && $total_transito==0)
					{$estado = "<font color='green'><b>PAGADO</b></font>";}
				}	
			}
		
		// RETORNO
		$retorno = array("total_movimiento" => $total_movimiento,
						 "total_movimiento_noabs" => $total_movimiento_noabs,
						 "total_transito" => $total_transito,
						 "total_pagado" => $total_pagado,
						 "total_pagos" => $total_pagos,
						 "total_deuda" => $total_deuda,
						 "estado" => $estado);
	}

return $retorno;
}

function operacion_movimiento($id_movimiento) //RECIBE id_movimiento DEVUELVE operacion
	{
	global $bd;
	$sql = "SELECT * FROM movimientos, operaciones
			WHERE movimientos.id_operacion = operaciones.id_operacion
			AND movimientos.id_movimiento = $id_movimiento";		
	$row = mysqli_fetch_array(mysqli_query($bd,$sql));
	$retorno = $row['operacion'];
	return $retorno;
	}

function operacion($id_operacion) //RECIBE id_operacion DEVUELVE operacion
	{
	global $bd;
	$row = mysqli_fetch_array(mysqli_query($bd,"SELECT operacion FROM operaciones WHERE id_operacion = $id_operacion"));
	$retorno = $row['operacion'];
	return $retorno;
	}
	
function op($id_operacion) //RECIBE id_operacion DEVUELVE op
	{
	global $bd;
	$row = mysqli_fetch_array(mysqli_query($bd,"SELECT op FROM operaciones WHERE id_operacion = $id_operacion"));
	$retorno = $row['op'];
	return $retorno;
	}
	
	
function select_operacion() //GENERA UN SELECT DE operaciones
	{
	global $bd;
	$sql = mysqli_query($bd,"SELECT * FROM operaciones ORDER BY operacion");
	echo "<SELECT name='id_operacion' required>";
	echo "<option value='' selected>SELECIONE UN TIPO DE MOVIMIENTO...</option>";
	while ($operacion=mysqli_fetch_object($sql))
		{
		if($operacion->operacion!="ASIGNACION")
			{echo "<option value='$operacion->id_operacion'>$operacion->operacion</option>";}
		}
	echo "</SELECT>";
	}


function opciones_operacion() //GENERA OPCIONES DE UN SELECT DE operaciones
	{
	global $bd;            
	$sql = mysqli_query($bd,"SELECT * FROM operaciones ORDER BY operacion");
	while ($operacion=mysqli_fetch_object($sql))
		{
		if($operacion->operacion!="ASIGNACION")
			{echo "<option value='$operacion->id_operacion'>$operacion->operacion</option>";}
		}
	}	

?>