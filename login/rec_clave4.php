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
<table width="100%" height="95%"   >
  <tr>
    <td>

<?php

if(isset($_REQUEST['continuar']))
		{
		$cedula_usu = $_REQUEST['cedula_usu'];
		$respuesta1 = $_REQUEST['respuesta1'];
		$respuesta2 = $_REQUEST['respuesta2'];

		if($respuesta1 == $respuesta2)
			{
			mensaje("exito","LA RESPUESTA ES CORRECTA");
			saltar("rec_clave5.php?cedula_usu=$cedula_usu",2000);
			}
		else
			{
			mensaje("error","LA RESPUESTA ES INCORRECTA");
			volver(2000);
			}
		}
?>
 </td>
  </tr>
</table>
</body>
</html>