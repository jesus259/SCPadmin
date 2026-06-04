<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
include("../funciones/convertir_numeros.php");

@$periodo_inicio = sistema('periodo_inicio');

//VALORES PREVIOS
@$id_banco = $_REQUEST['id_banco'];
$totales_banco = totales_banco($id_banco);

@$mes = $_REQUEST['mes'];
$numero_mes = numero_mes($mes);
@$fecha1 = periodo_mes($mes,'INICIO');
@$fecha2 = periodo_mes($mes,'FIN');
?>

<html>	
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

<link href="../main/estilo_doc.php" rel="stylesheet" type="text/css"/>
<script type="text/javascript" src="../funciones/funciones.js"></script>
</head>

<body>
<table width="800px" align="center" class="tabla_cabezal">
  <tr>
    <td width="102" rowspan="2" align="center"><img src="../entidad/logo_izq.jpg"  height="80"></td>
    <td width="299" rowspan="2" align="center"><strong>REPUBLICA BOLIVARIANA DE VENEZUELA<br>
      <?php echo sistema('razon_social') ;?><br>
      <?php echo sistema('ciudad') ;?>, EDO.<?php echo sistema('estado') ;?><br>
      ADMINISTRACION<br>
      RIF: <?php echo sistema('rif') ;?></strong></td>
    <td width="274" align="center" class="titulo">CONCILIACION BANCARIA</td>
    <td width="125" rowspan="2" align="center"><img src="../entidad/logo_der.jpg"  height="80"></td>
  </tr>
  <tr>
    <td class="subtitulo"><strong><?php echo bancos($id_banco,'banco'); ?></strong><br>
      <strong>NRO. CUENTA:</strong> <?php echo bancos($id_banco,'nro_cuenta'); ?><br>
      <strong>PERIODO:</strong> <?php echo $mes." ".sistema('periodo'); ?></td>
  </tr>
    <tr height="15px">
    <td colspan="4" align="right"><br><?php echo strtoupper(sistema('ciudad').". ".fecha('hoy','largo'));?></td>
  </tr>
</table>
<br>
<table width='800px' align='center' class="tabla_lista">
  <thead>
    <tr>
      <td width="9%"><strong>EMISION</strong></td>
      <td width="17%"><p align="left"><b>REFERENCIA</b></p></td>
      <td width="38%"><p align="left"><b>DESCRIPCION</b></p></td>
      <td width="12%"><p align="center"><b>SEGUN LIBRO</b></p></td>
      <td width="12%"><b>SEGUN BANCO</b></td>
    </tr>
  </thead>
  <tr height='20'>
    <td align='center'></td>
    <td align='left'></td>
    <td align='left'><strong>SALDOS</strong></td>
    <td align='right'><?php
	
	// SALDO SEGUN LIBRO ----------------------------------------------------------------------------------
	
	$saldo_libro = 0;	
	$sql_saldo_libro = "SELECT SUM(pagos.monto) AS saldo_libro FROM pagos, bancos
			WHERE pagos.id_banco = bancos.id_banco
			AND pagos.id_banco = $id_banco 
			AND pagos.fecha_emision BETWEEN '$periodo_inicio' AND '$fecha2'
			ORDER BY pagos.fecha_emision, pagos.id_pago ASC";
		
	$res = mysqli_query($bd, $sql_saldo_libro);
	$array = mysqli_fetch_array($res);
	$saldo_libro = $array['saldo_libro'];
	echo moneda($saldo_libro,'SI','NO');
	
	//---------------------------------------------------------------------------------------------------
	
	?></td>
    <td align='right'>
	<?php

	 // SALDO SEGUN BANCO ----------------------------------------------------------------------------
	
	 $saldo_banco = formato_moneda($_REQUEST['saldo_banco'],"AMERICANO");
	 $saldo_total_banco = $saldo_banco;
	 echo moneda($saldo_banco,'SI','NO')		 
	
	 // -----------------------------------------------------------------------------------------------

	?>
     </td>
  </tr>
  <?php	

$sql = "SELECT * FROM pagos, bancos
		WHERE pagos.id_banco = bancos.id_banco
		AND pagos.id_banco = $id_banco 
		AND pagos.fecha_emision BETWEEN '$periodo_inicio' AND '$fecha2'
		AND (pagos.fecha_cobro > '$fecha2' OR pagos.fecha_cobro IS NULL	)	
		ORDER BY pagos.fecha_emision, pagos.id_pago ASC";	

//echo "<strong>CODIGO SQL: </strong>".$sql."<br>";
	
$cantidad = 0;
$transito = 0; 

$res = mysqli_query($bd,$sql);		
while(@$row=mysqli_fetch_array($res)){

$id_pago = $row["id_pago"];
$id_movimiento = pago_tiene_mov($id_pago);

@$transito += $row["monto"];
if($row["fecha_emision"]>=$fecha1)
	{	
	echo "<tr>
			<td align='center'>".fecha($row["fecha_emision"],'corto')."</td>
			<td align='left'>".tipo_pago_abreviado($row['tipo'])." (".$row['referencia'].")</td>
			<td align='left'>".$row['descripcion']."</td>
			<td align='left'></td>	
			<td align='right'>".moneda($row['monto'],"SI","NO")."</td>	
		</tr>\n
				";
	@$cantidad++;
	}
};
@$saldo_total_banco += $transito;
?>
  
 <!-- MONTO EN TRANSITO --> 
  <tr>
    <td colspan="2">&nbsp;</td>
    <td align="left"><strong>MONTO TOTAL EN TRANSITO</strong></td>
    <td align="right">&nbsp;</td>
    <td align="right"><?php echo moneda($transito,"SI","NO") ?></td>
  </tr>
  <tfoot>
    <tr>
      <td colspan="3"><p align='left'><?php echo "&nbsp;<strong>".$cantidad. " PAGOS EN TRANSITO</strong>"?></p></td>
      <td align="right"><?php	echo moneda($saldo_libro,'SI','NO');?></td>
      <td align="right"><?php echo moneda($saldo_total_banco,"SI","NO") ?></td>
    </tr>
  </tfoot>
</table>
<br>
<table width="800px" align="center" class="tabla_firma">
  <tr valign="bottom">
    <td align="left" valign="top"><?php
		if(abs($transito)>0){
			echo "<strong>TOTAL EN TRANSITO: </strong>".convertir_numeros($transito)."<br><br>";
			}

		if($saldo_libro==$saldo_total_banco){
			
			//INSERTAR UNA CONCILIACION --------------------------------------------------
			$numero_mes = numero_mes($mes);
			$sql_conciliacion = "SELECT * FROM conciliaciones WHERE id_banco = $id_banco AND numero_mes = $numero_mes";
			$res_conciliacion = mysqli_query($bd, $sql_conciliacion);	
			
			if(mysqli_num_rows($res_conciliacion)==0)
				{
				mysqli_query($bd, "INSERT INTO conciliaciones (id_banco, numero_mes, saldo)
								VALUES ('$id_banco','$numero_mes','$saldo_banco')");
				}

			//----------------------------------------------------------------------------			

			echo "<strong>SALDO CONCILIADO: </strong>".convertir_numeros($saldo_libro);
			}
		else{
			$diferencia=$saldo_libro-$saldo_total_banco;
			echo "<strong>ATENCION: </strong>EXISTE UNA DIFERENCIA ENTRE EL LIBRO Y EL BANCO DE BS. <strong>
			".moneda($diferencia,'NO','SI')."</strong>";
			}		
		 ?></td>
    <td width="25%" align="center"><strong>ELABORADO POR</strong><br>
      <br>
      ___________________</br>
      <br>
      FECHA:   ___ / ___ / ___ </td>
    <td width="25%" align="center"><strong>ADMINISTRACION</strong><br>
      <br>
      ___________________<br>
      <?php //echo configuracion('firma_admon') ?><br>
      FECHA:   ___ / ___ / ___ </td>
  </tr>
</table>
<p>&nbsp;</p>
</body> 
</html>