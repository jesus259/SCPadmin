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
	
	$sql_carga = "";
	$array_values = array();

	function carga_partida($id_movimiento,$cod_partida, $monto){
		global $bd, $array_values;
		$id_partida = id_partida($cod_partida);
		$monto = $monto*-1;	
		if($monto!=0){
			$array_values[] = "($id_movimiento,$id_partida,$monto)"; 
			}
		}
	
	//Sumas de totales ------------------------------------------------------------------------------------------------------
		
	$id_movimiento = $_REQUEST['id_movimiento'];
	$cont = 0;	
	$sql_tn = "SELECT tn FROM leer_txt GROUP BY tn";
	$res_tn = mysqli_query($conf,$sql_tn);
	
	while($row_tn=mysqli_fetch_array($res_tn)){
		$sql_act = "SELECT tn,act FROM leer_txt WHERE tn = '".$row_tn['tn']."' GROUP BY act";
		$res_act = mysqli_query($conf,$sql_act);
		
		while($row_act = mysqli_fetch_array($res_act)){
			@$asignacion = 0;
			@$prima_ant = 0;
			@$prima_prof = 0;
			@$prima_hijos = 0;	
			
			$sql_reg = "SELECT * FROM leer_txt WHERE tn = '".$row_tn['tn']."' AND act = '".$row_act['act']."'";
			$res_reg = mysqli_query($conf,$sql_reg);
			//echo $sql_reg;
			
			while($row_reg = mysqli_fetch_array($res_reg)){
				$asignacion += $row_reg['asignacion'];
				$prima_ant += $row_reg['prima_ant'];
				$prima_prof += $row_reg['prima_prof'];
				$prima_hijos += $row_reg['prima_hijos'];							
			}
			
			$parametro = parametro($id_movimiento);	
			$prefijo = $row_act['act']; // Prefijo de actividad;
				
			switch($row_tn['tn'])
			{
			case '01 - ALTO FUNCIONARIO': 
					{
					carga_partida($id_movimiento,$prefijo."401013500",$asignacion);
					carga_partida($id_movimiento,$prefijo."401034400",$prima_ant);	
					carga_partida($id_movimiento,$prefijo."401034300",$prima_prof);	
					carga_partida($id_movimiento,$prefijo."401034200",$prima_hijos);	
					break;
					}
			case '02 - DIRECTIVO': 
					{
					carga_partida($id_movimiento,$prefijo."401013600",$asignacion);	
					carga_partida($id_movimiento,$prefijo."401034900",$prima_ant);	
					carga_partida($id_movimiento,$prefijo."401034800",$prima_prof);	
					carga_partida($id_movimiento,$prefijo."401034500",$prima_hijos);	
					break;
					}
			case '03 - ADMINISTRATIVO': 
					{
					carga_partida($id_movimiento,$prefijo."401010100",$asignacion);	
					carga_partida($id_movimiento,$prefijo."401030900",$prima_ant);	
					carga_partida($id_movimiento,$prefijo."401030800",$prima_prof);	
					carga_partida($id_movimiento,$prefijo."401030400",$prima_hijos);	
					break;
					}
			case '04 - CONTRATADO': 
					{
					carga_partida($id_movimiento,$prefijo."401011800",$asignacion);	
					carga_partida($id_movimiento,$prefijo."401049800",$prima_ant);	
					carga_partida($id_movimiento,$prefijo."401049800",$prima_prof);	
					carga_partida($id_movimiento,$prefijo."401033900",$prima_hijos);	
					break;
					}
			case '05 - OBRERO FIJO': 
					{
					carga_partida($id_movimiento,$prefijo."401011000",$asignacion);	
					carga_partida($id_movimiento,$prefijo."401032100",$prima_ant);	
					carga_partida($id_movimiento,$prefijo."401032200",$prima_prof);	
					carga_partida($id_movimiento,$prefijo."401031900",$prima_hijos);	
					break;
					}
			}
		}
	}
	
	mysqli_query($conf,"TRUNCATE TABLE `leer_txt`"); //Vacia la tabla LEER_TXT
	
	//echo $cont;
	
	$sql_carga = "INSERT INTO movimientos_detalles (id_movimiento, id_partida, monto) VALUES ".implode(",", $array_values); 			
	if(mysqli_query($bd,$sql_carga))	
		{
		mensaje("exito","NOMINA PROCESADA EXITOSAMENTE");		
		}
	else
		{
		mensaje("exito","ERROR AL PROCESAR LA NOMINA");
		}
	saltar("../mod_movimientos/reg_movimiento_detalle1.php?id_movimiento=$id_movimiento",2000);
	?>
    </p>
    </td>
  </tr>
</table>  

</body>
</html>