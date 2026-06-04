<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
?>

<html>
<head>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<body>

<table width="100%" height="100%" >
  <tr>
    <td>
	<p align="center">
    <?php

if(isset($_REQUEST['anular']))
	{
	$id_req = $_REQUEST['id_req'];		
	$sql = "UPDATE requisiciones SET estado = 'ANULADA' WHERE id_req = $id_req";
	//echo $sql;
	
	if(mysqli_query($bd,$sql))
		{
		mensaje("exito","ESTA REQUISICION HA SIDO ANULADA");
		saltar("lis_req.php",1000);
		}
	else
		{
		mensaje("error","ERROR AL ANULAR LA REQUISICION, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
		saltar("lis_req.php",3000);
		}	
	}
?>
</p>
</td>
  </tr>
</table>
</body>
</html>