<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
?>

<html>
<head>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<body>
<table width="100%" height="100%">
  <tr>
    <td align="center">
	<?php
	$cedula_usu = $_SESSION[$bd_base.'_cedula_usu'];
	$fuente_tipo = "Tahoma";
	$fuente_tamanio = 10;
	$color_claro = 	"#e0e0e0";
	$color_medio = 	"#c1c1c1";
	$color_oscuro = "#1f1f1f";

	$sql = "UPDATE usuarios SET
			fuente_tipo = '$fuente_tipo',
			fuente_tamanio = '$fuente_tamanio',
			color_oscuro = '$color_oscuro',
			color_claro = '$color_claro',
			color_medio = '$color_medio'
			WHERE cedula_usu = '$cedula_usu'";	

	if (mysqli_query($conf,$sql))
		{
		$_SESSION[$bd_base.'_fuente_tipo'] = $fuente_tipo;
		$_SESSION[$bd_base.'_fuente_tamanio'] = $fuente_tamanio;
		$_SESSION[$bd_base.'_color_claro'] = $color_claro;
		$_SESSION[$bd_base.'_color_medio'] = $color_medio;
		$_SESSION[$bd_base.'_color_oscuro'] = $color_oscuro;

		echo "<script>parent.location.reload();</script>";
		}
	else
		{
		mensaje("error","EL PERFIL NO SE HA PODIDO ACTUALIZAR");
		}
    ?>
    </td>
  </tr>
</table>
</body>
</html>