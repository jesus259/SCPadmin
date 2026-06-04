<?php

// FUNCIONES REQUISICIONES

function compromisos($id_partida, $fecha_inicio = null, $fecha_cierre = null) {
    global $bd;

    // Base de la consulta
    $sql = "SELECT SUM(rd.precio) AS total
            FROM requisiciones_detalles rd
            INNER JOIN requisiciones r 
                ON rd.id_req = r.id_req
            WHERE rd.id_partida = '$id_partida'
              AND rd.imp_pres = 'SI'";

    // Si se pasan fechas válidas, agregamos el filtro
    if (!empty($fecha_inicio) && !empty($fecha_cierre)) {
        $sql .= " AND r.fecha_req BETWEEN '$fecha_inicio' AND '$fecha_cierre'";
    }

    $res = mysqli_query($bd, $sql);
    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        return $row['total'] ? (float)$row['total'] : 0.0;
    } else {
        return 0.0;
    }
}


function nro_req($id_req)
	{
	global $bd;
	$sql = "SELECT * FROM requisiciones WHERE id_req = $id_req";
	$row = mysqli_fetch_array(mysqli_query($bd,$sql));
	$retorno = str_pad($row['nro_req'],4,"0",STR_PAD_LEFT)."-".sistema('periodo');
	return $retorno;
	}

function nro_ultima_req($tipo_req)
	{
	global $bd;
	$retorno = 0;
	$sql = "SELECT * FROM requisiciones
			WHERE tipo_req = '$tipo_req'
			ORDER BY nro_req DESC LIMIT 0,1";
	//echo $sql;
	$row = @mysqli_fetch_array(mysqli_query($bd,$sql));
	$retorno = $row['nro_req'];
	return $retorno;
	}
	
	
function filas_req($id_req) //CANTIDAD DE REGISTROS ASOCIADOS A UNA REQUISICION
	{
	global $bd;
	$retorno = 0;
	$sql = "SELECT * FROM requisiciones_detalles WHERE id_req = $id_req";
	$retorno = @mysqli_num_rows(mysqli_query($bd,$sql));;
	return $retorno;
	}	
	
// FUNCIONES ORDENES
	
function tipo_orden_req($variable)
	{
	if($variable == "SERVICIO")
		{$retorno = "SERVICIO";}
	if($variable == "MATERIAL")
		{$retorno = "COMPRA";}
	return $retorno;
	}

function nro_orden($id_req)
	{
	global $bd;
	$sql = "SELECT * FROM requisiciones WHERE id_req = $id_req";
	$row = mysqli_fetch_array(mysqli_query($bd,$sql));
	$retorno = str_pad($row['nro_orden'],4,"0",STR_PAD_LEFT)."-".sistema('periodo');
	return $retorno;
	}
	
function nro_ultima_orden($tipo_req)
	{
	global $bd;
	$retorno = 0;
	$sql = "SELECT * FROM requisiciones
			WHERE tipo_req = '$tipo_req'
			AND estado = 'COMPROMETIDA'
			ORDER BY nro_orden DESC LIMIT 0,1";
	//echo $sql;
	$row = @mysqli_fetch_array(mysqli_query($bd,$sql));
	$retorno = $row['nro_orden'];
	return $retorno;
	}

function orden_iva($id_req)
	{
	global $bd;
	$retorno = 0;
	$sql = "SELECT * FROM requisiciones_detalles WHERE id_req = $id_req AND item='IVA'";
	$retorno = @mysqli_num_rows(mysqli_query($bd,$sql));;
	return $retorno;
	}
?>