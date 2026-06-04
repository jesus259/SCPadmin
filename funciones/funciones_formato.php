<?php

// FUNCIONES NUMEROS ----------------------------------------------------------------------------------------



function formato_telefono($telefono){
	$retorno = "";
	if(!empty($telefono))
		{$retorno = substr($telefono,0,4)."-".substr($telefono,4,3).".".substr($telefono,7,2).".".substr($telefono,9,2);}
	return $retorno;
}

?>
