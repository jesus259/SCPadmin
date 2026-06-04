<?php
include("../main/conexion.php");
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
	$identificador = @$_REQUEST['identificador'];
	$rif_cedula	= @$_REQUEST['rif_cedula'];
	$nro_chequeo= @$_REQUEST['nro_chequeo'];
	$sql = "SELECT * FROM beneficiarios WHERE rif_cedula = '$rif_cedula' AND tipo = 'EMPLEADO'";
	$res = mysqli_query($bd,$sql);

    if(mysqli_num_rows($res)>0)
		{
		echo "<script>window.location='mod_emp1.php?rif_cedula=$rif_cedula'</script>";	
    	}
	else
		{
		echo "<script>window.location='reg_emp3.php?identificador=$identificador&rif_cedula=$rif_cedula&nro_chequeo=$nro_chequeo'</script>";	
    	}
	}
?>
	</p>
</td>
  </tr>
</table>
</body>
</html>