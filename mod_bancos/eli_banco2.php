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
<table width="100%" height="95%">
  <tr>
    <td><p align="center">
<?php
if(isset($_REQUEST['eliminar']))
	{
	$id_banco = $_REQUEST['id_banco'];
	$sql = "DELETE FROM bancos WHERE id_banco = '$id_banco'";
	$res = mysqli_query($bd,$sql);
		
	if($res)
		{
		mensaje("exito","BANCO ELIMINADO EXITOSAMENTE");
		$retardo = 1000;
		}
	else
		{
		mensaje("error","NO SE HA PODIDO ELIMINAR ESTE BANCO, CONSULTE AL ADMINISTRADOR DEL SISTEMA");
		$retardo = 4000;
		}
	saltar("lis_bancos.php",$retardo);
}
?>

 </td>
  </tr>
</table>
</body>
</html>