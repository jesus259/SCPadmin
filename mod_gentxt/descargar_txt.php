<?php
include("../login/logueado.php");

$archivo = $_REQUEST["archivo"];
$fecha_emision = $_REQUEST["fecha_emision"];
if(isset($_REQUEST["prov_nro_lote"]))
{
	$prov_nro_neg = $_REQUEST["prov_nro_neg"];
	$prov_nro_lote = $_REQUEST["prov_nro_lote"];
	mysqli_query($bd,"UPDATE `bancos` SET `prov_nro_lote` = $prov_nro_lote WHERE `bancos`.`prov_nro_neg` = $prov_nro_neg");
}



$txt = $archivo."_".$fecha_emision.".txt";

header("Content-Description: File Transfer"); 
header("Content-Type: application/force-download"); 
header("Pragma: public");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Cache-Control: private",false);
header("Content-Disposition: attachment; filename=\"$txt\";" );
header("Content-Transfer-Encoding: binary");

echo $_REQUEST["txt"];
?>