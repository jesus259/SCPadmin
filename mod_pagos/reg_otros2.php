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
	$fecha = $_REQUEST['fecha'];
	$id_banco = $_REQUEST['id_banco'];
	$tipo = $_REQUEST['tipo'];
	$referencia = $_REQUEST['referencia'];	
	$monto = formato_moneda($_REQUEST['monto'],"AMERICANO");
		
	if($tipo=="TRANSFERENCIA (-)" || $tipo=="CHEQUE (-)" || $tipo=="COMISION")
		{
		$monto = $monto*-1;
		}
				
	$descripcion = strtoupper(trim($_REQUEST['descripcion1']." ".$_REQUEST['descripcion2']));	
	
	if($tipo=="TRANSFERENCIA (+)")	{$estado = "ABONADO";}
	if($tipo=="TRANSFERENCIA (-)")	{$estado = "PAGADO";}
	if($tipo=="CHEQUE (+)")			{$estado = "ABONADO";}
	if($tipo=="CHEQUE (-)")			{$estado = "PAGADO";}
	if($tipo=="COMISION")			{$estado = "DEBITADO";}		
	if($tipo=="INTERES")			{$estado = "ABONADO";}	
	
	if($tipo=="TRANSFERENCIA (+)" || $tipo=="TRANSFERENCIA (-)"){$tipo = "TRANSFERENCIA";}
	if($tipo=="CHEQUE (+)" || $tipo=="CHEQUE (-)")	{$tipo = "CHEQUE";}
	
	$sql = "INSERT INTO pagos (fecha_emision, id_banco, tipo, referencia, monto, descripcion, fecha_cobro, estado) 
			VALUES ('$fecha','$id_banco','$tipo','$referencia','$monto','$descripcion','$fecha','$estado')";
	
	if(mysqli_query($bd,$sql))
		{
		mensaje("exito","REGISTRO DE TRANSACCION EXITOSA");
		@$retardo = 1000;
		}	
	else
		{
		mensaje("error","NO SE HA REGISTRADO LA TRANSACCION, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
		@$retardo = 3000;
		}
	echo "<script>setTimeout(\"opener.location.reload(); close();\",1000)</script>";
}
?>
</p></td>
  </tr>
</table>
</body>