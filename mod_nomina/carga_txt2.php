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
    <img src="procesando.gif" width="100px" height="100px"><br>
    <font color="#999999"><b>Cargando archivo...</b></font>
    
<?php

	//Ruta donde se guardara el archivo txt
	$directorio = $_SERVER['DOCUMENT_ROOT'];
	
	//Recibo los datos del archivo
	$txt_nombre = $_FILES['txt']['name'];
	$txt_tipo = $_FILES['txt']['type'];
	$txt_tamano = $_FILES['txt']['size'];
	$array =  explode(".",$txt_nombre);
	$archivo = 'nomina.'.$array[1];
	
	//Ruta donde se guardaran las imagenes
	$id_movimiento = $_REQUEST['id_movimiento'];	
		
	//Muevo la imagen desde su ubicacion temporal al directorio definitivo
	if(move_uploaded_file($_FILES['txt']['tmp_name'], $archivo))
		{
		saltar("carga_txt_bd.php?id_movimiento=$id_movimiento",0);
		}
	else
		{
		mensaje("error","<b>ERROR:</b> NO SE HA PODIDO CARGAR EL ARCHIVO TXT, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
		saltar("../mod_movimientos/reg_movimiento_detalle1.php?id_movimiento=$id_movimiento",3000);
		}	
?>
</p></td>
  </tr>
</table>
</body>