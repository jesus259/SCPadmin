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

$id_beneficiario = $_REQUEST['id_beneficiario'];
$cod_banco = $_REQUEST['cod_banco'];
$array_ben_banco = array_beneficiario_banco('cod_banco',$cod_banco);
$id_ben_banco = $array_ben_banco['id_ben_banco'];
$tipo_cuenta = $_REQUEST['tipo_cuenta'];
$nro_cuenta = $_REQUEST['nro_cuenta'];

	$sql = "INSERT INTO beneficiarios_cuentas (id_beneficiario, id_ben_banco, tipo_cuenta, nro_cuenta)
			VALUES ($id_beneficiario,$id_ben_banco,'$tipo_cuenta','$nro_cuenta')";
	$res = mysqli_query($bd,$sql);		
	
	if($res)
		{
		mensaje("exito","CUENTA REGISTRADO CON EXITO");
		@$retardo = 1000; 
		}
	else
		{
		mensaje("error","ERROR AL REGISTRAR EL BANCO, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
		@$retardo = 3000; 
		echo $sql;
		}
	saltar("lis_ben_cuentas.php?id_beneficiario=$id_beneficiario",$retardo);
?>
</p></td>
  </tr>
</table>
</body>