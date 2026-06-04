<?php
include("../main/conexion.php");
include("../funciones/funciones.php");
?>

<html>
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>
<link href="../main/estilo.php" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="../funciones/funciones.js"></script>

<body>

<table width="100%" height="95%" >
  <tr>
    <td>
	
	<p align="center">
	<?php

if(isset($_REQUEST['continuar']))
	{	
	$cedula_usu = $_REQUEST['cedula_usu'];

	$sql = "SELECT * FROM usuarios WHERE cedula_usu = $cedula_usu";
	$res = mysqli_query($conf,$sql);
	
	if(mysqli_num_rows($res)==1)
		{
		saltar("rec_clave3.php?cedula_usu=$cedula_usu",0);
		}
	else
		{
		mensaje("error","USUARIO NO EXISTE");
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