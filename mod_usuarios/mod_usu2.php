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
$cedula_usu = @$_REQUEST['cedula_usu'];

if(isset($_REQUEST['modificar']))
	{

	//Informacion Usuario
	$nombre1 = strtoupper($_REQUEST['nombre1']);
	$nombre2 = @strtoupper($_REQUEST['nombre2']);
	$apellido1 = strtoupper($_REQUEST['apellido1']);
	$apellido2 = @strtoupper($_REQUEST['apellido2']);
	$fec_nac = $_REQUEST['fec_nac'];
	$estado_nac = strtoupper($_REQUEST['estado_nac']);
	$ciudad_nac = strtoupper($_REQUEST['ciudad_nac']);
	$sexo = $_REQUEST['sexo'];
	$est_civil = $_REQUEST['est_civil'];
	
	//Informacion de Contacto
	$tel_cel = $_REQUEST['tel_cel'];
	$tel_hab = @$_REQUEST['tel_hab'];
	$email = @strtoupper($_REQUEST['email']);
	
	//Informacion de Habitación
	$urb = strtoupper($_REQUEST['urb']);
	$sector = strtoupper($_REQUEST['sector']);
	$calle = strtoupper($_REQUEST['calle']);
	$casa = strtoupper($_REQUEST['casa']);
	
	//Informacion Usuario
	$clave1 = $_REQUEST['clave1'];
	$clave2 = $_REQUEST['clave2'];
	$tipo = $_REQUEST['tipo'];
	$estado = $_REQUEST['estado'];
	$pregunta = strtoupper($_REQUEST['pregunta']);
	$respuesta = strtoupper($_REQUEST['respuesta']);
	$observaciones = strtoupper($_REQUEST['observaciones']);
	
	$edad = edad($fec_nac);

	if($edad>=18)
		{
	if($clave1 == $clave2)
		{
		$sql = "UPDATE usuarios SET
		nombre1 = '$nombre1',
		nombre2 = '$nombre2',
		apellido1 = '$apellido1',
		apellido2 = '$apellido2',
		fec_nac = '$fec_nac',
		estado_nac = '$estado_nac',
		ciudad_nac = '$ciudad_nac',
		sexo = '$sexo',
		est_civil = '$est_civil',
		tel_cel = '$tel_cel',
		tel_hab = '$tel_hab',
		email = '$email',
		urb = '$urb',
		sector = '$sector',
		calle = '$calle',
		casa = '$casa',
		clave = '$clave1',
		tipo = '$tipo',
		urb = '$urb',
		sector = '$sector',
		calle = '$calle',
		casa = '$casa',
		clave = '$clave1',
		tipo = '$tipo',
		estado = '$estado',
		pregunta = '$pregunta',
		respuesta = '$respuesta',
		observaciones = '$observaciones'
		WHERE cedula_usu = '$cedula_usu'";
				
		if(mysqli_query($conf,$sql))
			{
			mensaje("exito","USUARIO MODIFICADO EXITOSAMENTE");
			saltar("admin_usu.php?cedula_usu=$cedula_usu",2000);
			}
		else
			{
			mensaje("error","EL USUARIO NO PUDO SER MODIFICADO");
			volver(2000);
			}	
		}
	else
		{
		mensaje("error","LAS CLAVES DEBEN SER EXACTAMENTE IGUALES");
		volver(2000);
		}
	}
else
	{
	mensaje("error","EL USUARIO DEBE TENER MAS DE 18 AÑOS DE EDAD");
	volver(2000);
	}
}

?>
</p>
</td>
  </tr>
</table>
</body>
</html>