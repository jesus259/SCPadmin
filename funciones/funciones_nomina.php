<?
//DEFINICION DE VALORES INICIALES PARA EL CALCULO DE NOMINA
$sal_normal=0;
$sal=0;
$ant=0;

if(isset ($_GET['nomina'])){
 $LUNES=$_GET['lunes'];
}else{$LUNES = 0;}

//consulta general para generar nomina\\

$obrero= $bd->query("SELECT * FROM beneficiarios WHERE tipo='EMPLEADO' AND estado='ACTIVO' AND jerarquia='5'");
$empleado= $bd->query("SELECT * FROM beneficiarios WHERE tipo='EMPLEADO' AND estado='ACTIVO' AND jerarquia BETWEEN 3 AND 4");
$gerencial= $bd->query("SELECT * FROM beneficiarios WHERE tipo='EMPLEADO' AND estado='ACTIVO' AND jerarquia=2");
$altomando= $bd->query("SELECT * FROM beneficiarios WHERE tipo='EMPLEADO' AND estado='ACTIVO' AND jerarquia=1");
$cargos=$conf->query("SELECT * FROM cargos");
$list_rango=$conf->query("SELECT * FROM rangos");
$general= $bd->query("SELECT * FROM beneficiarios WHERE tipo='EMPLEADO' AND estado='ACTIVO' AND id_cargo<>''");
$fijo= $bd->query("SELECT * FROM beneficiarios WHERE tipo='EMPLEADO' AND estado='ACTIVO' AND contrato = 'FIJO'");
$contratado= $bd->query("SELECT * FROM beneficiarios WHERE tipo='EMPLEADO' AND estado='ACTIVO' AND contrato = 'CONTRATADO'");

//FUNCIONES DE CONFIGURACION DE PARAMETROS DE nomina\\

function cargos($conf) {
    $cargos_bd = $conf->query("SELECT * FROM cargos");
    $resultados = []; // Inicializamos el array de resultados

    if ($cargos_bd) { // Verificamos si la consulta fue exitosa
        while ($row = $cargos_bd->fetch_assoc()) {
            $resultados[] = $row; // Agregamos cada fila al array de resultados
        }
    } else {
        // Manejo de errores en caso de que la consulta falle
        echo "Error en la consulta: " . $conf->error;
    }

    return $resultados; // Retornamos el array de resultados
}

function especialidades($conf) {
    $especialidades_bd = $conf->query("SELECT * FROM espe");
    $resultados = []; // Inicializamos el array de resultados

    if ($especialidades_bd) { // Verificamos si la consulta fue exitosa
        while ($row = $especialidades_bd->fetch_assoc()) {
            $resultados[] = $row; // Agregamos cada fila al array de resultados
        }
    } else {
        // Manejo de errores en caso de que la consulta falle
        echo "Error en la consulta: " . $conf->error;
    }

    return $resultados; // Retornamos el array de resultados
}

//FUNCIONES MATRIZ DEL GENERADOR DE nomina\\

		//EMPLEADOS\\
  function obtenerDatosEmpleados($conf, $empleado, $LUNES) {
    $empleados = [];

    while ($rowe = $empleado->fetch_assoc()) {
		$Tcontrato=$rowe['contrato'];
			if($Tcontrato == "CONTRATADO"){
				$contrato = "C";
			}else{$contrato = "F";}
        // Consulta del cargo
        $Ncargo = $rowe['id_cargo'];
        $consulta_cargo = $conf->query("SELECT * FROM cargos WHERE id='$Ncargo'");
        $row_cargo = $consulta_cargo->fetch_assoc();
        $cargo = $row_cargo['cargo'];

        // Consulta de rango y salario
        $rangobd = $rowe['rango'];
        if ($rangobd > 0) {
            $rango = $conf->query("SELECT * FROM rangos WHERE id='$rangobd'");
            $row_rango = $rango->fetch_assoc();
            $salario = $row_rango['monto'];
        } else {
            $salarios = $conf->query("SELECT * FROM cargos WHERE cargo='$cargo'");
            $sal = $salarios->fetch_assoc();
            $salario = $sal['salario'];
        }

        $ant = $rowe['antiguedad'];
		$ant = $ant / 100;
        $hijobd = $rowe['hijos'];
        $especialidad = $rowe['profesion'];

        // Consulta del nivel de profesionalización
        $pprof = $conf->query("SELECT * FROM espe WHERE nivel='$especialidad'");
        $rowprof = $pprof->fetch_assoc();
        $profbd = $rowprof['porcentaje'];
        
			//ADICIONALES O BONOS\\
	 $adi1 = [];
     $adi2 = [];
	 
		$buscar_adi=$conf->query("SELECT monto,SUM(monto) FROM adicionales_nomina WHERE estado='ACTIVO' AND tipo='1'");
			$row_adi=$buscar_adi->fetch_assoc();
		$adicional=$row_adi['SUM(monto)']/2;//para la suma del pago
		
		$buscar_adi2 = $conf->query("SELECT * FROM adicionales_nomina WHERE estado='ACTIVO'");
        while ($row_adi = $buscar_adi2->fetch_assoc()) {
            if ($row_adi['tipo'] == 1) {
                $adi1[] = $row_adi['monto']/2;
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
        
        // Almacenar los datos del empleado
        $empleados[] = [
			'contrato' => $contrato,
			'nro_cuenta_bdv' => $rowe['nro_cuenta_bdv'],
            'rif_cedula' => $rowe['rif_cedula'],
            'nombres' => $rowe['nombres'],
            'apellidos' => $rowe['apellidos'],
            'cargo' => $cargo,
            'salario' => $salario,
            'sal_normal' => substr($sal_normal, 0, 4),
            'sueldo' => $sueldo,
            'ant' => substr($ant, 0, 4),
            'prof' => substr($prof, 0, 5),
            'hijos' => $hijos,
			'Sint' => substr($Sintegral, 0, 4),
            'asig' => $asig,
            'sso' => $sso,
            'pie' => $pie,
            'faov' => $faov,
            'fejp' => $fejp,
            'deduc' => $deduc,
            'neto' => $asig - $deduc,
			'adi1' => $adi1,
			
        ];
    }

    return $empleados;
	}

		//GERENTES\\
	function obtenerDatosGerentes ($conf, $gerencial, $LUNES){
		$gerentes= [];
		while($direc=$gerencial->fetch_assoc()){
			$Tcontrato=$direc['contrato'];
			if($Tcontrato == "CONTRATADO"){
				$contrato = "C";
			}else{$contrato = "F";}
		// Consulta del cargo
			$Ncargo = $direc['id_cargo'];
			$consulta_cargo = $conf->query("SELECT * FROM cargos WHERE id='$Ncargo'");
			$row_cargo = $consulta_cargo->fetch_assoc();
			$cargo = $row_cargo['cargo'];
		
		//CONSULTA DE RANGO Y SALARIOS\\
			$rangobd=$direc['rango'];
			if($rangobd>0){
			$rango=$conf->query("SELECT * FROM rangos WHERE id='$rangobd'");
			$row_rango=$rango->fetch_assoc();
			$salario=$row_rango['monto'];
			}else{
				$salarios=$conf->query("SELECT * FROM cargos WHERE cargo='$cargo'");
			$sal=$salarios->fetch_assoc();
			$salario=$sal['salario'];
			}
		 $ant=$direc['antiguedad'];
		 $ant=$ant/100;
		 $hijobd=$direc['hijos'];
		 $especialidad=$direc['profesion'];
		 
			//CONSULTA DEL NIVEL DE PROFESIONALIZACION\\
			$pprof=$conf->query("SELECT * FROM espe WHERE nivel='$especialidad'");$rowprof=$pprof->fetch_assoc();
			$profbd=$rowprof['porcentaje'];
			 
			//ADICIONALES O BONOS\\
	 $adi1 = [];
     $adi2 = [];
	 
		$buscar_adi=$conf->query("SELECT monto,SUM(monto) FROM adicionales_nomina WHERE estado='ACTIVO' AND tipo='1'");
			$row_adi=$buscar_adi->fetch_assoc();
		$adicional=$row_adi['SUM(monto)']/2;//para la suma del pago
		
		$buscar_adi2 = $conf->query("SELECT * FROM adicionales_nomina WHERE estado='ACTIVO'");
        while ($row_adi = $buscar_adi2->fetch_assoc()) {
            if ($row_adi['tipo'] == 1) {
                $adi1[] = $row_adi['monto']/2;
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
        
		$pagar = $asig - $deduc;

        // Almacenar los datos del empleado
			$gerentes[] = [
			'contrato' => $contrato,
				'nro_cuenta_bdv' => $direc['nro_cuenta_bdv'],
				'rif_cedula' => $direc['rif_cedula'],
				'nombres' => $direc['nombres'],
				'apellidos' => $direc['apellidos'],
				'cargo' => $cargo,
				'salario' => $salario,
				'sal_normal' => substr($sal_normal, 0, 4),
				'sueldo' => $sueldo,
				'ant' => substr($ant, 0, 4),
				'prof' => substr($prof, 0, 5),
				'hijos' => $hijos,
				'asig' => $asig,
				'Sint' => substr($Sintegral, 0, 4),
				'sso' => $sso,
				'pie' => $pie,
				'faov' => $faov,
				'fejp' => $fejp,
				'deduc' => $deduc,
				'neto' => $asig - $deduc,
				'adi1' => $adi1,
			];
		}
		return $gerentes;
	}
	
	//ALTOMANDO\\
	function obtenerDatosAltoMando ($conf, $altomando, $LUNES){
		
		$altoM = [];
		
		WHILE($row=$altomando->fetch_assoc()){
			$Tcontrato=$row['contrato'];
			if($Tcontrato == "CONTRATADO"){
				$contrato = "C";
			}else{$contrato = "F";}
		 $Ncargo = $row['id_cargo'];
			$consulta_cargo = $conf->query("SELECT * FROM cargos WHERE id='$Ncargo'");
			$row_cargo = $consulta_cargo->fetch_assoc();
			$cargo = $row_cargo['cargo'];
		 //CONSULTA DE RANGO Y SALARIOS\\
			$rangobd=$row['rango'];
			if($rangobd>0){
			$rango=$conf->query("SELECT * FROM rangos WHERE id='$rangobd'");
			$row_rango=$rango->fetch_assoc();
			$salario=$row_rango['monto'];
			}else{
				$salarios=$conf->query("SELECT * FROM cargos WHERE cargo='$cargo'");
			$sal=$salarios->fetch_assoc();
			$salario=$sal['salario'];
			}
		 $ant=$row['antiguedad'];
		 $ant=$ant/100;
		 $hijobd=$row['hijos'];
		 $especialidad=$row['profesion'];
		 
			//CONSULTA DEL NIVEL DE PROFESIONALIZACION\\
			$pprof=$conf->query("SELECT * FROM espe WHERE nivel='$especialidad'");$rowprof=$pprof->fetch_assoc();
			$profbd=$rowprof['porcentaje'];
			 
			//ADICIONALES O BONOS\\
	 $adi1 = [];
     $adi2 = [];
	 
		$buscar_adi=$conf->query("SELECT monto,SUM(monto) FROM adicionales_nomina WHERE estado='ACTIVO' AND tipo='1'");
			$row_adi=$buscar_adi->fetch_assoc();
		$adicional=$row_adi['SUM(monto)']/2;//para la suma del pago
		
		$buscar_adi2 = $conf->query("SELECT * FROM adicionales_nomina WHERE estado='ACTIVO'");
        while ($row_adi = $buscar_adi2->fetch_assoc()) {
            if ($row_adi['tipo'] == 1) {
                $adi1[] = $row_adi['monto']/2;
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
		$SBV = substr(($salario + $prof + $ant + $hijos)/30 ,0 ,4);
		
		$SD=$salario/30;
		$montoneto= $salario + $prof + $ant + $hijos;
		//INSIDENCIAS
		$BV = ($SD/30)*90;
		$IBV = $BV / 360;
		$AGUINALDO = ($SD +$BV + $montoneto)/30;
		$I_aguinaldo = $AGUINALDO / 360;
		
		//TIPOS DE SALARIOS
		$Sintegral = ($montoneto + $BV + $AGUINALDO)/15;
        $sal_normal = ($montoneto) / 30;
		
			
		//DEDUCCIONES
        $sso = substr(($SBV * 30 * (12/52) * 0.04 * $LUNES) /2, 0, 4);
        $pie = substr(($SBV * 30 *(12/52) * 0.005 * $LUNES) /2, 0, 4);
        $faov = substr(($Sintegral * 30 * 0.01)/2, 0 , 4);
        $fejp = substr(($SBV * 30 * 0.03)/2, 0, 4);
        $deduc = substr($sso + $pie + $faov + $fejp, 0, 4);
        
		$pagar = $asig - $deduc;

        // Almacenar los datos del empleado
		$altoM[] = [
		'contrato' => $contrato,
				'nro_cuenta_bdv' => $row['nro_cuenta_bdv'],
				'rif_cedula' => $row['rif_cedula'],
				'nombres' => $row['nombres'],
				'apellidos' => $row['apellidos'],
				'cargo' => $cargo,
				'salario' => $salario,
				'sal_normal' => substr($sal_normal, 0, 4),
				'sueldo' => $sueldo,
				'ant' => substr($ant, 0, 4),
				'prof' => substr($prof, 0, 5),
				'hijos' => $hijos,
				'asig' => $asig,
				'Sint' => substr($Sintegral, 0, 4),
				'sso' => $sso,
				'pie' => $pie,
				'faov' => $faov,
				'fejp' => $fejp,
				'deduc' => $deduc,
				'neto' => $asig - $deduc,
				'adi1' => $adi1,
			];
		}
		return $altoM;
	}
	
	//OBREROS\\
	function obtenerDatosObreros ($conf, $obrero, $LUNES){
		$obreros = [];
		WHILE($obre=$obrero->fetch_assoc()){
			$Tcontrato=$obre['contrato'];
			if($Tcontrato == "CONTRATADO"){
				$contrato = "C";
			}else{$contrato = "F";}
			 //CONSULTA DEL CARGO\\
			$Ncargo = $obre['id_cargo'];
				$consulta_cargo = $conf->query("SELECT * FROM cargos WHERE id='$Ncargo'");
				$row_cargo = $consulta_cargo->fetch_assoc();
				$cargo = $row_cargo['cargo'];
			
			//CONSULTA DE RANGO Y SALARIO\\
				$rangobd=$obre['rango'];
				if($rangobd>0){
				$rango=$conf->query("SELECT * FROM rangos WHERE id='$rangobd'");
				$row_rango=$rango->fetch_assoc();
				$salario=$row_rango['monto'];
				}else{
					$salarios=$conf->query("SELECT * FROM cargos WHERE cargo='$cargo'");
				$sal=$salarios->fetch_assoc();
				$salario=$sal['salario'];
				}
			 $ant=$obre['antiguedad'];
			 $ant=$ant/100;
			 $hijobd=$obre['hijos'];
			 $especialidad=$obre['profesion'];
			 
				//CONSULTA DEL NIVEL DE PROFESIONALIZACION\\
				$pprof=$conf->query("SELECT * FROM espe WHERE nivel='$especialidad'");$rowprof=$pprof->fetch_assoc();
				$profbd=$rowprof['porcentaje'];
				 
		//ADICIONALES O BONOS\\
	 $adi1 = [];
     $adi2 = [];
	 
		$buscar_adi=$conf->query("SELECT monto,SUM(monto) FROM adicionales_nomina WHERE estado='ACTIVO' AND tipo='1'");
			$row_adi=$buscar_adi->fetch_assoc();
		$adicional=$row_adi['SUM(monto)']/2;//para la suma del pago
		
		$buscar_adi2 = $conf->query("SELECT * FROM adicionales_nomina WHERE estado='ACTIVO'");
        while ($row_adi = $buscar_adi2->fetch_assoc()) {
            if ($row_adi['tipo'] == 1) {
                $adi1[] = $row_adi['monto']/2;
            } elseif ($row_adi['tipo'] == 2) {
                $adi2[] = $row_adi['monto'];
            }
        }
		
		/*$adi1=$conf->query("SELECT * FROM adicionales_nomina WHERE estado='ACTIVO' AND tipo=1");
			$row_adi1=$adi1->fetch_assoc();
			$des_adi1=$row_adi1['descripcion'];
			$monto_adi1=$row_adi1['monto'];
			
		$adi2=$conf->query("SELECT * FROM adicionales_nomina WHERE estado='ACTIVO' AND tipo=2");
			$row_adi2=$adi2->fetch_assoc();
			$des_adi2=$row_adi2['descripcion'];
			$monto_adi2=$row_adi2['monto'];*/
		
		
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
        
		$pagar = $asig - $deduc;

        // Almacenar los datos del empleado
				$obreros[] = [
				'contrato' => $contrato,
				'nro_cuenta_bdv' => $obre['nro_cuenta_bdv'],
				'rif_cedula' => $obre['rif_cedula'],
				'nombres' => $obre['nombres'],
				'apellidos' => $obre['apellidos'],
				'cargo' => $cargo,
				'salario' => $salario,
				'sal_normal' => substr($sal_normal, 0, 4),
				'sueldo' => $sueldo,
				'ant' => substr($ant, 0, 4),
				'prof' => substr($prof, 0, 5),
				'hijos' => $hijos,
				'asig' => $asig,
				'Sint' => substr($Sintegral, 0, 4),
				'sso' => $sso,
				'pie' => $pie,
				'faov' => $faov,
				'fejp' => $fejp,
				'deduc' => $deduc,
				'neto' => $asig - $deduc,
				'adi1' => $adi1,
			];
		}
		return $obreros;
		//return $adi;
	}
		
	//FUNCIONES PARA LA DESCARGA DE NOMINA\\
		//PERSONAL FIJOS\\
	function obtenerDatosFijos ($conf, $fijo, $LUNES){
		$fijos = [];
		while ($rowF = $fijo->fetch_assoc() ){
			 //CONSULTA DEL CARGO\\
			$Ncargo = $rowF['id_cargo'];
				$consulta_cargo = $conf->query("SELECT * FROM cargos WHERE id='$Ncargo'");
				$row_cargo = $consulta_cargo->fetch_assoc();
				$cargo = $row_cargo['cargo'];
			
			//CONSULTA DE RANGO Y SALARIO\\
				$rangobd=$rowF['rango'];
				if($rangobd>0){
				$rango=$conf->query("SELECT * FROM rangos WHERE id='$rangobd'");
				$row_rango=$rango->fetch_assoc();
				$salario=$row_rango['monto'];
				}else{
					$salarios=$conf->query("SELECT * FROM cargos WHERE cargo='$cargo'");
				$sal=$salarios->fetch_assoc();
				$salario=$sal['salario'];
				}
			 $ant=$rowF['antiguedad'];
			 $ant=$ant/100;
			 $hijobd=$rowF['hijos'];
			 $especialidad=$rowF['profesion'];
			 
				//CONSULTA DEL NIVEL DE PROFESIONALIZACION\\
				$pprof=$conf->query("SELECT * FROM espe WHERE nivel='$especialidad'");$rowprof=$pprof->fetch_assoc();
				$profbd=$rowprof['porcentaje'];
				 
			//ADICIONALES O BONOS\\
		$buscar_adi=$conf->query("SELECT monto,SUM(monto) FROM adicionales_nomina WHERE estado='ACTIVO' AND tipo='1'");
			$row_adi=$buscar_adi->fetch_assoc();
		$adicional=$row_adi['SUM(monto)']/2;//para la suma del pago
		
		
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
        
		$pagar = $asig - $deduc;

        // Almacenar los datos del empleado
				$fijos[] = [
				'nro_cuenta_bdv' => $rowF['nro_cuenta_bdv'],
				'rif_cedula' => $rowF['rif_cedula'],
				'nombres' => $rowF['nombres'],
				'apellidos' => $rowF['apellidos'],
				'cargo' => $cargo,
				'salario' => $salario,
				'sal_normal' => substr($sal_normal, 0, 4),
				'sueldo' => $pagar,
				'ant' => substr($ant, 0, 4),
				'prof' => substr($prof, 0, 5),
				'hijos' => $hijos,
				'asig' => $asig,
				'sso' => $sso,
				'pie' => $pie,
				'faov' => $faov,
				'fejp' => $fejp,
				'deduc' => $deduc,
				'neto' => $asig - $deduc,
				
			];
		}
		return $fijos;
	}
	
		//PERSONAL CONTRATADO\\
	function obtenerDatosContratado ($conf, $contratado, $LUNES){
		$contratados = [];
		WHILE($C=$contratado->fetch_assoc()){
			 //CONSULTA DEL CARGO\\
			$Ncargo = $C['id_cargo'];
				$consulta_cargo = $conf->query("SELECT * FROM cargos WHERE id='$Ncargo'");
				$row_cargo = $consulta_cargo->fetch_assoc();
				$cargo = $row_cargo['cargo'];
			
			//CONSULTA DE RANGO Y SALARIO\\
				$rangobd=$C['rango'];
				if($rangobd>0){
				$rango=$conf->query("SELECT * FROM rangos WHERE id='$rangobd'");
				$row_rango=$rango->fetch_assoc();
				$salario=$row_rango['monto'];
				}else{
					$salarios=$conf->query("SELECT * FROM cargos WHERE cargo='$cargo'");
				$sal=$salarios->fetch_assoc();
				$salario=$sal['salario'];
				}
			 $ant=$C['antiguedad'];
			 $ant=$ant/100;
			 $hijobd=$C['hijos'];
			 $especialidad=$C['profesion'];
			 
				//CONSULTA DEL NIVEL DE PROFESIONALIZACION\\
				$pprof=$conf->query("SELECT * FROM espe WHERE nivel='$especialidad'");$rowprof=$pprof->fetch_assoc();
				$profbd=$rowprof['porcentaje'];
				 
			//ADICIONALES O BONOS\\
		$buscar_adi=$conf->query("SELECT monto,SUM(monto) FROM adicionales_nomina WHERE estado='ACTIVO' AND tipo='1'");
			$row_adi=$buscar_adi->fetch_assoc();
		$adicional=$row_adi['SUM(monto)']/2;//para la suma del pago
		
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
        
		$pagar = $asig - $deduc;

        // Almacenar los datos del empleado
				$fijos[] = [
				'nro_cuenta_bdv' => $C['nro_cuenta_bdv'],
				'rif_cedula' => $C['rif_cedula'],
				'nombres' => $C['nombres'],
				'apellidos' => $C['apellidos'],
				'cargo' => $cargo,
				'salario' => $salario,
				'sal_normal' => substr($sal_normal, 0, 4),
				'sueldo' => $pagar,
				'ant' => substr($ant, 0, 4),
				'prof' => substr($prof, 0, 5),
				'hijos' => $hijos,
				'asig' => $asig,
				'sso' => $sso,
				'pie' => $pie,
				'faov' => $faov,
				'fejp' => $fejp,
				'deduc' => $deduc,
				'neto' => $asig - $deduc,
				
			];
		}
		return $fijos;
	}
	
	//CALCULOS PARA TOTALIZAR LOS MONTOS DE nomina\\
	function ObtenerTotales($conf, $general, $LUNES){
    $totales = [];
    
    // Inicializar las sumas
    $totalSueldos = 0;
    $totalAntiguedad = 0;
    $totalProfesionalizacion = 0;
    $totalHijos = 0;
    $totalBono = 0;
    $totalAPagar = 0;
	$totalsso=0;
	$totalPIE=0;
	$totalFAOV=0;
	$totalFEJP=0;
	$totalAsso=0;
	$totalAPIE=0;
	$totalAFAOV=0;
	$totalAFEJP=0;
	$totalAPORTE=0;
	$totalDEDUCCIONES=0;
	$totalCOMP=0;
    WHILE($total = $general->fetch_assoc()){
        $Ncargo = $total['id_cargo'];
				$consulta_cargo = $conf->query("SELECT * FROM cargos WHERE id='$Ncargo'");
				$row_cargo = $consulta_cargo->fetch_assoc();
				$cargo = $row_cargo['cargo'];
			
			//CONSULTA DE RANGO Y SALARIO\\
				$rangobd=$total['rango'];
				if($rangobd>0){
				$rango=$conf->query("SELECT * FROM rangos WHERE id='$rangobd'");
				$row_rango=$rango->fetch_assoc();
				$salario=$row_rango['monto'];
				}else{
					$salarios=$conf->query("SELECT * FROM cargos WHERE cargo='$cargo'");
				$sal=$salarios->fetch_assoc();
				$salario=$sal['salario'];
				}
			 $ant=$total['antiguedad'];
			 $ant=$ant/100;
			 $hijobd=$total['hijos'];
			 $especialidad=$total['profesion'];
			 
				//CONSULTA DEL NIVEL DE PROFESIONALIZACION\\
				$pprof=$conf->query("SELECT * FROM espe WHERE nivel='$especialidad'");$rowprof=$pprof->fetch_assoc();
				$profbd=$rowprof['porcentaje'];
				 
		//ADICIONALES O BONOS\\
		$buscar_adi=$conf->query("SELECT monto,SUM(monto) FROM adicionales_nomina WHERE estado='ACTIVO' AND tipo=1");
			$row_adi=$buscar_adi->fetch_assoc();
		$adicional=$row_adi['SUM(monto)']/2;//para la suma del pago
		
		$adi1=$conf->query("SELECT * FROM adicionales_nomina WHERE estado='ACTIVO' AND tipo=1");
			$row_adi1=$adi1->fetch_assoc();
			$des_adi1=$row_adi1['descripcion'];
			$monto_adi1=$row_adi1['monto'];
		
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

    // DEDUCCIONES
    $sso = substr(($SBV * 30 * (12/52) * 0.04 * $LUNES) / 2, 0, 4);
    $pie = substr(($SBV * 30 * (12/52) * 0.005 * $LUNES) / 2, 0, 4);
    $faov = substr(($Sintegral * 30 * 0.01) / 2, 0, 4);
    $fejp = substr(($SBV * 30 * 0.03) / 2, 0, 4);
    $deduc = substr($sso + $pie + $faov + $fejp, 0, 4);

	//APORTES
	$Asso = substr(($SBV * 30 * (12/52) * 0.04 * $LUNES) / 2, 0, 4);
	$Apie = substr(($SBV * 30 * (12/52) * 0.02 * $LUNES) / 2, 0, 4);
    $Afaov = substr(($Sintegral * 30 * 0.02) / 2, 0, 4);
    $Afejp = substr(($SBV * 30 * 0.03) / 2, 0, 4);
    $aporte = substr($Asso + $Apie + $Afaov + $Afejp, 0, 4);
	
    // Calcular el total a pagar
    $pagar = $asig - $deduc;

    // Almacenar los datos del empleado
    $totales[] = [
        'nro_cuenta_bdv' => $total['nro_cuenta_bdv'],
        'rif_cedula' => $total['rif_cedula'],
        'nombres' => $total['nombres'],
        'apellidos' => $total['apellidos'],
        'cargo' => $cargo,
        'salario' => $salario,
        'sal_normal' => substr($sal_normal, 0, 4),
        'sueldo' => $pagar,
        'ant' => substr($ant, 0, 4),
        'prof' => substr($prof, 0, 5),
        'hijos' => $hijos,
        'asig' => $asig,
        'sso' => $sso,
        'pie' => $pie,
        'faov' => $faov,
        'fejp' => $fejp,
        'deduc' => $deduc,
        'neto' => $asig - $deduc,
		'adi1' => $monto_adi1/2,
		'des_adi1' => $des_adi1,
    ];

    // Sumar a las variables totales
    $totalSueldos += $sueldo;
    $totalAntiguedad += $ant;
    $totalProfesionalizacion += $prof;
    $totalHijos += $hijos;
    $totalBono += $monto_adi1/2; 
    $totalAPagar += $asig;
	if($sso >= 1 AND $Asso >=1){
    $totalsso += $sso; 
    $totalPIE += $pie;
    $totalFAOV += $faov;
    $totalFEJP += $fejp;
    $totalDEDUCCIONES += $deduc;
	 
	$totalAsso += $Asso; 
    $totalAPIE += $Apie;
    $totalAFAOV += $Afaov;
    $totalAFEJP += $Afejp;
    $totalAPORTE += $aporte;

	}
       
	
    }

    // Devolver las sumas totales
    return [
        'totales' => $totales,
        'suma' => [
			'asso' => $totalAsso,
			'apie' => $totalAPIE,
			'afaov' => $totalAFAOV,
			'afejp' => $totalAFEJP,
			'aporte' => $totalAPORTE,
			
			'csso' => $totalsso,
			'cpie' => $totalPIE,
			'cfaov' => $totalFAOV,
			'cfejp' => $totalFEJP,
			'deducciones' => $totalDEDUCCIONES,
            'sueldos' => $totalSueldos,
            'antiguedad' => $totalAntiguedad,
            'profesionalizacion' => $totalProfesionalizacion,
            'hijos' => $totalHijos,
            'bono' => $totalBono,
            'a_pagar' => $totalAPagar,
        ]
    ];
}


		//PARAMETROS DE FIRMANTES NOMINA\\
		
	function Firmantes($bd) {
    $firmantes = [];

    // Consulta para el Superintendente
    $SuperI = $bd->query("SELECT * FROM beneficiarios WHERE tipo='EMPLEADO' AND estado='ACTIVO' AND id_cargo=1");
    if ($SuperI && $SuperI->num_rows > 0) {
        $res = $SuperI->fetch_assoc();
        $superIntendente = $res['nombres'] . " " . $res['apellidos'];
    } else {
        $superIntendente = "No disponible"; // Manejo de error
    }

    // Consulta para Recursos Humanos
    $RH = $bd->query("SELECT * FROM beneficiarios WHERE tipo='EMPLEADO' AND estado='ACTIVO' AND id_cargo=10");
    if ($RH && $RH->num_rows > 0) {
        $resp = $RH->fetch_assoc();
        $RecursosHumanos = $resp['nombres'] . " " . $resp['apellidos'];
    } else {
        $RecursosHumanos = "No disponible"; // Manejo de error
    }
	
	$ADM = $bd->query("SELECT * FROM beneficiarios WHERE tipo='EMPLEADO' AND estado='ACTIVO' AND id_cargo=9");
    if ($ADM && $ADM->num_rows > 0) {
        $admin = $ADM->fetch_assoc();
        $administrador = $admin['nombres'] . " " . $admin['apellidos'];
    } else {
        $administrador = "No disponible"; // Manejo de error
    }

    $firmantes = [
        'superIntendente' => $superIntendente,
        'RecursosHumanos' => $RecursosHumanos,
        'Administrador' => $administrador,
    ];

    return $firmantes;
}

		//ADICIONALES\\
	function adicionales($conf) {
    //$adi = [];
    
    // Inicializa arrays para almacenar múltiples resultados
    $adi1 = [];

    // Consulta para tipo 1
    $result_adi = $conf->query("SELECT * FROM adicionales_nomina WHERE estado='ACTIVO' AND tipo=1");
    if ($result_adi->num_rows >= 1) {
        while ($row_adi = $result_adi->fetch_assoc()) {
            $adi1[] = [
                'acronimo' => $row_adi['acronimo'],
                'descripcion' => $row_adi['descripcion'],
                'monto' => $row_adi['monto']
            ];
        }
    }
		$adi = [
        'adi1' => $adi1, // Ahora es un array de arrays
    ];

    return $adi;
}

