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

if(isset($_REQUEST['registrar']))
	{
	//Informacion Usuario
	$identificador = @$_REQUEST['identificador'];
	$rif_cedula = @$_REQUEST['rif_cedula'];
	$nro_chequeo = @$_REQUEST['nro_chequeo'];
	$nombres = strtoupper($_REQUEST['nombres']);
	$telefono1 = @$_REQUEST['telefono1'];
	$telefono2 = @$_REQUEST['telefono2'];
	$email = strtoupper($_REQUEST['email']);
	$tipo = $_REQUEST['tipo'];
	$direccion = strtoupper($_REQUEST['direccion']);
	
	$sql = "INSERT INTO beneficiarios
			(identificador, rif_cedula, nro_chequeo, nombres, telefono1,telefono2, email, tipo, direccion)
			VALUES 
			('$identificador','$rif_cedula','$nro_chequeo','$nombres','$telefono1','$telefono2','$email','$tipo','$direccion')";
	$res = mysqli_query($bd,$sql);		
		
	if($res)
		{
		mensaje("exito","BENEFICIARIO REGISTRADO CON EXITO");
		saltar("lis_ben.php",1000);
		}
	else
		{
		mensaje("error","ERROR AL REGISTRAR EL BENEFICIARIO, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
		volver(3000);
		}
	}
?>
</p></td>
  </tr>
</table>
</body>