<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
</head>

<body>
<table width="100%" height="100%">
  <tr>
    <td><p align="center">
<?php
if(isset($_REQUEST['eliminar']))
	{
	$cedula_usu = $_REQUEST['cedula_usu'];

	$sql = "DELETE FROM usuarios WHERE cedula_usu = '$cedula_usu'";
	$res = mysqli_query($conf,$sql);
		
	if($res)
		{
		mensaje("exito","USUARIO ELIMINADO EXITOSAMENTE");
		}
	else
		{
		mensaje("error","NO SE HA PODIDO ELIMINAR EL USUARIO");
		}
saltar("lis_usu.php",2000);
}
?>
 </td>
  </tr>
</table>
</body>
</html>