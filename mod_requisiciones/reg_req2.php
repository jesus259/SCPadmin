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
	$fecha_req = $_REQUEST['fecha_req'];
	$tipo_req = $_REQUEST['tipo_req'];	
	$nro_req = nro_ultima_req($tipo_req)+1;	
	$id_departamento = $_REQUEST['id_departamento'];	
	$concepto = strtoupper($_REQUEST['concepto']);
	
	$sql = "INSERT INTO requisiciones
			(fecha_req, tipo_req, nro_req, id_departamento, concepto, id_beneficiario, estado)
			VALUES
			('$fecha_req','$tipo_req',$nro_req,$id_departamento,'$concepto',1,'EMITIDA')";
							
	if(mysqli_query($bd,$sql))
		{
		$id_req = mysqli_insert_id($bd);
		mensaje("exito","REQUISICION REGISTRADA CON EXITO");
		saltar("reg_req_det1.php?id_req=$id_req",1000);
		}
	else
		{
		mensaje("error","NO SE HA REGISTRADO LA REQUISICION, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
		//echo $sql;
		//saltar("lis_reqes.php",5000);
		}
}
?>
</p></td>
  </tr>
</table>
</body>