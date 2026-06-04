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

	//Ruta donde se guardaran las imagenes
	$directorio = $_SERVER['DOCUMENT_ROOT'];
	
	//Recibo los datos de la imagen
	$txt_nombre = $_FILES['txt']['name'];
	$txt_tipo = $_FILES['txt']['type'];
	$txt_tamano = $_FILES['txt']['size'];
	$array =  explode(".",$txt_nombre);
	$archivo = 'nomina.'.$array[1];
		
	//Muevo la imagen desde su ubicacion temporal al directorio definitivo
	if(move_uploaded_file($_FILES['txt']['tmp_name'], $archivo))
		{
		if(isset($_REQUEST['registrar']))
			{
			$fecha_movimiento = $_REQUEST['fecha_movimiento'];
			$fecha_oficio = $_REQUEST['fecha_oficio'];
			$id_departamento = $_REQUEST['id_departamento'];	
			$nro_oficio = str_pad($_REQUEST['nro_oficio'],4,"0",STR_PAD_LEFT);
			$id_operacion = 3;	
			$nro_movimiento = nro_ultimo_movimiento($id_operacion)+1;
			$id_beneficiario = 1;
			$concepto = strtoupper($_REQUEST['concepto']);
			$cedula_usu = $_SESSION[$bd_base.'_cedula_usu'];
				
		$sql = "INSERT INTO movimientos
				(fecha_movimiento, fecha_oficio, id_departamento, nro_oficio,
				id_operacion, nro_movimiento, id_beneficiario, concepto, cedula_usu)
				VALUES
				('$fecha_movimiento','$fecha_oficio','$id_departamento','$nro_oficio',
				'$id_operacion','$nro_movimiento','$id_beneficiario','$concepto','$cedula_usu')";
				
			$res = mysqli_query($bd,$sql);		
			$id_movimiento = mysqli_insert_id($bd);
				
			if($res)
				{
				saltar("carga_txt_bd.php?id_movimiento=$id_movimiento",0);
				}
			else
				{
				mensaje("error","<b>ERROR:</b> NO SE HA REGISTRADO EL TIPO DE MOVIMIENTO, CONSULTE CON EL ADMINISTRADOR DEL SISTEMA");
				saltar("lis_movimientos.php",10000);
				}	
			}
		}
	else
		{
		mensaje("error","<b>ERROR:</b> NO SE HA PODIDO ACTUALIZAR LA FOTO");
		} 
?>
</p></td>
  </tr>
</table>
</body>