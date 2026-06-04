<?php
include("../main/conexion.php");
include("../funciones/funciones.php");

$cedula_usu = $_REQUEST['cedula_usu'];
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<title></title>
<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<script type="text/javascript" src="../funciones/funciones.js"></script>
</head>

<body>
<table width="100%" height="100%">
  <tr>
    <td>
    <p align="center">
	<?php
	//Recibo los datos de la imagen
	$imagen_nombre = $_FILES['imagen']['name'];
	$imagen_tipo = $_FILES['imagen']['type'];
	$imagen_tamano = $_FILES['imagen']['size'];
	$array =  explode(".",$imagen_nombre);
	$foto = $cedula_usu.'.'.$array[1];
	$destino = $_SERVER['DOCUMENT_ROOT']."scp/entidad/usuarios/".$foto;
	$destino = "../entidad/usuarios/".$foto;

	//Muevo la imagen desde su ubicacion temporal al directorio definitivo

	if(move_uploaded_file($_FILES['imagen']['tmp_name'], $destino))
		{
		$sql = "UPDATE usuarios SET foto = '$foto' WHERE cedula_usu = '$cedula_usu'";
		$res = mysqli_query($conf,$sql);
		if ($res == 1)
			{ 			
			echo "<script>parent.location.href='../main/index.php'</script>";
			}		
		}
	else
		{
			mensaje("error","<b>ERROR:</b> NO SE HA PODIDO ACTUALIZAR LA FOTO");
		}
?>
	</p>
</td>
  </tr>
</table>
</body>
</html>
