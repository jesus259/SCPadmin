<?php

// FUNCIONES TIMER ----------------------------------------------------------------------------------------------

function timer_inicio(){
	$_SESSION['timer_inicio'] = microtime(true);
}

function timer_fin(){
    $time_fin = microtime(true);
	$time_total = $time_fin - $_SESSION['timer_inicio'];
	echo "<p align='center'><font color='#666666'>Consulta ejecutada en $time_total segundos</font></p>";
}

// FUNCIONES NAVEGACION -------------------------------------------------------------------------------------------

function boton_volver(){
	echo "<input type='button' name='volver' value='VOLVER' onClick='window.history.back()'>";
}

function volver($tiempo){
	echo "<script>setTimeout(\"window.history.back();\",$tiempo)</script>";
}
		
function saltar($url,$tiempo){
	echo "<script>setTimeout(\"window.location='$url'\",$tiempo)</script>";
}

// FUNCIONES SISTEMA --------------------------------------------------------------------------------------

function sistema($campo){
	$periodo = $_SESSION['periodo'];
	if($campo=="periodo")
	{
		$retorno = $periodo;
	}
	else if($campo=="periodo_inicio")
	{
		$retorno = $periodo."-01-01";
	}
	else if($campo=="periodo_cierre")
	{
		$retorno = $periodo."-12-31";		
	}
	else
	{	
		global $conf;
		$row = mysqli_fetch_array(mysqli_query($conf,"SELECT * FROM sistema WHERE 1"));
		$retorno = $row[$campo];
	}
	return $retorno;
}	

// FUNCIONES CONFIGURACION --------------------------------------------------------------------------------------

function configuracion($campo){
	global $bd;
	$fila = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM configuracion WHERE 1"));
	$retorno = $fila[$campo];
	return $retorno;
}


// FUNCIONES MAIN -------------------------------------------------------------------------------------------------

function resaltador($contador){
	$retorno = $contador%2==0 ? $resaltador = ""  : $resaltador = "bgcolor = '#E6E6E6'";
	return $retorno;
	}

// UBICACION MYSQL DUMP
$mysqldump = "mysqldump.exe";


// FUNCION ARRAY DATOS ---------------------------------------------------------------------------------------------
function array_datos($tabla, $campo_busqueda,$valor){
	//$campo de busqueda sera el campo id o campo principal
	global $bd;
	$array = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM $tabla WHERE $campo_busqueda = '$valor'"));
	$retorno = $array;
	return $retorno;
}

function error_mysql($bd){
	$retorno = "<br>ERROR: ".mysqli_errno($bd).": " . mysqli_error($bd);
	return $retorno;
}

// FUNCION RESPALDO BASE DE DATOS ---------------------------------------------------------------------------------------------
function respaldo(){
	set_time_limit(0);

	global $prefijo;
	global $conf;
	global $mysqldump;
	$retorno = "<b>RESPALDO EXITOSO</b><br>";

	$sql ="SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME LIKE '%".$prefijo."%' ORDER BY SCHEMA_NAME DESC";
	$res = mysqli_query($conf,$sql); //Busca todas las tablas mysql
	while($row=mysqli_fetch_array($res))
	{
		$bd = $row[0];
		$ult_inicio = @$_REQUEST['ult_inicio'];
		$directorio = "../entidad/bds/";
		$archivo =  $bd."_".date("Y-m-d-H-i-s").".sql";
		$destino = $directorio.$archivo;
 		exec($mysqldump." -u root $bd > ".$destino);
		
		if(file_exists($destino))
		{
			$retorno .= "<br>$archivo";
		}
	}
	return $retorno; 
}

?>