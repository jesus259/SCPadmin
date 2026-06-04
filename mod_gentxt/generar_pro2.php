<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
?>

<html>
<head>


<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<body>

<table width="100%" height="100%">
<tr>
<td>
<?php

//mostrar_post();
$fecha_emision = $_REQUEST["fecha_emision"];
$contador = $_REQUEST["contador"];
$prov_nro_lote = $_REQUEST["prov_nro_lote"];
$registros = array();
$monto_total = 0;

for($i=1;$i<=$contador;$i++)
{
	if($_REQUEST["id_ben_cuenta".$i]!="")
	{
		$monto = formato_moneda($_REQUEST["monto".$i],"AMERICANO");
		if($monto==0)
		{
			mensaje('error',"ERROR: TODOS LOS MONTOS DEBEN SER MAYORES A CERO!");
			exit;
		}	
		
		$fecha_valor = $_REQUEST["fecha_valor".$i];
		if($fecha_valor<$fecha_emision)
		{
			mensaje('error',"ERROR: NINGUNA FECHA VALOR PUEDE SER ANTERIOR A LA FECHA DE EMISION!");
			exit;
		}	

		$rif_cedula = $_REQUEST["rif_cedula".$i];
		
		$id_ben_cuenta = $_REQUEST["id_ben_cuenta".$i];
		$monto_total += $monto;
		
		//echo "rif_cedula ".$rif_cedula." id_ben_cuenta ".$id_ben_cuenta." monto ".$monto."<br>";
		
		$registros[] = array(
			"rif_cedula" => $rif_cedula,
			"fecha_valor" => $fecha_valor,
			"id_ben_cuenta" => $id_ben_cuenta,
			"monto" => $monto
			);

	}
}

if(count($registros)==0)
	{
	mensaje('error',"ERROR: EL LOTE DE PAGOS NO DEBE ESTAR VACIO!");
	exit;
	}
else
	{
	$_SESSION['fecha_emision'] = $fecha_emision;
	$_SESSION['contador'] = $contador;
	$_SESSION['prov_nro_lote'] = $prov_nro_lote;
	$_SESSION['registros'] = $registros;
	
	/*
	echo "<pre>".var_dump($_SESSION['registros'])."</pre>";
	echo "TOTAL: ".$_SESSION['monto_total'];
	*/	
	saltar("generar_pro3.php",0);
	}

?>
</td>
</tr>
</table>
</body>
</html>
