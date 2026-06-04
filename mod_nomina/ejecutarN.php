<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
//$quincena="";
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
<?if(empty($_GET['ejecutar'])){?>
<form ACTION="ejecutarN.php" method="GET" name="formulario" id="formulario" onSubmit="return confirm('¿ESTA SEGURO QUE DESEA CONTINUAR?')" >
  <table width="400" align="center" class="tabla_formulario">
    <thead><tr>
      <td>EJECUTAR NOMINA</td>
    </tr></thead>
    <tr>
      <td align="center">&nbsp;</td>
	  
    </tr>
    <tr>
      <td align="center"><strong>FEHCA&nbsp;</strong>
        <input name="fecha" type="date" required/></td>
    </tr>
      <tr>
        <td align="center"><strong>QUINCENA</strong> &nbsp;
          <SELECT name="quincena" required />
		  <option value="PRIMERA">PRIMERA</option>
		  <option value="SEGUNDA">SEGUNDA</option>
		</select>
		</td>
      </tr>
      <tr>
        <td align="center"><strong>CANTIDAD DE LUNES</strong>
          <input name="lunes" type="number" required/></td>
      </tr>
        <tr>
          <td align="center">&nbsp;</td>
        </tr>
        <tfoot>
        <tr>
      <td align="center"><input name="ejecutar" type="submit" value="EJECUTAR"/></td>
    </tr></tfoot>
    </table>
</form>

<?}else{
	
	
$fecha = isset($_GET['fecha']) ? $_GET['fecha'] : '';
$quincena = isset($_GET['quincena']) ? $_GET['quincena'] : '';
$LUNES = isset($_GET['lunes']) ? $_GET['lunes'] : '';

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

//registrar el movimiento
	//BUSQUEDA DE ULTIMO MOVIMIENTO
		$nrobd=$bd->query("SELECT * FROM movimientos ORDER BY nro_movimiento DESC");
			$nro_row=$nrobd->fetch_assoc();
			$nro_movimiento=$nro_row['nro_movimiento']+1;
			$cedula_usu=$_SESSION[$bd_base.'_cedula_usu'];
			$concepto= "PAGO POR CONCEPTO DE ". $quincena . " QUINCENA DEL MES DE " . $nombreMes;
		$buscar_registro=$bd->query("SELECT * FROM movimientos WHERE concepto = '$concepto'");
			$id_movibd=$buscar_registro->fetch_assoc();$id_movi=$id_movibd['id_movimiento'];
if($buscar_registro->num_rows <> 1){		
	$movi=$bd->query("INSERT INTO movimientos(fecha_movimiento,fecha_oficio,id_departamento,nro_oficio,id_operacion,nro_movimiento,id_beneficiario,concepto,fecha_reg,cedula_usu) VALUES ('$fecha','$fecha','1','1','3','$nro_movimiento','1','$concepto','$fecha','$cedula_usu')");
}
		
	?>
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
	<div class="container">
		<div class="box">
			<?
				/*echo
				$id_sueldo."<br>".
				$id_prima_ant ."<br>".
				$id_prima_h_alt ."<br>".
				$id_primas_prof_emp ."<br>".
				$id_primas_prof_cont ."<br>".
				$id_primas_h_emp ."<br>".
				$id_primas_h_cont ."<br>".
				$id_complemento_emp ."<br>".
				$id_complemento_cont ."<br>".
				$id_comp_alim. "<br>".
				$id_sso."<hr>";*/
				
				$nivel1 = AltoMandoYDirectivo($conf, $todos);
					echo "<form method='POST'><input type='submit' name='ejecuta' value='EJECUTAR'/></form>";
				
				// Inicializar acumuladores
					$total_sueldo = 0;
					$total_antiguedad = 0;
					$total_profesionalizacion = 0;
					$total_hijos = 0;
					$total_sso = 0;
					$total_pie = 0;
					$total_faov = 0;
					$total_fejp = 0;
					$total_adi = 0;

					foreach ($nivel1 as $jerarquia1) {
						$movi_registrar = $id_movi;

						$sueldo = $jerarquia1['sueldo'];
						$antiguedad = $jerarquia1['ant'];
						$profesionalizacion = $jerarquia1['prof'];
						$hijos = $jerarquia1['hijos'];
						$sso = $jerarquia1['sso'];
						$pie = $jerarquia1['pie'];
						$faov = $jerarquia1['faov'];
						$fejp = $jerarquia1['fejp'];
						

						// Acumular los totales
						$total_sueldo += $sueldo;
						$total_antiguedad += $antiguedad;
						$total_profesionalizacion += $profesionalizacion;
						$total_hijos += $hijos;
						$total_sso += $sso;
						$total_pie += $pie;
						$total_faov += $faov;
						$total_fejp += $fejp;

						echo $jerarquia1['nombres'] . " " . $sueldo;
						
							foreach ($jerarquia1['adi1'] as $adi) {
								//echo " - " . $adi;
								$total_adi += $adi; // Sumar el valor de $adi
							}
						
						echo " " . $antiguedad . " " . $profesionalizacion . " " . $hijos . " " . $sso . " " . $pie . " " . $faov . " " . $fejp . "<br>";
						
					}
					

						if (isset($_POST['ejecuta'])) {
							$validar=$bd->query("SELECT * FROM movimientos_detalles WHERE id_movimiento='$movi_registrar'");
								if($validar->num_rows == 0){
							// Ejecución de insert por cada monto a guardar
							$insertar_detalles = $bd->query("INSERT INTO movimientos_detalles (id_movimiento,id_partida, base,por_retencion,monto) VALUES ('$movi_registrar','$id_sueldo', '0.00', NULL, '$total_sueldo'),('$movi_registrar','$id_prima_ant', '0.00', NULL, '$total_antiguedad'),('$movi_registrar','$id_primas_prof_emp', '0.00', NULL, '$total_profesionalizacion'),( '$movi_registrar','$id_primas_h_emp', '0.00', NULL, '$total_hijos'),('$movi_registrar','$id_sso', '0.00', NULL, '$total_sso'),('$movi_registrar','$id_faov', '0.00', NULL, '$total_faov'),('$movi_registrar','$id_fejp', '0.00', NULL, '$total_fejp'),('$movi_registrar','$id_pie', '0.00', NULL, '$total_pie')");
									
								if ($insertar_detalles) {
									echo "registrado con éxito";
								} else {
									echo "error en el registro";
								}
							}else{echo "<hr>LOS DETALLES DE NOMINA CORRESPONDIENTE YA HAN SIDO REGISTRADOS Y NO SE PUEDEN DUPLICAR<HR>";}
						}

					// Consulta para contar empleados activos
					$empleados = $bd->query("SELECT COUNT(*) as total FROM beneficiarios WHERE estado='ACTIVO' AND tipo='EMPLEADO' AND (id_cargo != '0' AND id_cargo IS NOT NULL)");
					$total_empleados = $empleados->fetch_assoc()['total'];

					// Consulta para obtener partidas y montos
					$partidas = $conf->query("SELECT partida, SUM(monto) as total_monto FROM adicionales_nomina WHERE tipo = '1' GROUP BY partida ");

					if ($partidas) {
						while ($row = $partidas->fetch_assoc()) {
							$partida = $row['partida'];
							$monto_total = $row['total_monto']/2;
							$monto = $monto_total * $total_empleados;
								$id_partida = $bd->query("SELECT * FROM partidas WHERE cod_partida='$partida'");
								$id_partida = $id_partida->fetch_assoc()['id_partida'];
								
							if (isset($_POST['ejecuta'])) {
								$validar = $bd->query("SELECT * FROM movimientos_detalles WHERE id_movimiento='$movi_registrar' AND id_partida='$id_partida'");
								if ($validar->num_rows == 0) {
									$insertar = $bd->query("INSERT INTO movimientos_detalles (id_movimiento,id_partida, base,por_retencion,monto) VALUES ('$movi_registrar','$id_partida', '0.00', NULL, '$monto')");
									
									if (!$insertar) {
										echo "Error al registrar partida $partida<br>";
									}
								}else{echo "<hr>LOS DETALLES DE NOMINA CORRESPONDIENTE YA HAN SIDO REGISTRADOS Y NO SE PUEDEN DUPLICAR<HR>";}
							}
							
							echo "<br>Total $partida: $monto -id_partida: $id_partida";
						}
					} else {
						echo "Error en consulta de partidas";
					}
					// Mostrar los totales
					echo "<hr>";
					echo "<br>Total Sueldo: $total_sueldo";
					echo "<br>Total Antigüedad: $total_antiguedad";
					echo "<br>Total Profesionalización: $total_profesionalizacion";
					echo "<br>Total Hijos: $total_hijos";
					echo "<br>Total SSO: $total_sso";
					echo "<br>Total PIE: $total_pie";
					echo "<br>Total FAOV: $total_faov";
					echo "<br>Total FEJP: $total_fejp";
					echo "<br>Total adicional: $total_adi";
			?>
		</div>
	</div>
<?
}?>
</body>
</html>