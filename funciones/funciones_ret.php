<?php

function nro_comp($id_movimiento,$partida)
	{
	//RETENCION DE IVA
	//IMPUESTO SOBRE LA RENTA
	//ESTAMPILLAS FISCALES
	
	global $bd;
	$contador = 1;
	$sql = 	"SELECT * FROM  movimientos, movimientos_detalles, partidas
			WHERE movimientos.id_movimiento = movimientos_detalles.id_movimiento
			AND movimientos_detalles.id_partida = partidas.id_partida
			AND partidas.partida LIKE '%$partida%' ORDER BY movimientos.nro_movimiento";
			
	$res = mysqli_query($bd,$sql);		
 	while(@$row=mysqli_fetch_array($res))
		{
		if($row['id_movimiento']==$id_movimiento){
			
			$retorno = date('Ym',strtotime($row["fecha_movimiento"])).str_pad($contador,8,"0",STR_PAD_LEFT);
			}
		$contador++;
		}
	return $retorno;
}
?>
