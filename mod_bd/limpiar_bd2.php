<?php
include("../main/conexion.php");
include("../funciones/funciones.php");
?>

<html>
<head>
	 	
    <link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
</head>
<body>

<table width="100%" height="100%" >
  <tr>
    <td>
    <p align="center">
	<?php
	//NO TOCAR
	/*
	tabla bancos
	benficiarios
	configuracion
	departamentos
	operaciones
	*/

	function limpiar($tabla)
	{
	global $bd;
		mysqli_query($bd,"DELETE FROM `$tabla` WHERE 1;");
		mysqli_query($bd,"ALTER TABLE `$tabla` AUTO_INCREMENT = 1;");
		echo "<strong>Tabla '$tabla' reiniciada!</strong><br>";
	}
	
	
	//Reiniciar tablas
	limpiar("conciliaciones");
	limpiar("facturas");;
	limpiar("movimientos_detalles");
	limpiar("movimientos");
	limpiar("pagos_mov");
	limpiar("pagos");
	limpiar("retenciones");
	limpiar("requisiciones");
	limpiar("requisiciones_detalles");
	limpiar("partidas");


	?> 
    </p>
    </td>
  </tr>
</table>  

</body>
</html>