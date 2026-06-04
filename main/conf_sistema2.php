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
	$inactivo = $_REQUEST['inactivo'];

    if(isset($_REQUEST['cambiar']))
        {
		$sql = "UPDATE sistema SET inactivo = '$inactivo' WHERE 1";	

        if (mysqli_query($conf,$sql))
            {
            mensaje("exito","LAS CONFIGURACION SE HA REALIZADO EXITOSAMENTE");
            }
		else{
			mensaje("erro","ERROR AL GUARDAR LAS CONFIGURACION");
			}
		saltar("conf_sistema1.php",2000);
        }
    ?>
    </td>
  </tr>
</table>

</body>
</html>