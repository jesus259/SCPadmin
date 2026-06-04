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
    <td>
    <p align="center">
	<?php
	$cedula_usu = $_SESSION[$bd_base.'_cedula_usu'];
	$fuente_tipo = $_REQUEST['fuente_tipo'];
	$fuente_tamanio = $_REQUEST['fuente_tamanio'];
	$color_claro = $_REQUEST['color_claro'];
	$color_medio = $_REQUEST['color_medio'];
	$color_oscuro = $_REQUEST['color_oscuro'];

    if(isset($_REQUEST['cambiar']))
        {
		$sql = "UPDATE usuarios SET
				fuente_tipo = '$fuente_tipo',
				fuente_tamanio = '$fuente_tamanio',
				color_claro = '$color_claro',
				color_medio = '$color_medio',
				color_oscuro = '$color_oscuro'
				WHERE cedula_usu = '$cedula_usu'";	

        if(mysqli_query($conf,$sql))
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
        }
    ?>
    </td>
  </tr>
</table>
</body>
</html>