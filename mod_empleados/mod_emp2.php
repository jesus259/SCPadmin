<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
?>

<html>
<head>


<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<body>
<table width="100%" height="100%"  >
  <tr>
    <td>
<p align="center">
<?php

if(isset($_REQUEST['modificar']))
	{
	$id_beneficiario = $_REQUEST['id_beneficiario'];
	$identificador = $_REQUEST['identificador'];
	$rif_cedula = $_REQUEST['rif_cedula'];
	$nro_chequeo = $_REQUEST['nro_chequeo'];
	
	//Informacion Personal
	$nombres = strtoupper($_REQUEST['nombres']);
	$apellidos = strtoupper($_REQUEST['apellidos']);
	$sexo = $_REQUEST['sexo'];
	$fecha_nac = $_REQUEST['fecha_nac'];
	$lugar_nac = strtoupper($_REQUEST['lugar_nac']);
	$est_civil = $_REQUEST['est_civil'];
	$cargo = $_REQUEST['cargo'];
	$ant = $_REQUEST['ant'];
	$hijos = $_REQUEST['hijos'];
	$prof = $_REQUEST['prof'];
	$rango = $_REQUEST['rango'];
	$contrato = $_REQUEST['contrato'];
	// Convertir a porcentaje



	$consulta_jerarquia=$conf->query("SELECT * FROM cargos WHERE cargo='$cargo'");$row_jerarquia=$consulta_jerarquia->fetch_assoc();
	$Ncargo=$row_jerarquia['id'];
	$jerarquia=$row_jerarquia['jerarquia'];
	
	//Informacion de Contacto
	$telefono1 = $_REQUEST['telefono1'];
	$telefono2 = $_REQUEST['telefono2'];
	$email = strtoupper($_REQUEST['email']);
	
	//Informacion de Habitacion
	$direccion = strtoupper($_REQUEST['direccion']);
	
	$nro_cuenta_bdv = $_REQUEST['nro_cuenta_bdv'];
	$nro_cuenta_bic = $_REQUEST['nro_cuenta_bic'];
	$estado = $_REQUEST['estado'];
	
	$sql ="UPDATE beneficiarios SET
			identificador = '$identificador',
			rif_cedula = '$rif_cedula',
			nro_chequeo = '$nro_chequeo',
			nombres = '$nombres',
			apellidos =	'$apellidos',
			sexo = '$sexo',
			fecha_nac = '$fecha_nac',
			lugar_nac =	'$lugar_nac',
			est_civil = '$est_civil',
			telefono1 = '$telefono1',
			telefono2 = '$telefono2',
			email = '$email',
			direccion	= '$direccion',
			nro_cuenta_bdv = '$nro_cuenta_bdv',
			nro_cuenta_bic = '$nro_cuenta_bic',
			estado = '$estado',
			id_cargo = '$Ncargo',
			jerarquia = '$jerarquia',
			profesion = '$prof',
			rango= '$rango',
			antiguedad = '$ant',
			hijos = '$hijos',
			contrato = '$contrato'
			WHERE id_beneficiario = '$id_beneficiario'";
	//echo $sql;exit();
		if(mysqli_query($bd,$sql))
			{
			mensaje("exito","MODIFICACION EXITOSA");
			saltar('lis_emp.php',2000);	
			}
		else
			{
			mensaje("error","MODIFICACION NO EXITOSA");
			volver(3000);	
			}
	}
?>
</p></td>
  </tr>
</table>
</body>