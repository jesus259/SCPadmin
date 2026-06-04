<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
$time_start = microtime(true);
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
	  	 
		//SE IDENTIFICA EL id_movimiento DE LA ASIGNACION
		
		$sql = "SELECT * FROM movimientos WHERE id_operacion = 1";
		$res = mysqli_query($bd,$sql);
		
		if(mysqli_num_rows($res)>0)
		{
			$movimiento = mysqli_fetch_array($res);
			$id_movimiento = $movimiento['id_movimiento'];
		
			$txt = $_REQUEST['txt'];
			$array_txt = explode("\n",$txt);
			
			set_time_limit(0); //DESHABILITA EL PLAZO PARA EJECUTAR EL SQL
			$contador_bien = 0;
			$contador_mal = 0;
			$monto_total = 0;
			
			 foreach($array_txt as $linea)
			{
				//SE RECORREN LAS FILAS Y SE FORMA EL NUEVO ARRAY POR LINEA	
				$array_linea = explode("|",$linea);
				$cod_partida = $array_linea[0];
				$partida = strtoupper(quitar_acentos($array_linea[1]));
				$monto = $array_linea[2];
				$monto_total += $monto;
				
				//INSERTA PARTIDA
				$sql = "INSERT INTO partidas (cod_partida, partida) VALUES ('$cod_partida','$partida')";
				$res = mysqli_query($bd,$sql);
				
				//REALIZA ASIGNACION DE RECURSOS
				$id_partida = mysqli_insert_id($bd);		
				$sql_det = "INSERT INTO movimientos_detalles (id_movimiento, id_partida, monto)
							VALUES ($id_movimiento,$id_partida,$monto)";
				$res_det = mysqli_query($bd,$sql_det);
				
				if(mysqli_affected_rows($bd))
					{$contador_bien++;}
				else
					{$contador_mal++;}
			}	
				
			if($contador_mal==0)
			{
				$time_end = microtime(true);
				$time_total = $time_end - $time_start;
				mensaje("exito","SE REGISTRARON $contador_bien PARTIDAS EXITOSAMENTE POR UN MONTO TOTAL DE $monto_total<br><br>ESTA OPERACION TARDÓ $time_total SEGUNDOS");	
			}
			else
			{				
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
				
				mensaje("error","SE DETECTARON ERRORES DURANTE ESTA OPERACION, REVISE BIEN EL TXT");
			}	
		}
		else
		{
			mensaje("error","DEBE CREAR PRIMERO UNA ASIGNACION PRESUPUESTARIA");
		}
		
		
			
?>
</p></td>
  </tr>
</table>
</body>