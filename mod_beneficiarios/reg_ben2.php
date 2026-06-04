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
    <td align="center">
	  <?php

if(isset($_REQUEST['registrar']))
	{
	$tipo = @$_REQUEST['tipo'];
	$identificador = @$_REQUEST['identificador'];
	$rif_cedula	= @$_REQUEST['rif_cedula'];
	$nro_chequeo = @$_REQUEST['nro_chequeo'];
	$sql = mysqli_query($bd,"SELECT * FROM beneficiarios WHERE rif_cedula = '$rif_cedula' AND tipo = '$tipo'");

    if(mysqli_num_rows($sql))
		{
		echo "<script>window.location='mod_ben1.php?rif_cedula=$rif_cedula'</script>";	
    	}
	else
		{
		echo "<script>window.location='reg_ben3.php?identificador=$identificador&rif_cedula=$rif_cedula&nro_chequeo=$nro_chequeo&tipo=$tipo'</script>";	
    	}
	}
?>
</td>
  </tr>
</table>
</body>
</html>