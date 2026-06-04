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

if(isset($_REQUEST['guardar']))
{
//Informacion Usuario
$id_beneficiario = @$_REQUEST['id_beneficiario'];
$identificador = @$_REQUEST['identificador'];
$rif_cedula = @$_REQUEST['rif_cedula'];
$nro_chequeo = @$_REQUEST['nro_chequeo'];
$nombres = strtoupper($_REQUEST['nombres']);
$telefono1 = @$_REQUEST['telefono1'];
$telefono2 = @$_REQUEST['telefono2'];
$email = strtoupper($_REQUEST['email']);
$direccion = strtoupper($_REQUEST['direccion']);
$tipo = $_REQUEST['tipo'];

$sql = "UPDATE beneficiarios SET
		identificador = '$identificador',
		rif_cedula = '$rif_cedula',
		nro_chequeo = '$nro_chequeo',
		nombres = '$nombres',
		telefono1 = '$telefono1',
		telefono2 = '$telefono2',
		email = '$email',
		direccion = '$direccion',
		tipo = '$tipo'
		WHERE id_beneficiario = $id_beneficiario";

	if(mysqli_query($bd,$sql))
		{
		mensaje("exito","EL BENEFICIARIO SE HA ACTUALIZADO EXITOSAMENTE");
		saltar("lis_ben.php",1000);
		}
	else
		{
		mensaje("error","ERROR AL ACTUALIZAR EL BENEFICIARIO, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
		volver(3000);
		}	
}

?>
</p>
</td>
  </tr>
</table>
</body>
</html>