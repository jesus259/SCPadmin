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
<table width="100%" height="95%"  >
  <tr>
    <td><p align="center">
<?php
if(isset($_REQUEST['eliminar']))
	{
	$id_beneficiario = $_REQUEST['id_beneficiario'];

	$sql = "DELETE FROM beneficiarios WHERE id_beneficiario = '$id_beneficiario'";
	$res = mysqli_query($bd,$sql);
		
	if($res)
		{
		mensaje("exito","BENEFICIARIO ELIMINADO EXITOSAMENTE");
		saltar("lis_ben.php",1000);
		}
	else
		{
		mensaje("error","NO SE HA PODIDO ELIMINAR EL BENEFICIARIO");
		volver(3000);
		}

}
?>

 </td>
  </tr>
</table>
</body>
</html>