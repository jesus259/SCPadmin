<?php

// FUNCIONES TEXTO ----------------------------------------------------------------------------------------

function recortar_texto($campo,$longitud){
	$campo = quitar_acentos($campo);
	if(strlen($campo)>$longitud)
		{
		$campo = substr($campo,0,$longitud);
		$retorno = $campo."...";
		}
	else
		{$retorno = $campo;}
	return $retorno;
	}
	
function quitar_acentos($campo){
	$con_acentos = array('á','é','í','ó','ú','Á','É','Í','Ó','Ú');
	$sin_acentos = array('a','e','i','o','u','A','E','I','O','U');
	$retorno = str_replace($con_acentos, $sin_acentos, $campo);
	return $retorno;
	}

function depurar_texto($campo){
	$simbolos = array('á','é','í','ó','ú','ñ','Á','É','Í','Ó','Ú','Ñ');
	$letras = array('a','e','i','o','u','n','A','E','I','O','U','N');
	$retorno = str_replace($simbolos, $letras, $campo);
	return $retorno;
	}
	
function mayusculas($valor){
	$retorno = strtr($valor, "áéíóúñ", "ÁÉÍÓÚÑ");
	$retorno = strtoupper($retorno);
	return $retorno;
}

function convertir_numeros($valor){
	$retorno = abs($valor);
	$retorno = CifrasEnLetras::convertirEurosEnLetras($retorno);
	$retorno = strtr($retorno, "áéíóú", "ÁÉÍÓÚ");
	$retorno = mayusculas($retorno);
	return $retorno;
}

?>