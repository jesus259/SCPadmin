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
    <img src="procesando.gif" width="100px" height="100px"><br>
    <font color="#999999"><b>Procesando archivo...</b></font>
	<?php
	//Carga de TXT en base de datos ----------------------------------------------------------------------------------------------------
	$id_movimiento = $_REQUEST['id_movimiento'];
	$archivo = fopen('nomina.txt','r'); //Apertura del txt

	mysqli_query($conf,"TRUNCATE TABLE `leer_txt`"); //Vacia la tabla LEER_TXT

	while ($linea = fgets($archivo)) { //Lectura linea por linea
    	$linea = explode("|",$linea);

		$linea[3] = str_replace(',','.',$linea[3]);
		$linea[4] = str_replace(',','.',$linea[4]);
		$linea[5] = str_replace(',','.',$linea[5]);
		$linea[6] = str_replace(',','.',$linea[6]);
		
		$sql_txt = "INSERT INTO leer_txt (tn, act, cedula, asignacion, prima_ant, prima_prof, prima_hijos)
					VALUES ('".$linea[0]."','".$linea[1]."','".$linea[2]."','".
						   $linea[3]."','".$linea[4]."','".$linea[5]."','".$linea[6]."')";
	
	//echo $sql;
	mysqli_query($conf,$sql_txt);
	}

	fclose($archivo); //Cierre del txt
	unlink("nomina.txt"); //Borrar el txt
	saltar("leer_txt_bd.php?id_movimiento=$id_movimiento",0);
	?> 
    </p>
    </td>
  </tr>
</table>  

</body>
</html>