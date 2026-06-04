<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
?>

<html>
<head>

<link href="../main/estilo.php" rel="stylesheet" type="text/css" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>
<body>

<?php
	$cedula_usu = $_REQUEST['cedula_usu'];
	$usuario = mysqli_fetch_array(mysqli_query($conf,"SELECT * FROM usuarios WHERE cedula_usu = '$cedula_usu'"));
	$foto = $usuario['foto'];
	$sql = "UPDATE usuarios SET foto = '' WHERE cedula_usu = '$cedula_usu'";
	
	if(mysqli_query($conf,$sql))
		{
		@unlink("../entidad/usuarios/".$foto);
		echo "<script>parent.location.href='../main/index.php'</script>";
		}
	else
		{
		mensaje("NO SE HA PODIDO ELIMINAR LA FOTO!");
		echo "<script>window.location='../mod_usuarios/admin_usu.php?cedula_usu=$cedula_usu'</script>";
		}
?>
</body>
</html>