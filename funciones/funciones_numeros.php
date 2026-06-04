<?php

// FUNCIONES NUMEROS ----------------------------------------------------------------------------------------

function redondear($monto){ 
$retorno = round($monto,2);
return $retorno; 
} 

function moneda($monto, $estilo,$abs="SI"){
$monto2 = $monto;
if($abs=="SI")
	{$monto2 = abs($monto);}
$monto = number_format($monto, 2,',','.');
$monto2 = number_format($monto2, 2,',','.');;

if($estilo == "SI")
	{
	if($monto > "0,00") {$retorno = "<font color='green'><strong>$monto2</strong></font>";}	
	if($monto == "0,00"){$retorno = "<font color='black'><strong>$monto2</strong></font>";}	
	if($monto < "0,00") {$retorno = "<font color='red'><strong>$monto2</strong></font>";}
	}
else{
	$retorno = $monto;
	}
return $retorno;
}

function formato_moneda($monto,$formato){
if($formato=="AMERICANO") //LISTO 1,234.56
	{
	$monto = str_replace('.','',$monto);
	$retorno = str_replace(',','.',$monto);
	}
if($formato=="ITALIANO") // 1.234,56
	{
	$retorno = number_format($monto, 2, ',', '.');
	}
return $retorno;
}

?>
