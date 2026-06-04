<?php
date_default_timezone_set('America/Caracas');

$hora = date('H:i:s');

function fecha($fecha,$formato){	
if($fecha=='hoy')
	{$fecha = date('d-m-Y');}

if($fecha=='0000-00-00' || $fecha=='')
	{
	$retorno = "";
	}
else
	{
	$fecha = strtotime($fecha);
	switch($formato)
		{
		case 'largo':
			{
			$fecha_d = date('d',$fecha);
			$fecha_d2 = array('Domingo','Lunes','Martes','Miercoles','Jueves','Viernes','Sabado');
			$fecha_d3 = $fecha_d2[date('w',$fecha)];
			$fecha_m = array('Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre');
			$fecha_m2 = $fecha_m[date('n',$fecha)-1];
			$fecha_a = date('Y',$fecha);
			$retorno = "$fecha_d3, $fecha_d de $fecha_m2 de $fecha_a";
			}
		break;
		
		case 'corto':
			$retorno = date('d/m/Y',$fecha);
		break;
		}
	}
return $retorno;
}

function edad($fec_nac){
	list($Y,$m,$d) = explode("-",$fec_nac);
		return( date("md") < $m.$d ? date("Y")-$Y-1 : date("Y")-$Y );
	} 
function fecha_hoy()
	{
	if(date('Y-m-d') > sistema('periodo_cierre'))
	{
		$fecha_hoy = sistema('periodo_cierre');
	}
	else
	{
		$fecha_hoy = date('Y-m-d');
	}	
	return $fecha_hoy;
	}

function f_suma_dias_fecha($fecha,$ndias){
      if (preg_match("/[0-9]{1,2}\/[0-9]{1,2}\/([0-9][0-9]){1,2}/",$fecha))
               list($dia,$mes,$año)=split("/", $fecha);   
      if (preg_match("/[0-9]{1,2}-[0-9]{1,2}-([0-9][0-9]){1,2}/",$fecha))         
              list($dia,$mes,$año)=split("-",$fecha);
        $nueva = mktime(0,0,0, $mes,$dia,$año) + $ndias * 24 * 60 * 60;
        $nuevafecha=date("Y-m-d",$nueva);  
      return ($nuevafecha); 
}

function suma_fecha($fecha,$tiempo,$cantidad){
	//tiempo = second, minnute, hour, day, week, month, year
	$nuevafecha = strtotime('+'.$cantidad.' '.$tiempo.'',strtotime($fecha));
	$nuevafecha = date('Y-m-d',$nuevafecha);
	return $nuevafecha;
}

function resta_fecha($fecha,$tiempo,$cantidad){
	//tiempo = second, minnute, hour, day, week, month, year
	$nuevafecha = strtotime('-'.$cantidad.' '.$tiempo.'',strtotime($fecha));
	$nuevafecha = date('Y-m-d',$nuevafecha);
	return $nuevafecha;
}

function cant_dias($fecha){ //Indica cuantos dias hay entre una fecha dada y la fecha actual
	list($anio,$mes,$dia) = explode("-",$fecha);
	$fecha = mktime(0, 0, 0, $mes, $dia, $anio); 
	$fecha_actual = time(); 
	$cant_dias = floor(($fecha_actual - $fecha) / (1 * 24 * 60 * 60)); 
	return $cant_dias;
}

function cant_dias_total($fecha1, $fecha2){ //Indica cuantos dias hay entre dos fechas dadas
$cant_dias_total = (strtotime('+1 day ' .$fecha2)-strtotime($fecha1))/(3600*24);
return $cant_dias_total;
}

function cant_dias_habiles($fecha1, $fecha2){
	$cant_dias_habiles = 0;
	$fecha1 = strtotime($fecha1); 
	$fecha2 = strtotime($fecha2); 
	for($fecha1;$fecha1<=$fecha2;$fecha1=strtotime('+1 day ' . date('Y-m-d',$fecha1)))
		{ 
		if((strcmp(date('D',$fecha1),'Sun')!=0) && (strcmp(date('D',$fecha1),'Sat')!=0))
			{
			//echo date('Y-m-d D',$fecha1) . '<br />'; 
			$cant_dias_habiles = $cant_dias_habiles + 1; 
			}
		}
return $cant_dias_habiles;
}


// FUNCIONES HORAS -------------------------------------------------------------------------------------------------------------------------------

//$hora = date('h:i:s');

function hora(){
	$hora = date('H:i:s');
	return $hora;
}

function hora3(){
	$hora = date('H:i:s',(time()+1800));
	return $hora;
}

function hora2(){
	$hora = strtotime(date('h:i:s'))+1800; //segundos
	$nueva_hora = date('h:i:s',$hora);
	return $nueva_hora;
}

function meridiano(){
	$meridiano = date('a',strtotime(date('h:i:s a'))+1800);
	return $meridiano;
}

function tiempo_minutos($hora1,$hora2){
		$separar[1]=explode(':',$hora1);
		$separar[2]=explode(':',$hora2);
		$tiempo_minutos[1] = ($separar[1][0]*60)+$separar[1][1];
		$tiempo_minutos[2] = ($separar[2][0]*60)+$separar[2][1];
		$tiempo_minutos = $tiempo_minutos[1]-$tiempo_minutos[2];
		if($tiempo_minutos<0)
			{$tiempo_minutos = 0;}
	return $tiempo_minutos;
} 

function tiempo_horas($minutos){ 

if($minutos<=59)
	{
	return($minutos.' Minutos');
	}
else if($minutos>59)
	{ 
	$HORA_TRANSCURRIDA = intval($minutos/60); 
	if($HORA_TRANSCURRIDA<=9) $HORA_TRANSCURRIDA='0'.$HORA_TRANSCURRIDA; 
	$MINUITOS_TRANSCURRIDOS = $minutos%60; 
	if($MINUITOS_TRANSCURRIDOS<=9) $MINUITOS_TRANSCURRIDOS='0'.$MINUITOS_TRANSCURRIDOS; 
	return ($HORA_TRANSCURRIDA.':'.$MINUITOS_TRANSCURRIDOS.' Horas'); 
	}
}

function numero_mes($mes){ //Funcion que convierte un mes en letra a un mes en numeros

switch($mes)
	{
	case 'ENERO': 		$numero_mes = '01'; break;
	case 'FEBRERO':		$numero_mes = '02'; break;
	case 'MARZO': 		$numero_mes = '03'; break;	
	case 'ABRIL': 		$numero_mes = '04'; break;
	case 'MAYO':		$numero_mes = '05'; break;
	case 'JUNIO': 		$numero_mes = '06'; break;	
	case 'JULIO': 		$numero_mes = '07'; break;
	case 'AGOSTO':		$numero_mes = '08'; break;
	case 'SEPTIEMBRE': 	$numero_mes = '09'; break;	
	case 'OCTUBRE': 	$numero_mes = '10'; break;
	case 'NOVIEMBRE':	$numero_mes = '11'; break;
	case 'DICIEMBRE': 	$numero_mes = '12'; break;
	}
	
return $numero_mes;
}

function periodo_mes($mes,$selector){
	
$numero_mes = numero_mes($mes); //Cambia de mes en letras a mes en numero 'ENERO a 01'
@$fecha = sistema('periodo')."-".$numero_mes."-01"; //Crea cadena texto del primer dia de un mes dado '2019-XX-01'
@$inicio_mes = date('Y-m-d',strtotime($fecha)); //Convierte la cadena de texto a una fecha formateada PHP
@$fin_mes = suma_fecha($inicio_mes,'month',1); //Agrega 1 mes a la fecha
@$fin_mes = resta_fecha($fin_mes,'day',1); //Resta 1 dia a una fecha dada

switch($selector)
	{
	case 'INICIO':	$retorno = $inicio_mes; break;
	case 'FIN':		$retorno = $fin_mes; break;
	}
return $retorno;
}

?>
