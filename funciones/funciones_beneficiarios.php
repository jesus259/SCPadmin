<?php

function beneficiario($id_beneficiario,$campo)
	{
	global $bd;
	$row = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM beneficiarios WHERE id_beneficiario = $id_beneficiario"));
	if($campo=='rif_cedula')
		{		
		if($row['nro_chequeo']==''){$retorno = $row['identificador']."-".number_format($row['rif_cedula'], 0, '', '.');}
		else{$retorno = $row['identificador']."-".$row['rif_cedula']."-".$row['nro_chequeo'];}
		}
	if($campo=='rif_cedula_xml_islr')
		{		
		$retorno = $row['identificador'].str_pad($row['rif_cedula'].$row['nro_chequeo'], 9, "0", STR_PAD_LEFT);
		}
	if($campo=='nombre'){$retorno = $row['nombres']." ".$row['apellidos'];}
	if($campo=='completo')
		{
		if($row['nro_chequeo']=='')
			{$retorno = $row['identificador']."-".$row['rif_cedula'].", ".$row['nombres']." ".$row['apellidos'];}
		else
			{$retorno = $row['identificador']."-".$row['rif_cedula']."-".$row['nro_chequeo'].", ".$row['nombres']." ".$row['apellidos'];}
		}
	if($campo=='direccion'){$retorno = $row['direccion'];}
	return $retorno;
	}

function opciones_beneficiarios($tipo, $tipos){
global $bd;            
$sql = mysqli_query($bd,"SELECT * FROM beneficiarios WHERE tipo = '$tipo' ORDER BY nombres");
if(mysqli_num_rows($sql)>0)
	{
	echo "<optgroup label='$tipos'>";
	while ($beneficiario=mysqli_fetch_object($sql))
		{
		$rif_cedula = beneficiario($beneficiario->id_beneficiario,'rif_cedula');
		echo "<option value='$beneficiario->id_beneficiario'>$beneficiario->nombres $beneficiario->apellidos ($rif_cedula)</option>";
		}
	echo "</optgroup>";
}
}

function array_beneficiarios($campo_busqueda,$valor)
	{
	//$campo de busqueda sera el campo id o campo principal
	global $bd;
	$array = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM beneficiarios WHERE $campo_busqueda = '$valor'"));
	$retorno = $array;
	return $retorno;
}

function array_beneficiario_banco($campo_busqueda,$valor)
	{
	//$campo de busqueda sera el campo id o campo principal
	global $bd;
	$array = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM beneficiarios_bancos WHERE $campo_busqueda = '$valor'"));
	$retorno = $array;
	return $retorno;
}

function array_beneficiario_cuenta($campo_busqueda,$valor)
	{
	global $bd;
	$array = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM beneficiarios_cuentas WHERE $campo_busqueda = '$valor'"));
	$retorno = $array;
	return $retorno;
}

function formato_nro_cuenta($nro_cuenta){
	if(!empty($nro_cuenta))
		{
		$retorno = substr($nro_cuenta,0,4)."-".substr($nro_cuenta,4,4)."-".substr($nro_cuenta,8,4)."-".substr($nro_cuenta,12,4)."-".substr($nro_cuenta,16,4);
		}
	else{
		$retorno = "";
		}
	return $retorno;
	}
?>