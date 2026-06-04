<?php
$fecha = isset($_GET['fecha']) ? $_GET['fecha'] : '';
$quincena = isset($_GET['quincena']) ? $_GET['quincena'] : '';
$LUNES = isset($_GET['lunes']) ? $_GET['lunes'] : '';

include("../login/logueado.php");
include("../funciones/funciones.php");

$timestamp = strtotime($fecha);

$numeroMes = date('n', $timestamp); // 'n' devuelve el número del mes sin ceros iniciales

// Arreglo de nombres de meses en español
$mesesEnEspanol = [
    1 => 'ENERO',
    2 => 'FEBRERO',
    3 => 'MARZO',
    4 => 'ABRIL',
    5 => 'MAYO',
    6 => 'JUNIO',
    7 => 'JULIO',
    8 => 'AGOSTO',
    9 => 'SEPTIEMBRE',
    10 => 'OCTUBRE',
    11 => 'NOVIEMBRE',
    12 => 'DICIEMBRE'
];

// Obtener el nombre del mes en español
$nombreMes = $mesesEnEspanol[$numeroMes];

?>
        
<html>
<head>
<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<script type="text/javascript" src="../funciones/funciones.js"></script>
<style type="text/css">
@media print {
    .no-imprimir {
        display: none;
    }
}
</style>
</head>

<body>
	<div class="container">
        <div class="imagenes"><img style="width: 130px; height: 130px;" src="logoS.jpg"></div>
        <div class="membrete">REPUBLICA BOLIVARIANA DE VENEZUELA<br>SERVICIO DE ADMINISTRACION TRIBUTARIA DEL MUNICIPIO EZEQUIEL ZAMORA<br>
		PUNTA DE MATA, EDO.MONAGAS<br>
		ADMINISTRACION<br>
		RIF: G-20012485-7<br><br>
		<?echo $quincena;?> QUINCENA DEL MES DE <?echo $nombreMes;?>
		</div>
        <div class="imagenes"><img style="width: 130px; height: 130px;" src="../entidad/logo_der.jpg"></div></div>
    </div>
<table class='tabla_lista'>
<thead>
<tr>
<td>JERARQUIA: 01 - ALTOS FUNCIONARIOS</td>
</tr>
</thead>
</table>
<table width="100%" class='tabla_lista' style="display:content;text-align:center;">
  <thead>
	<tr>
	<td>CEDULA</td>
	<td>NOMBRE COMPLETO</td>
	<td>CARGO</td>
	<td>SUELDO M</td>
	<td>SAL NOR</td>
	<td>SAL INT</td>
	<td>NDT</td>
	<td>SUELDO</td>
	<td>P. ANT</td>
	<td>P. PROF</td>
	<td>P. HIJOS</td>
	<?php
	$adicionales = adicionales($conf);
	$adi1 = $adicionales['adi1'];


    foreach ($adi1 as $bono) {
        echo "<td>" . htmlspecialchars($bono['acronimo']) . "</td>";
    }
?>
	<td>ASIG</td>
	<td>SSO</td>
	<td>PIE</td>
	<td>FAOV</td>
	<td>JEJP</td>
	<td>DESC</td>
	<td>DEDUC</td>
	<td>MONTO</td>
	</tr>
  </thead>
  <tbody>
 <? $DatosAltoMando= obtenerDatosAltoMando ($conf, $altomando, $LUNES);
	
	foreach ($DatosAltoMando as $row){
		//ARREGLO PARA AUTO COMPLETADO DE DIGITOS EN PREPARACION DEL TXT
		
		$rif_cedula = str_pad($row['rif_cedula'], 10, "0", STR_PAD_LEFT);
        $monto = str_pad(($row['sueldo'] * 100), 11, "0", STR_PAD_LEFT);
        $tipo_cuenta = substr($row['nro_cuenta_bdv'], 10, 1);
        $nombre_completo = quitar_acentos($row["nombres"] . " " . $row["apellidos"]);
        $nombre_completo2 = str_pad($nombre_completo, 40, " ", STR_PAD_RIGHT);
        $rif_cedula2 = str_pad($row["rif_cedula"], 8 , "0", STR_PAD_LEFT);
	 ?>
	 <form name="txt" method="POST" action="descargarN.php">
		<input name="empleado[]" type="text" value="<?echo "V" . $rif_cedula2 . $row["nro_cuenta_bdv"] . $monto . $nombre_completo2;?>" HIDDEN />
		<input name="tipo" type="text" value="DIRECTIVO" hidden />
  <tr>
    <td><?echo $row['rif_cedula']?></td>
	<td><?echo $row['nombres']." ".$row['apellidos'] . " (" . $row['contrato'] .")"?></td>
	<td><?echo $row['cargo']?></td>
	<td><?echo $row['salario']?></td>
	<td><?echo $row['sal_normal']?></td>
	<td><?echo $row['Sint']?></td>
	<td><?echo "15"?></td>
	<td><?echo $row['sueldo'] ?></td>
	<td><?echo $row['ant']?></td>
	<td><?echo $row['prof']?></td>
	<td><?echo $row['hijos']?></td>
	
	 <?php foreach ($row['adi1'] as $adi){ ?>
		<td><?php echo htmlspecialchars($adi); ?></td>
	<?php } ?>
		
	<td><?echo $row['asig']?></td>
	<td><?echo $row['sso']?></td>
	<td><?echo $row['pie']?></td>
	<td><?echo $row['faov']?></td>
	<td><?echo $row['fejp']?></td>
	<td><?echo "0.00"?></td>
	<td><?echo $row['deduc']?></td>
	<td><?echo $row['neto']?></td>
	
  </tr>
 <?}?>
  </tbody>
</table>
<input hidden type="submit" value="descargar" name="descarga" style="padding: 7px; margin-left: 7%; margin-top: 5px; background-color: #07f0077d; border-radius: 48%;font-style: oblique;font-size: small;
		outline: none; 
              cursor: pointer;" class="no-imprimir"
       onmouseover="this.style.borderColor='red'; this.style.backgroundColor='#f0f8ff';" 
       onmouseout="this.style.borderColor='#07f0077d'; this.style.backgroundColor='#07f0077d';">
	</form>
<hr>
<table class='tabla_lista'>
<thead>
<tr>
<td>JERARQUIA: 02 - PERSONAL DIRECTIVO</td>
</tr>
</thead>
</table>
<table width="100%" class='tabla_lista' style="display:content;text-align:center;">
  <thead>
	<tr>
	<td>CEDULA</td>
	<td>NOMBRE COMPLETO</td>
	<td>CARGO</td>
	<td>SUELDO M</td>
	<td>SAL NOR</td>
	<td>SAL INT</td>
	<td>NDT</td>
	<td>SUELDO</td>
	<td>P. ANT</td>
	<td>P. PROF</td>
	<td>P. HIJOS</td>
	<?php
	$adicionales = adicionales($conf);
	$adi1 = $adicionales['adi1'];


    foreach ($adi1 as $bono) {
        echo "<td>" . htmlspecialchars($bono['acronimo']) . "</td>";
    }
?>
	<td>ASIG</td>
	<td>SSO</td>
	<td>PIE</td>
	<td>FAOV</td>
	<td>JEJP</td>
	<td>DESC</td>
	<td>DEDUC</td>
	<td>MONTO</td>
	</tr>
  </thead>
  <tbody>
 <? $DatosGerentes= obtenerDatosGerentes ($conf, $gerencial, $LUNES);
	
	foreach ($DatosGerentes as $gerentes){
		//ARREGLO PARA AUTO COMPLETADO DE DIGITOS EN PREPARACION DEL TXT
		
		$rif_cedula = str_pad($gerentes['rif_cedula'], 10, "0", STR_PAD_LEFT);
        $monto = str_pad(($gerentes['sueldo'] * 100), 11, "0", STR_PAD_LEFT);
        $tipo_cuenta = substr($gerentes['nro_cuenta_bdv'], 10, 1);
        $nombre_completo = quitar_acentos($gerentes["nombres"] . " " . $gerentes["apellidos"]);
        $nombre_completo2 = str_pad($nombre_completo, 40, " ", STR_PAD_RIGHT);
        $rif_cedula2 = str_pad($gerentes["rif_cedula"], 8 , "0", STR_PAD_LEFT);
	 ?>
  <tr>
    <td><?echo $gerentes['rif_cedula']?></td>
	<td><?echo $gerentes['nombres']." ".$gerentes['apellidos'] . " (" . $gerentes['contrato'] .")"?></td>
	<td><?echo $gerentes['cargo']?></td>
	<td><?echo $gerentes['salario']?></td>
	<td><?echo $gerentes['sal_normal']?></td>
	<td><?echo $gerentes['Sint'];?></td>
	<td><?echo "15"?></td>
	<td><?echo $gerentes['sueldo'] ?></td>
	<td><?echo $gerentes['ant']?></td>
	<td><?echo $gerentes['prof']?></td>
	<td><?echo $gerentes['hijos']?></td>
	
	 <?php foreach ($gerentes['adi1'] as $adi){ ?>
		<td><?php echo htmlspecialchars($adi); ?></td>
	<?php } ?>

		
	<td><?echo $gerentes['asig']?></td>
	<td><?echo $gerentes['sso']?></td>
	<td><?echo $gerentes['pie']?></td>
	<td><?echo $gerentes['faov']?></td>
	<td><?echo $gerentes['fejp']?></td>
	<td><?echo "0.00"?></td>
	<td><?echo $gerentes['deduc']?></td>
	<td><?echo $gerentes['neto']?></td>
	
  </tr>
 <?}?>
  </tbody>
</table>
<HR>

<table class='tabla_lista'>
<thead>
<tr>
<td>JERARQUIA: 03 - PERSONAL EMPLEADO</td>
</tr>
</thead>
</table>
<table width="100%" class='tabla_lista' style="display:content;text-align:center;">
  <thead>
	<tr>
	<td>CEDULA</td>
	<td>NOMBRE COMPLETO</td>
	<td>CARGO</td>
	<td>SUELDO M</td>
	<td>SAL NOR</td>
	<td>SAL INT</td>
	<td>NDT</td>
	<td>SUELDO</td>
	<td>P. ANT</td>
	<td>P. PROF</td>
	<td>P. HIJOS</td>
	<?php
	$adicionales = adicionales($conf);
	$adi1 = $adicionales['adi1'];


    foreach ($adi1 as $bono) {
        echo "<td>" . htmlspecialchars($bono['acronimo']) . "</td>";
    }
?>
	<td>ASIG</td>
	<td>SSO</td>
	<td>PIE</td>
	<td>FAOV</td>
	<td>JEJP</td>
	<td>DESC</td>
	<td>DEDUC</td>
	<td>MONTO</td>
	</tr>
  </thead>
<tbody>
<?php
// Obtener los datos de los empleados
$empleadosDatos = obtenerDatosEmpleados($conf, $empleado, $LUNES);

// Mostrar los datos en la tabla
foreach ($empleadosDatos as $data) {
	
		//ARREGLO PARA AUTO COMPLETADO DE DIGITOS EN PREPARACION DEL TXT
		
		$rif_cedula = str_pad($data['rif_cedula'], 10, "0", STR_PAD_LEFT);
        $monto = str_pad(($data['sueldo'] * 100), 11, "0", STR_PAD_LEFT);
        $tipo_cuenta = substr($data['nro_cuenta_bdv'], 10, 1);
        $nombre_completo = quitar_acentos($data["nombres"] . " " . $data["apellidos"]);
        $nombre_completo2 = str_pad($nombre_completo, 40, " ", STR_PAD_RIGHT);
        $rif_cedula2 = str_pad($data["rif_cedula"], 8 , "0", STR_PAD_LEFT);
		
	?>
    <tr>
        <td><?php echo $data['rif_cedula']; ?></td>
        <td><?php echo $data['nombres'] . " " . $data['apellidos'] . " (" . $data['contrato'] .")"; ?></td>
        <td><?php echo $data['cargo']; ?></td>
        <td><?php echo $data['salario']; ?></td>
        <td><?php echo $data['sal_normal']; ?></td>
        <td><?php echo $data['Sint']; ?></td>
        <td><?php echo "15"; ?></td>
        <td><?php echo $data['sueldo']; ?></td>
        <td><?php echo $data['ant']; ?></td>
        <td><?php echo $data['prof']; ?></td>
        <td><?php echo $data['hijos']; ?></td>
		
		 <?php foreach ($data['adi1'] as $adi){ ?>
                    <td><?php echo htmlspecialchars($adi); ?></td>
                <?php } ?>

		
        <td><?php echo $data['asig']; ?></td>
        <td><?php echo $data['sso']; ?></td>
        <td><?php echo $data['pie']; ?></td>
        <td><?php echo $data['faov']; ?></td>
        <td><?php echo $data['fejp']; ?></td>
        <td><?php echo "0.00"; ?></td>
        <td><?php echo $data['deduc']; ?></td>
        <td><?php echo $data['neto']; ?></td>
    </tr>
<?php
}
?>

</tbody>
</table>
<HR>
<table class='tabla_lista'>
<thead>
<tr>
<td>JERARQUIA: 04 - PERSONAL OBRERO</td>
</tr>
</thead>
</table>
<table width="100%" class='tabla_lista' style="display:content;text-align:center;">
  <thead>
	<tr>
	<td>CEDULA</td>
	<td>NOMBRE COMPLETO</td>
	<td>CARGO</td>
	<td>SUELDO M</td>
	<td>SAL NOR</td>
	<td>SAL INT</td>
	<td>NDT</td>
	<td>SUELDO</td>
	<td>P. ANT</td>
	<td>P. PROF</td>
	<td>P. HIJOS</td>
	<?php
	$adicionales = adicionales($conf);
	$adi1 = $adicionales['adi1'];


    foreach ($adi1 as $bono) {
        echo "<td>" . htmlspecialchars($bono['acronimo']) . "</td>";
    }
?>
	<td>ASIG</td>
	<td>SSO</td>
	<td>PIE</td>
	<td>FAOV</td>
	<td>JEJP</td>
	<td>DESC</td>
	<td>DEDUC</td>
	<td>MONTO</td>
	</tr>
  </thead>
  <tbody>
<?php
// Obtener los datos de los empleados
$DatosObreros = obtenerDatosobreros($conf, $obrero, $LUNES);

// Mostrar los datos en la tabla
foreach ($DatosObreros as $obrero) {
	
		//ARREGLO PARA AUTO COMPLETADO DE DIGITOS EN PREPARACION DEL TXT
		
		$rif_cedula = str_pad($obrero['rif_cedula'], 10, "0", STR_PAD_LEFT);
        $monto = str_pad(($obrero['sueldo'] * 100), 11, "0", STR_PAD_LEFT);
        $tipo_cuenta = substr($obrero['nro_cuenta_bdv'], 10, 1);
        $nombre_completo = quitar_acentos($obrero["nombres"] . " " . $obrero["apellidos"]);
        $nombre_completo2 = str_pad($nombre_completo, 40, " ", STR_PAD_RIGHT);
        $rif_cedula2 = str_pad($obrero["rif_cedula"], 8 , "0", STR_PAD_LEFT);
		
	?>
	<tr>
        <td><?php echo $obrero['rif_cedula']; ?></td>
        <td><?php echo $obrero['nombres'] . " " . $obrero['apellidos'] . " (" . $obrero['contrato'] .")"; ?></td>
        <td><?php echo $obrero['cargo']; ?></td>
        <td><?php echo $obrero['salario']; ?></td>
        <td><?php echo $obrero['sal_normal']; ?></td>
        <td><?php echo $obrero['Sint']; ?></td>
        <td><?php echo "15"; ?></td>
        <td><?php echo $obrero['sueldo']; ?></td>
        <td><?php echo $obrero['ant']; ?></td>
        <td><?php echo $obrero['prof']; ?></td>
        <td><?php echo $obrero['hijos']; ?></td>
		
                <?php foreach ($obrero['adi1'] as $adi){ ?>
                    <td><?php echo htmlspecialchars($adi); ?></td>
                <?php } ?>

        <td><?php echo $obrero['asig']; ?></td>
        <td><?php echo $obrero['sso']; ?></td>
        <td><?php echo $obrero['pie']; ?></td>
        <td><?php echo $obrero['faov']; ?></td>
        <td><?php echo $obrero['fejp']; ?></td>
        <td><?php echo "0.00"; ?></td>
        <td><?php echo $obrero['deduc']; ?></td>
        <td><?php echo $obrero['neto']; ?></td>
    </tr>
<?php
}
?>
  </tbody>
</table>

<br>
<br>
<hr>
<DIV style="margin-left:5%; display:flex; text-align:CENTER;">
<?$resultado = ObtenerTotales($conf, $general, $LUNES);
$suma = $resultado['suma'];
$totalesrow= $resultado['totales'];
?>
<DIV>
<strong>SUMATORIA DE ASIGNACIONES</strong>
<table class="tabla_lista">
	<thead>
		<tr>
			<td>CONCEPTO</td>
			<td>MONTO</td>
		</tr>
	</thead>
	<tbody>
		<tr>
			<td>TOTAL EN SUELDOS</td>
			<td>Bs. S <?php echo number_format($suma['sueldos'], 2); ?></td>
		</tr>
		<tr>
			<td>TOTAL EN PRIMAS POR ANTIGUEDAD</td>
			<td>Bs. S <?php echo number_format($suma['antiguedad'], 2); ?></td>
		</tr>
		<tr>
			<td>TOTAL EN PRIMAS POR PROFESIONALIZACION</td>
			<td>Bs. S <?php echo number_format($suma['profesionalizacion'], 2); ?></td>
		</tr>
		<tr>
			<td>TOTAL EN PRIMAS POR HIJOS</td>
			<td>Bs. S <?php echo number_format($suma['hijos'], 2); ?></td>
		</tr>
		<?php
	$adicionales = adicionales($conf);
	$adicion = $adicionales['adi1'];
    foreach ($adicion as $bono) {?>
	<tr>
        <td>TOTAL EN BONO DE <?echo htmlspecialchars($bono['descripcion'])?></td>
		<td>Bs. S <?php echo number_format($suma['bono'], 2); ?></td>
	</tr>
    <?}?>
		<tr>
			<td>TOTAL A PAGAR</td>
			<td>Bs. S <?php echo number_format($suma['a_pagar'], 2); ?></td>
		</tr>
	</tbody>
</table>
</DIV>
<BR>
<DIV style="margin-left: 5%;">
<strong>CALCULO DE DEDUCCIONES</strong>
<table class="tabla_lista">
	<thead>
		<tr>
			<td>CONCEPTO</td>
			<td>MONTO</td>
		</tr>
	</thead>
	<tbody>
		<tr>
			<td>DEDUCCIONES DE S.S.O</td>
			<td>Bs. S <?php echo number_format($suma['csso'], 2); ?></td>
		</tr>
		<tr>
			<td>DEDUCCIONES DE P.I.E</td>
			<td>Bs. S <?php echo number_format($suma['cpie'], 2); ?></td>
		</tr>
		<tr>
			<td>DEDUCCIONES DE F.A.O.V</td>
			<td>Bs. S <?php echo number_format($suma['cfaov'], 2); ?></td>
		</tr>
		<tr>
			<td>DEDUCCIONES DE F.E.J.P</td>
			<td>Bs. S <?php echo number_format($suma['cfejp'], 2); ?></td>
		</tr>
		<tr>
			<td>TOTAL DE DEDUCCIONES</td>
			<td>Bs. S <?php echo number_format($suma['deducciones'], 2); ?></td>
		</tr>
	</tbody>
</table>
</div>
<BR>
<div style="margin-left: 5%;">
<strong>APORTE DE DEDUCCIONES</strong>
<table class="tabla_lista">
		
	<thead>
		<tr>
			<td>CONCEPTO</td>
			<td>MONTO</td>
		</tr>
	</thead>
	<tbody>
		<tr>
			<td>APORTE DE S.S.O</td>
			<td>Bs. S <?php echo number_format($suma['asso'], 2); ?></td>
		</tr>
		<tr>
			<td>APORTE DE P.I.E</td>
			<td>Bs. S <?php echo number_format($suma['apie'], 2); ?></td>
		</tr>
		<tr>
			<td>APORTE DE F.A.O.V</td>
			<td>Bs. S <?php echo number_format($suma['afaov'], 2); ?></td>
		</tr>
		<tr>
			<td>APORTE DE F.E.J.P</td>
			<td>Bs. S <?php echo number_format($suma['afejp'], 2); ?></td>
		</tr>
		<tr>
			<td>TOTAL DE APORTES</td>
			<td>Bs. S <?php echo number_format($suma['aporte'], 2); ?></td>
		</tr>
	</tbody>
</table>
</DIV>
</DIV>
<BR>
<table class="tabla_lista" style="margin-left: 5%;">
	<tbody>
		<tr>
			<td>TOTAL A PAGAR  </td>
			<td>Bs. S <?php echo number_format($suma['a_pagar'] - $suma['deducciones'], 2); ?></td>
		</tr>
	</tbody>
</table>
<br>
	<?php 
		$firmante = Firmantes($bd); // Llama a la función Firmantes y guarda el resultado en $Firmantes

		$rrhh = $firmante['RecursosHumanos'];
		$adm  = $firmante['Administrador'];
		$sup  = $firmante['superIntendente'];

		// Consulta unificada
		$sql = "SELECT 
					CASE 
						WHEN CONCAT(nombres, ' ', apellidos) = '$rrhh' THEN 'RecursosHumanos'
						WHEN CONCAT(nombres, ' ', apellidos) = '$adm'  THEN 'Administrador'
						WHEN CONCAT(nombres, ' ', apellidos) = '$sup'  THEN 'SuperIntendente'
					END AS cargo,
					id_beneficiario,
					CONCAT(nombres, ' ', apellidos) AS nombre_completo
				FROM beneficiarios
				WHERE CONCAT(nombres, ' ', apellidos) IN ('$rrhh', '$adm', '$sup')
				  AND tipo = 'EMPLEADO'
				  AND estado = 'ACTIVO'";

		$res = mysqli_query($bd, $sql);

		// Array para almacenar resultados
		$ids = [
			'RecursosHumanos' => null,
			'Administrador'   => null,
			'SuperIntendente' => null
		];

		// Recorrer resultados
		while($row = mysqli_fetch_assoc($res)){
			$cargo = $row['cargo'];
			$ids[$cargo] = $row['id_beneficiario'];

			// Imprimir cada resultado
			//echo $cargo . ": " . $row['nombre_completo'] . " (ID: " . $row['id_beneficiario'] . ")<br>";
		}

		$id_rrhh = $ids['RecursosHumanos'];
		$id_adm  = $ids['Administrador'];
		$id_sup  = $ids['SuperIntendente'];

		/*echo "<hr>";
		echo "ID Recursos Humanos: " . $id_rrhh . "<br>";
		echo "ID Administrador: " . $id_adm . "<br>";
		echo "ID SuperIntendente: " . $id_sup . "<br>";*/

		$sqlResol = "SELECT id_beneficiario, resolucion
					 FROM resoluciones
					 WHERE id_beneficiario IN ('$id_rrhh', '$id_adm', '$id_sup')";

		$resResol = mysqli_query($conf, $sqlResol);

		// Array para almacenar resultados
		$resoluciones = [
			'RecursosHumanos' => null,
			'Administrador'   => null,
			'SuperIntendente' => null
		];

		// Recorrer resultados
		while($row = mysqli_fetch_assoc($resResol)){
			if($row['id_beneficiario'] == $id_rrhh){
				$resoluciones['RecursosHumanos'] = $row['resolucion'];
			}
			if($row['id_beneficiario'] == $id_adm){
				$resoluciones['Administrador'] = $row['resolucion'];
			}
			if($row['id_beneficiario'] == $id_sup){
				$resoluciones['SuperIntendente'] = $row['resolucion'];
			}
		}
		/*
		echo "Resolución RRHH: " . $resoluciones['RecursosHumanos'] . "<br>";
		echo "Resolución Administrador: " . $resoluciones['Administrador'] . "<br>";
		echo "Resolución SuperIntendente: " . $resoluciones['SuperIntendente'] . "<br>";*/
	?>
	<div class="container">
        <div class="box">Realizado por el (la) Coordinador(a) de Recursos Humanos <br> <?php echo $firmante['RecursosHumanos']; ?> <br> Bajo Resolucion de <?php echo $resoluciones['RecursosHumanos']?><br><br><br><hr>FIRMA</div>
        <div class="box">Revisado por el (la) Administrador(a)<br> <?php echo $firmante['Administrador']; ?><br>Bajo Resolucion de <?php echo $resoluciones['Administrador']?><br><br><br><hr>FIRMA</div>
        <div class="box">Aprobado por el (la) Superintendente <br> <?php echo $firmante['superIntendente']; ?> <br> Bajo Resolucion de <?php echo $resoluciones['SuperIntendente']?><br><br><br><hr>FIRMA</div>
    </div>
<strong>
    
</strong>

	</div>
<br><hr>
	<form name="txt" method="POST" action="descargarN.php">
		<?$DatosFijos = obtenerDatosFijos($conf, $fijo, $LUNES);
			foreach($DatosFijos as $F){
				$rif_cedula = str_pad($F['rif_cedula'], 10, "0", STR_PAD_LEFT);
				$monto = str_pad(($F['neto'] * 100), 11, "0", STR_PAD_LEFT);
				$tipo_cuenta = substr($F['nro_cuenta_bdv'], 10, 1);
				$nombre_completo = quitar_acentos($F["nombres"] . " " . $F["apellidos"]);
				$nombre_completo2 = str_pad($nombre_completo, 40, " ", STR_PAD_RIGHT);
				$rif_cedula2 = str_pad($F["rif_cedula"], 8 , "0", STR_PAD_LEFT);
		?>
		<input name="PERSONAL[]" type="text" value="<?echo "V" . $rif_cedula2 . $F["nro_cuenta_bdv"] . $monto . $nombre_completo2;?>" hidden />
		
			<input name="tipo" type="text" value="FIJOS" hidden />
			<?}?>
			<input type="submit" value="NOMINA FIJOS" name="descarga" style="padding: 7px;margin-left: 7%; margin-top: 5px;background-color: #07f0077d; border-radius: 48%;font-style: oblique;font-size: small;
		outline: none; 
              cursor: pointer;" class="no-imprimir"
       onmouseover="this.style.borderColor='red'; this.style.backgroundColor='#f0f8ff';" 
       onmouseout="this.style.borderColor='#07f0077d'; this.style.backgroundColor='#07f0077d';">
	   
	</form>
	<form name="txt" method="POST" action="descargarN.php">
		<?$DatosContratados = ObtenerDatosContratado($conf,$contratado,$LUNES);
		foreach($DatosContratados as $C){
			$rif_cedula = str_pad($C['rif_cedula'], 10, "0", STR_PAD_LEFT);
			$monto = str_pad(($C['neto'] * 100), 11, "0", STR_PAD_LEFT);
			$tipo_cuenta = substr($C['nro_cuenta_bdv'], 10, 1);
			$nombre_completo = quitar_acentos($C["nombres"] . " " . $C["apellidos"]);
			$nombre_completo2 = str_pad($nombre_completo, 40, " ", STR_PAD_RIGHT);
			$rif_cedula2 = str_pad($C["rif_cedula"], 8 , "0", STR_PAD_LEFT);
		?>
		<input name="PERSONAL[]" type="text" value="<?echo "V" . $rif_cedula2 . $C["nro_cuenta_bdv"] . $monto . $nombre_completo2;?>" hidden />
		
			<input name="tipo" type="text" value="CONTRATADO" hidden />
		<?}?>
			<input type="submit" value="NOMINA CONTRATADOS" name="descarga" style="padding: 7px; margin-left: 7%; margin-top: 5px;background-color: #07f0077d; border-radius: 48%;font-style: oblique;font-size: small;
		outline: none; 
              cursor: pointer;" class="no-imprimir"
       onmouseover="this.style.borderColor='red'; this.style.backgroundColor='#f0f8ff';" 
       onmouseout="this.style.borderColor='#07f0077d'; this.style.backgroundColor='#07f0077d';">
	   
	</form>
</body>
</html>