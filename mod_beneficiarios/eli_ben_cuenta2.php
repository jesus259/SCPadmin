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
	$id_beneficiario = $_REQUEST['id_beneficiario'];
	$id_ben_cuenta = $_REQUEST['id_ben_cuenta'];
	
	$sql = "DELETE FROM beneficiarios_cuentas WHERE id_ben_cuenta = $id_ben_cuenta";
	$res = mysqli_query($bd,$sql);
		
	if($res)
		{
		mensaje("exito","CUENTA BANCARIA ELIMINADA EXITOSAMENTE");
		@$retardo = 1000;
		}
	else
		{
		mensaje("error","NO SE HA PODIDO ELIMINAR ESTA CUENTA BANCARIA, CONSULTE AL ADMINISTRADOR DEL SISTEMA");
		@$retardo = 3000;
		}
	saltar("lis_ben_cuentas.php?id_beneficiario=$id_beneficiario",$retardo);
}
?>

 </td>
  </tr>
</table>
</body>
</html>