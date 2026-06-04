<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

$nac = $_REQUEST['nac'];
$cedula_usu = $_REQUEST['cedula_usu'];
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
</head>

<body>
<table width="100%" height="100%"  >
  <tr>
    <td>
<p align="center">
<?php
if(isset($_REQUEST['registrar']))
	{	
	$nac = $_REQUEST['nac'];
	$cedula_usu = $_REQUEST['cedula_usu'];
		
	//Informacion Personal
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
	$clave = $_REQUEST['clave1'];
	$tipo = $_REQUEST['tipo'];
	$estado = $_REQUEST['estado'];
	$pregunta = strtoupper($_REQUEST['pregunta']);
	$respuesta = strtoupper($_REQUEST['respuesta']);
	$observaciones = strtoupper($_REQUEST['observaciones']);
	
	//Informacion de Color
	$color_oscuro = '#800000';
	$color_medio = '#C1C1C1';
	$color_claro = '#e0e0e0';
	
	$edad = edad($fec_nac);

	if($tipo=='ADMINISTRATIVO')
		{
		$jerarquia = '1';
		}
	else
		{
		$jerarquia = '2';
		}
		
	if($edad>=18)
		{	
		$sql = "INSERT INTO usuarios (
				nac,
				cedula_usu,
				nombre1,
				nombre2,
				apellido1,
				apellido2,
				fec_nac,
				estado_nac,
				ciudad_nac,
				sexo,
				est_civil,
				tel_cel,
				tel_hab,
				email,
				urb,
				sector,
				calle,
				casa,
				clave,
				jerarquia,
				tipo,
				estado,
				pregunta,
				respuesta,
				color_oscuro,
				color_medio,
				color_claro,
				observaciones		
				) VALUES (
				'$nac',
				'$cedula_usu',
				'$nombre1',
				'$nombre2',
				'$apellido1',
				'$apellido2',
				'$fec_nac',
				'$estado_nac',
				'$ciudad_nac',
				'$sexo',
				'$est_civil',
				'$tel_cel',
				'$tel_hab',
				'$email',
				'$urb',
				'$sector',
				'$calle',
				'$casa',
				'$clave',
				'$jerarquia',
				'$tipo',
				'$estado',
				'$pregunta',
				'$respuesta',
				'$color_oscuro',
				'$color_medio',
				'$color_claro',
				'$observaciones')";
			
		if(mysqli_query($conf,$sql))
			{
			mensaje("exito","REGISTRO DE USUARIO EXITOSO");
			saltar("lis_usu.php",2000);
			}
		else
			{
			mensaje("error","ERROR AL REGISTRAR USUARIO");
			volver(2000);
			}
		}
	else
		{
		mensaje("error","EL RECAUDADOR SOLO TIENE $edad AÑOS DEBE SER MAYOR DE EDAD");
		volver(2000);
		}
}

?>
</p></td>
  </tr>
</table>
</body>