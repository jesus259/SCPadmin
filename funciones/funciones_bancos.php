<?php

function bancos($id_banco,$campo)
	{
	global $bd;
	$row = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM bancos WHERE id_banco = $id_banco"));
	$retorno = $row[$campo];
	return $retorno;
	}

function datos_banco($campo_busqueda,$valor)
	{
	//$campo de busqueda sera el campo id o campo principal
	global $bd;
	$array = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM bancos WHERE $campo_busqueda = '$valor'"));
	$retorno = $array;
	return $retorno;
	}

?>