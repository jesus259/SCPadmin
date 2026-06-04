 <?php
include("../login/logueado.php");
include("../funciones/funciones.php");
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
</head>

<body>
<table width="100%" height="100%"  >
  <tr>
    <td>
	<p align="center">
	  <?php
if (isset($_REQUEST['registrar']))
	{
	$nac	= $_REQUEST['nac'];
	$cedula_usu	= $_REQUEST['cedula_usu'];
	$sql	= mysqli_query($conf,"SELECT * FROM usuarios WHERE cedula_usu = '$cedula_usu'");

    if (mysqli_num_rows($sql))
		{
		echo "<script>window.location='admin_usu.php?cedula_usu=$cedula_usu'</script>";
    	}
	else
		{
		echo "<script>window.location='reg_usu3.php?nac=$nac&cedula_usu=$cedula_usu'</script>";
    	}
	}
	?>
	</p>
</td>
  </tr>
</table>
</body>
</html>