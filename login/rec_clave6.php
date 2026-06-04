<?php
include("../main/conexion.php");
include("../funciones/funciones.php");
?>

<html>
<head>

<link href="../main/estilo.php" rel="stylesheet" type="text/css" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>

<body>

<table width="100%" height="95%" >
  <tr>
    <td><p align="center">
      <?php

$cedula_usu = $_REQUEST['cedula_usu'];
$clave1 = $_REQUEST['clave1'];
$clave2 = $_REQUEST['clave2'];

if(isset($_REQUEST['enviar']))
	{
	if($clave1 == $clave2)
		{
		$clave = $clave1;
		$pregunta = $_REQUEST['pregunta'];
		$respuesta = $_REQUEST['respuesta'];

		$sql = "UPDATE usuarios SET clave = '$clave', pregunta = '$pregunta', respuesta = '$respuesta' WHERE cedula_usu = '$cedula_usu'";
		$actualizar = mysqli_query($conf,$sql);

		if ($actualizar == 1)
			{	
			mensaje("exito","USUARIO RECUPERADO EXITOSAMENTE");
			saltar("login.php",2000);
			}	
		else
			{
			mensaje("error","EL USUARIO NO SE HA PODIDO RECUPERAR");
			saltar("rec_clave1.php",2000);
			}
		}
	else
		{
		mensaje("error","ERROR: LAS CLAVES NO COINCIDEN ENTRE SI");
		saltar("rec_clave5.php?cedula_usu=$cedula_usu",2000);
		}
	}
?>
    </p></td>
  </tr>
</table>
</body>
</html