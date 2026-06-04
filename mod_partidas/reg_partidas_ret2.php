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
<p align="center">
<?php

if(isset($_REQUEST['cargar']))
	{
	$cod_actividad = $_REQUEST['cod_actividad'];
	
	/* FUNCION CARGA PARTIDAS ---------------------------------------- */
	
	function carga_partida_retencion($cod_actividad,$cod_partida,$partida,$tipo,$por_retencion)
		{
		global $bd;
		$nuevo_cod_partida = $cod_actividad.$cod_partida;
		$sql = "SELECT * FROM partidas WHERE cod_partida = '".$nuevo_cod_partida."'";		
		$res = mysqli_query($bd,$sql);
		
		if(mysqli_num_rows($res)>0)
			{
			mensaje("error","YA LA PARTIDA $partida EXISTE");
			}
		else{
			//CARGA EN PARTIDA			
			$sql_insert = "INSERT INTO partidas (cod_partida,partida,tipo,por_retencion)
						   VALUES ('".$nuevo_cod_partida."','".$partida."','".$tipo."','".$por_retencion."')";
			//echo $sql_insert;
			if(mysqli_query($bd,$sql_insert))
				{
				mensaje("exito","PARTIDA $partida CARGADA EXITOSAMENTE");
				}
			}
		}
	/* --------------------------------------------------------------- */	
		
	carga_partida_retencion($cod_actividad,'301010100','IMPUESTO SOBRE LA RENTA A PERSONAS JURIDICAS','RETENCION','2.00');
	carga_partida_retencion($cod_actividad,'301010200','IMPUESTO SOBRE LA RENTA A PERSONAS NATURALES','RETENCION','3.00');
	carga_partida_retencion($cod_actividad,'301020322','RETENCION DE IVA','RETENCION','75.00');
	carga_partida_retencion($cod_actividad,'301033300','ESTAMPILLAS FISCALES','RETENCION','1.00');
	carga_partida_retencion($cod_actividad,'301040000','IMPUESTOS MUNICIPALES','RETENCION','1.00');
	}

?>
</p></td>
  </tr>
</table>
</body>