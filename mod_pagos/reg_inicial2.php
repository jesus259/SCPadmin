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
    <td align="center">
<?php

if(isset($_REQUEST['registrar']))
	{
	$id_banco = $_REQUEST['id_banco'];
	$fecha = $_REQUEST['fecha'];
	$monto = formato_moneda($_REQUEST['monto'],"AMERICANO");
	
	$sql = "INSERT INTO pagos (id_banco, tipo, monto, referencia, estado, fecha_emision, fecha_cobro) 
			VALUES ('$id_banco','SALDO INICIAL','$monto','SALDO INICIAL','SALDO INICIAL','$fecha','$fecha')";
	
	if(mysqli_query($bd,$sql))
		{
		mensaje("exito","SALDO INICIAL REGISTRADO CON EXITO");
		saltar("lis_pagos.php?id_banco=$id_banco",1000);
		}	
	else
		{
		mensaje("error","ERROR AL REGISTRAR EL SALDO INICIAL, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
		saltar("lis_pagos.php?id_banco=$id_banco",3000);
		//echo $sql;
		}

}
?>
</td>
  </tr>
</table>
</body>