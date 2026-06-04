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
    <td align="center">
	<p>
    <?php
if(isset($_REQUEST['modificar']))
	{
	$id_partida = $_REQUEST['id_partida'];
	
	$act = $_REQUEST['act'];
	$par = $_REQUEST['par'];
	$gen = $_REQUEST['gen'];
	$esp = $_REQUEST['esp'];
	$sub = $_REQUEST['sub'];
	$cod_partida = $act.$par.$gen.$esp.$sub;
	
	$partida = $_REQUEST['partida'];
	$partida = strtoupper(quitar_acentos($partida));
	$sql = "UPDATE partidas SET partida = '$partida', cod_partida = '$cod_partida' WHERE id_partida = $id_partida";
	//echo $sql;
	
	if(mysqli_query($bd,$sql))
		{
		mensaje("exito","PARTIDA MODIFICADA CON EXITO");
		saltar("lis_partidas.php",1000);
		}
	else
		{
		mensaje("error","ERROR AL MODIFICAR LA PARTIDA, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
		saltar("lis_partidas.php",5000);
		}	
	}
?>
</p>
</td>
  </tr>
</table>
</body>
</html>