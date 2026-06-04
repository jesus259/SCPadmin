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
if(isset($_POST['eliminar']))
{
$id_operacion = @$_REQUEST['id_operacion'];
$cantidad  = mysqli_num_rows(mysqli_query($bd,"SELECT id_operacion FROM movimientos WHERE id_operacion = '$id_operacion'"));

if($cantidad > 0)
	{
	mensaje("error","NO SE HA PODIDO ELIMINAR EL TIPO DE OPERACION PORQUE EXISTEN $cantidad OPERACIONES REGISTRADAS CON ESTE TIPO");
	}
else{
	$sql = "DELETE FROM operaciones WHERE id_operacion = '$id_operacion'";
	if(mysqli_query($bd,$sql))
		{
		mensaje("exito","TIPO DE OPERACION ELIMINADO CON EXITO");
		saltar("lis_operaciones.php",2000);
		}
	else
		{
		mensaje("error","NO SE HA ELIMINADO EL TIPO DE OPERACION, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
		}
	}
}
?>
</p>
</td>
  </tr>
</table>
</body>
</html>