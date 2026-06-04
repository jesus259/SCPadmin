<?
$partidas = [
    'SUELDOS BASICOS A PERSONAL FIJO TIEMPO COMPLETO',
    'PRIMA DE ANTIGüEDAD A EMPLEADOS',
    'PRIMAS POR HIJO E HIJAS AL PERSONA DE ALTO NIVEL Y DE DIRECCION',
    'PRIMAS DE PROFESIONALIZACION A EMPLEADOS',
    'PRIMAS DE PROFESIONALIZACION AL PERSONAL CONTRATADO',
    'PRIMAS POR HIJOS E HIJAS A EMPLEADOS',
    'PRIMAS POR HIJOS E HIJAS AL PERSONAL CONTRATADO',
    'PRIMA DE TRANSPORTE A EMPLEADOS',
    'PRIMAS DE TRANSPORTE AL PERSONAL CONTRATADO',
    'COMPLEMENTO AL PERSONAL EMPLEADO POR GASTOS DE ALIMENTACION',
	'APORTE PATRONAL AL INSTITUTO VENEZOLANO DE LOS SEGUROS SOCIALES (I.V.S.S.) POR EMPLEADOS',
	'APORTE PATRONAL AL FONDO DE AHORRO OBLIGATORIO PARA LA VIVIENDA POR EMPLEADOS',
	'APORTE PATRONAL AL FONDO DE JUBILACIONES POR EMPLEADOS',
	'APORTE PATRONAL AL FONDO DE SEGURO DE PARO FORZOSO POR EMPLEADOS'
];

// Escapa cada valor para evitar inyección
$partidas_safe = array_map([$bd, 'real_escape_string'], $partidas);

// Arma la lista con comillas
$partidas_list = "'" . implode("','", $partidas_safe) . "'";

$query = "SELECT * FROM partidas WHERE partida IN ($partidas_list)";
$resultados = $bd->query($query);

if ($resultados && $resultados->num_rows > 0 ) {
    // Inicializamos un arreglo para almacenar los IDs
    $ids = [];

    // Procesamos los resultados
    while ($row = $resultados->fetch_assoc()) {
        // Guardamos el ID de cada partida en el arreglo usando el nombre de la partida como clave
        $ids[$row['partida']] = $row['id_partida'];
    }

    // Ahora puedes acceder a los IDs de la siguiente manera:
    $id_sueldo = $ids['SUELDOS BASICOS A PERSONAL FIJO TIEMPO COMPLETO'];
    $id_prima_ant = $ids['PRIMA DE ANTIGüEDAD A EMPLEADOS'];
    $id_prima_h_alt = $ids['PRIMAS POR HIJO E HIJAS AL PERSONA DE ALTO NIVEL Y DE DIRECCION'];
    $id_primas_prof_emp = $ids['PRIMAS DE PROFESIONALIZACION A EMPLEADOS'];
    $id_primas_prof_cont = $ids['PRIMAS DE PROFESIONALIZACION AL PERSONAL CONTRATADO'];
    $id_primas_h_emp = $ids['PRIMAS POR HIJOS E HIJAS A EMPLEADOS'];
    $id_primas_h_cont = $ids['PRIMAS POR HIJOS E HIJAS AL PERSONAL CONTRATADO'];
    $id_complemento_emp = $ids['PRIMA DE TRANSPORTE A EMPLEADOS'];
    $id_complemento_cont = $ids['PRIMAS DE TRANSPORTE AL PERSONAL CONTRATADO'];
    $id_comp_alim = $ids['COMPLEMENTO AL PERSONAL EMPLEADO POR GASTOS DE ALIMENTACION'];
	$id_sso = $ids['APORTE PATRONAL AL INSTITUTO VENEZOLANO DE LOS SEGUROS SOCIALES (I.V.S.S.) POR EMPLEADOS'];
	$id_faov = $ids['APORTE PATRONAL AL FONDO DE AHORRO OBLIGATORIO PARA LA VIVIENDA POR EMPLEADOS'];
	$id_fejp = $ids['APORTE PATRONAL AL FONDO DE JUBILACIONES POR EMPLEADOS'];
	$id_pie = $ids['APORTE PATRONAL AL FONDO DE SEGURO DE PARO FORZOSO POR EMPLEADOS'];
}

$alt_dic=$bd->query("SELECT * FROM beneficiarios WHERE tipo='EMPLEADO' AND id_cargo<>'0' AND estado='ACTIVO' AND jerarquia <='2'");
$cont=$bd->query("SELECT * FROM beneficiarios WHERE tipo='EMPLEADO' AND id_cargo<>'0' AND estado='ACTIVO' AND jerarquia >'2' AND contrato='CONTRATADO'");
$fijo=$bd->query("SELECT * FROM beneficiarios WHERE tipo='EMPLEADO' AND id_cargo<>'0' AND estado='ACTIVO' AND jerarquia >'2' AND contrato='FIJO'");
$todos=$bd->query("SELECT * FROM beneficiarios WHERE tipo='EMPLEADO' AND id_cargo<>'0' AND estado='ACTIVO'");


function AltoMandoYDirectivo ($conf, $todos){
if(isset ($_GET['ejecutar'])){
 $LUNES=$_GET['lunes'];
}else{$LUNES = 0;}
	$jerarquia1=[];
	while($row1=$todos->fetch_assoc()){
				
		$Ncargo = $row1['id_cargo'];
		$consulta_cargo = $conf->query("SELECT * FROM cargos WHERE id='$Ncargo'");
		$row_cargo = $consulta_cargo->fetch_assoc();
		$cargo = $row_cargo['cargo'];
	
	//CONSULTA DE RANGO Y SALARIO\\
		$rangobd=$row1['rango'];
		if($rangobd>0){
		$rango=$conf->query("SELECT * FROM rangos WHERE id='$rangobd'");
		$row_rango=$rango->fetch_assoc();
		$salario=$row_rango['monto'];
		}else{
			$salarios=$conf->query("SELECT * FROM cargos WHERE cargo='$cargo'");
		$sal=$salarios->fetch_assoc();
		$salario=$sal['salario'];
		}
		 $ant=$row1['antiguedad'];
		 $hijobd=$row1['hijos'];
		 $especialidad=$row1['profesion'];
		 
			//CONSULTA DEL NIVEL DE PROFESIONALIZACION\\
			$pprof=$conf->query("SELECT * FROM espe WHERE nivel='$especialidad'");$rowprof=$pprof->fetch_assoc();
			$profbd=$rowprof['porcentaje'];
			 
		//ADICIONALES O BONOS\\
			$buscar_adi=$conf->query("SELECT monto,SUM(monto) FROM adicionales_nomina WHERE estado='ACTIVO' AND tipo='1'");
				$row_adi=$buscar_adi->fetch_assoc();
			$adicional=$row_adi['SUM(monto)']/2;//para la suma del pago
			
			$adi1=[];
			$par=[];
			$buscar_adi2 = $conf->query("SELECT * FROM adicionales_nomina WHERE estado='ACTIVO'");
				while ($row_adi = $buscar_adi2->fetch_assoc()) {
					if ($row_adi['tipo'] == 1) {
						$adi1[] = $row_adi['monto']/2;
						$par[] = $row_adi['partida'];
					} elseif ($row_adi['tipo'] == 2) {
						$adi2[] = $row_adi['monto'];
					}
				}
			
				 // Cálculos
			$ant = ($salario * $ant);
			$prof = ($salario * $profbd) / 2;
			$hijos = (12.50 * $hijobd) / 2;
			$sueldo = ($salario / 2);
			$asig = substr($sueldo + $prof + $ant + $hijos + $adicional, 0, 6);
			$SBV = substr(($salario + $prof + $ant + $hijos + 50)/30 ,0 ,4);
			
			$SD=$salario/30;
			$montoneto= $salario + $prof + $ant + $hijos;
			//INSIDENCIAS
			$BV = ($SD/30)*90;
			$IBV = $BV / 360;
			$AGUINALDO = ($SD +$BV + $montoneto)/30;
			$I_aguinaldo = $AGUINALDO / 360;
			
			//TIPOS DE SALARIOS
			$Sintegral = ($montoneto + $BV + $AGUINALDO)/15;
			$sal_normal = ($montoneto + 50) / 30;
			
				
			//DEDUCCIONES
			$sso = substr(($SBV * 30 * (12/52) * 0.04 * $LUNES) /2, 0, 4);
			$pie = substr(($SBV * 30 *(12/52) * 0.005 * $LUNES) /2, 0, 4);
			$faov = substr(($Sintegral * 30 * 0.01)/2, 0 , 4);
			$fejp = substr(($SBV * 30 * 0.03)/2, 0, 4);
			$deduc = substr($sso + $pie + $faov + $fejp, 0, 4);
			
		$jerarquia1[] = [
			'nro_cuenta_bdv' => $row1['nro_cuenta_bdv'],
			'rif_cedula' => $row1['rif_cedula'],
			'nombres' => $row1['nombres'],
			'apellidos' => $row1['apellidos'],
			'cargo' => $cargo,
			'salario' => $salario,
			'sal_normal' => substr($sal_normal, 0, 4),
			'sueldo' => $sueldo,
			'ant' => $ant,
			'prof' => substr($prof, 0, 5),
			'hijos' => $hijos,
			'asig' => $asig,
			'sso' => $sso,
			'pie' => $pie,
			'faov' => $faov,
			'fejp' => $fejp,
			'deduc' => $deduc,
			'neto' => $asig - $deduc,
			'adi1' => $adi1,
			'partida' => $par,
			
		];
	}
	return $jerarquia1;
	
}