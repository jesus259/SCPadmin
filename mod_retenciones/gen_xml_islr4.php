<?php
$nombre_archivo = $_REQUEST["nombre_archivo"];
$extension_archivo = ".xml";
$archivo = $nombre_archivo.$extension_archivo;

header("Content-Description: File Transfer"); 
header("Content-Type: application/force-download"); 
header("Pragma: public");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Cache-Control: private",false);
header("Content-Disposition: attachment; filename=\"$archivo\";" );
header("Content-Transfer-Encoding: binary");

echo $_REQUEST["xml"];
?>