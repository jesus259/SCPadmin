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

if(isset($_REQUEST['registrar']))
	{
	$identificador = $_REQUEST['identificador'];
	$rif_cedula = $_REQUEST['rif_cedula'];
	$nro_chequeo = isset($_REQUEST['nro_chequeo']) ? $_REQUEST['nro_chequeo'] : NULL ;
		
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
	// Mostrar el resultado
	//echo $ant;
	//exit ();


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
		 
$sql = "INSERT INTO beneficiarios (identificador, rif_cedula, nro_chequeo, nombres, apellidos, sexo, fecha_nac, lugar_nac, est_civil, telefono1, telefono2, email, direccion, nro_cuenta_bdv,nro_cuenta_bic,tipo,estado,id_cargo,jerarquia,profesion,rango,antiguedad,hijos,contrato)
			VALUES ('$identificador', '$rif_cedula', '$nro_chequeo', '$nombres', '$apellidos', '$sexo', '$fecha_nac', '$lugar_nac', '$est_civil', '$telefono1', '$telefono2', '$email', '$direccion', '$nro_cuenta_bdv', '$nro_cuenta_bic', 'EMPLEADO', '$estado', '$cargo', '$jerarquia', '$prof', '$rango', '$ant', '$hijos', '$contrato')";
	$res = mysqli_query($bd,$sql);		
	
	if($res)
		{
		mensaje("exito","EMPLEADO REGISTRADO CON EXITO");
		saltar("lis_emp.php",1000);
		}
	else
		{
		mensaje("error","ERROR AL REGISTRAR EL EMPLEADO, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
		saltar("lis_emp.php",3000);
		echo $sql;
		}
	}
?>
</p></td>
  </tr>
</table>
</body>