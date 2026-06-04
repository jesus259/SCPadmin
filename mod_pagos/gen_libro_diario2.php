<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
include("../funciones/convertir_numeros.php");
require_once('../TCPDF/tcpdf.php');

//@$periodo_inicio = sistema('periodo_inicio');
//@$id_banco = $_REQUEST['id_banco'];

@$periodo_inicio = sistema('periodo_inicio');

//VALORES PREVIOS
@$id_banco = $_REQUEST['id_banco'];
$totales_banco = totales_banco($id_banco);

@$mes = $_REQUEST['mes'];
@$fecha1 = periodo_mes($mes,'INICIO');
@$fecha2 = periodo_mes($mes,'FIN');

if (isset($_POST['generar_todos'])) {
    $meses = [
        "ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO",
        "JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE"
    ];

    $outputDir = __DIR__ . "/pdfs";
    if (!is_dir($outputDir)) {
        mkdir($outputDir, 0777, true);
    }
    $pdfFiles = [];
    foreach ($meses as $mes) {
        $fecha1 = periodo_mes($mes,'INICIO');
        $fecha2 = periodo_mes($mes,'FIN');
          error_reporting(E_ERROR | E_PARSE); // evita notices

        // Crear PDF
        $pdf = new TCPDF();
		//$pdf = new TCPDF('L', 'mm', array(245, 290), true, 'UTF-8', false);
        $pdf->AddPage();
        $pdf->SetFont('helvetica','',10);

        // Capturar tu HTML original
        ob_start();
        ?>
<style>
*	{
	font-family: Tahoma;	
	font-size: 7px;
	}

table
	{
	border-spacing: 0px;
	border-collapse: collapse;
	}
		
hr	{
	color: #000;
	background-color: #1f1f1f;
	height: 1px;
	border: 0px;
	}
	
.titulo {
		border: 1px #000 solid;
		background-color: #c0c0c0;
		font-size: 8px;
		font-weight: bold;
		}
		
.subtitulo {
		border: 1px #000 solid;
		padding: 5px;
		}	

.tabla_lista{
	border-collapse: collapse;
	border: 1px #000 solid ;
}

.tabla_lista thead tr{
	height: 25px;
	background-color: #c0c0c0;
	}

.tabla_lista thead td{
	font-size: 9px;
	font-weight: bold;
	text-align: center;
	}

.tabla_lista tbody tr{
	height: 40px;
	}

.tabla_lista tbody tr:hover {	
	background-color: #e0e0e0;
	}

.tabla_lista tbody td{
	border-bottom: 1px #c0c0c0 solid;
	padding: 2px;
	padding-left: 5px;
	padding-right: 5px;
	}

.tabla_lista tfoot tr{
	background-color: #e0e0e0;
	}

.tabla_lista tfoot td{
	font-weight: bold;
	padding: 4px;
	}
	
.tabla_firma td{
	border: 1px #000 solid; 
	padding: 5px;
	}
	
body,th,tr,td,textarea
	{	
	font-size: 7px;
	font-weight: normal;
	}
</style>
                <table width="800px" align="center">
              <tr>
                <td width="100px" rowspan="2" align="center"><img src="../entidad/logo_izq.jpg"  height="80"></td>
                <td width="180px" rowspan="2" align="center"><strong>REPUBLICA BOLIVARIANA DE VENEZUELA<br>
                  <?php echo sistema('razon_social') ;?><br>
                  <?php echo sistema('ciudad') ;?>, EDO.<?php echo sistema('estado') ;?><br>
                  ADMINISTRACION<br>
                  RIF: <?php echo sistema('rif') ;?></strong></td>
                <td width="150px" align="center" class="titulo">
                 LIBRO DIARIO</td>
                <td width="100px" rowspan="2" align="center"><img src="../entidad/logo_der.jpg"  height="80"></td>
              </tr>
              <tr>
                <td class="subtitulo"><strong><?php echo bancos($id_banco,'banco'); ?></strong><br>
                  <strong>NRO. CUENTA:</strong> <?php echo bancos($id_banco,'nro_cuenta'); ?><br>
                  <strong>PERIODO:</strong> <?php echo $mes." ".sistema('periodo'); ?><br>
                  <strong>SALDO ANTERIOR: Bs</strong>
                  <?php
		          $dia_anterior = resta_fecha($fecha1,'day',1);
		  
			        if($fecha1 == $periodo_inicio){
				        $sql_saldo_anterior = "SELECT SUM(pagos.monto) AS saldo_anterior, pagos.tipo FROM pagos, bancos 
				        WHERE pagos.id_banco = bancos.id_banco
				        AND pagos.id_banco = $id_banco 
				        AND pagos.tipo = 'SALDO INICIAL'";
				        }
			        else{
				        $sql_saldo_anterior = "SELECT SUM(pagos.monto) AS saldo_anterior FROM pagos, bancos 
				        WHERE pagos.id_banco = bancos.id_banco
				        AND pagos.id_banco = $id_banco 
				        AND pagos.fecha_emision BETWEEN '$periodo_inicio' AND '$dia_anterior'
				        AND pagos.fecha_cobro BETWEEN '$periodo_inicio' AND '$dia_anterior'
				        AND pagos.estado <> 'TRANSITO'
				        ORDER BY pagos.fecha_emision, pagos.id_pago ASC";
				        }
				
			        $res = mysqli_query($bd, $sql_saldo_anterior);
			        $array = mysqli_fetch_array($res);
			        echo formato_moneda($array['saldo_anterior'],"ITALIANO");
			        ?></td>
              </tr>
                <tr height="15px">
   		        <td colspan="4" align="right"><br><?php echo strtoupper(sistema('ciudad').". ".fecha('hoy','largo'));?></td>
				</tr>
               <hr>
            </table>
			
            <table width='600px' align='center' class='tabla_lista'>
              <thead><tr>
                <td width="80px"><strong>FECHA</strong></td>
                <td width="100px"><b>REFERENCIA</b></td>
                <td width="150px" align="left"><b>DESCRIPCION</b></td>
                <td width="20px"></td>
                <td width="70px"><b>DEBE</b></td>
                <td width="70px"><b>HABER</b></td>
                <td width="70px"><b>SALDO</b></td>
              </tr>
              </thead>
			  <tbody width="600px">
            <?php	
		
            $sql = "SELECT * FROM pagos, bancos
		            WHERE pagos.id_banco = bancos.id_banco
		            AND pagos.id_banco = $id_banco 
		            AND pagos.fecha_emision BETWEEN '$periodo_inicio' AND '$fecha2'
		            ORDER BY pagos.fecha_emision, pagos.id_pago ASC";	

            //echo "<strong>CODIGO SQL: </strong>".$sql."<br>";

            $cantidad = 0;
            $suma_pagos = 0; 

            $res = mysqli_query($bd,$sql);		
            while(@$row=mysqli_fetch_array($res)){

            $id_pago = $row["id_pago"];
            $id_movimiento = pago_tiene_mov($id_pago);

            if($id_movimiento > 0){
	            $movimiento = @mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM movimientos WHERE id_movimiento = $id_movimiento"));
	            $concepto = "<a href='../mod_pagos/reg_pago1.php?id_movimiento=".$movimiento["id_movimiento"]."'>
				            <strong>".op($movimiento["id_operacion"])." ".$movimiento["nro_movimiento"]."</strong></a>";
	            }
            else{
	            $concepto = $row['tipo'];
	            }
            @$suma_pagos += $row["monto"];
            if($row["fecha_emision"]>=$fecha1)
	            {	
			?>
					<tr style=" border-bottom:1px solid #cccccc;">
			            <td width='80' align='center' style=" border-bottom:1px solid #cccccc;"><? echo fecha($row["fecha_emision"],'corto'); ?></td>
			            <td width='100' align='left' style=" border-bottom:1px solid #cccccc;"><? echo tipo_pago_abreviado($row['tipo'])." (". $row['referencia'].")";?></td>
			            <td width='150' style=" border-bottom:1px solid #cccccc;" colspan="2" align='left'><? echo $row['descripcion'] ?></td>
						<td width="26px" style=" border-bottom:1px solid #cccccc;"></td>
			            <td width='70' align='right' style=" border-bottom:1px solid #cccccc;"><? if($row["monto"]>0){echo moneda($row["monto"],"SI","NO");} ?></td>
			            <td width='70' align='right' style=" border-bottom:1px solid #cccccc;"><? if($row["monto"]<0){echo moneda($row["monto"],"SI","NO");} ?></td>
			            <td width='70' align='right' style=" border-bottom:1px solid #cccccc;"><? echo moneda($suma_pagos,"SI","NO");?></td>		
		            </tr><?
	            @$cantidad++;
	            }
            };
            ?>
			</tbody>
              <tfoot><tr><hr>
                <td colspan="3"><?php echo $cantidad. " REGISTROS"?></td>
                <td colspan="4" align="right"><?php echo "Bs. ".moneda($suma_pagos,"SI") ?></td>
              </tr></tfoot>
            </table>
            <br><br>
			
<table border="1" cellpadding="3" cellspacing="0" width="540" align="center" class="tabla_firma">
  <tbody>
    <tr>
      <td width="280" align="left">
        <b>SALDO DISPONIBLE EN LETRAS: </b><?php echo convertir_numeros($suma_pagos); ?>
      </td>
      <td width="130" align="center">
        <strong>ELABORADO POR</strong><br><br>
        ___________________<br><br>
        FECHA:   ___ / ___ / ___
      </td>
      <td width="130" align="center">
        <strong>ADMINISTRACION</strong><br><br>
        ___________________<br>
        <?php //echo configuracion('firma_admon'); ?><br>
        FECHA:   ___ / ___ / ___
      </td>
    </tr>
  </tbody>
</table>


        <?php
        $html = ob_get_clean();

        $pdf->writeHTML($html, true, false, true, false, '');
        $fileName = $outputDir."/libro_diario_{$id_banco}_{$mes}.pdf";
        $pdf->Output($fileName, "F");
        $pdfFiles[] = $fileName;

    }
    // Crear ZIP
    $zipName = $outputDir."/libros_diarios_{$id_banco}.zip";
    $zip = new ZipArchive();
    if ($zip->open($zipName, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
        foreach ($pdfFiles as $file) {
            if (file_exists($file)) {
                $zip->addFile($file, basename($file));
            }
        }
        $zip->close();

        // Descargar ZIP
        if (file_exists($zipName)) {
            // Limpia cualquier salida previa
            ob_end_clean();

            header('Content-Type: application/zip');
            header('Content-Disposition: attachment; filename="'.basename($zipName).'"');
            header('Content-Length: ' . filesize($zipName));

            flush();
            readfile($zipName);
            exit;
        } else {
            echo "Error: el archivo ZIP no se creó correctamente.";
        }
    }
}
?>
<html>	
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<link href="../main/estilo_doc.php" rel="stylesheet" type="text/css"/>
</head>

<body>

<table width="800px" align="center">
      <tr>
        <td width="102" rowspan="2" align="center"><img src="../entidad/logo_izq.jpg"  height="80"></td>
        <td width="299" rowspan="2" align="center"><strong>REPUBLICA BOLIVARIANA DE VENEZUELA<br>
          <?php echo sistema('razon_social') ;?><br>
          <?php echo sistema('ciudad') ;?>, EDO.<?php echo sistema('estado') ;?><br>
          ADMINISTRACION<br>
          RIF: <?php echo sistema('rif') ;?></strong></td>
        <td width="274" align="center" class="titulo">
         LIBRO DIARIO</td>
        <td width="125" rowspan="2" align="center"><img src="../entidad/logo_der.jpg"  height="80"></td>
      </tr>
      <tr>
        <td class="subtitulo"><strong><?php echo bancos($id_banco,'banco'); ?></strong><br>
          <strong>NRO. CUENTA:</strong> <?php echo bancos($id_banco,'nro_cuenta'); ?><br>
          <strong>PERIODO:</strong> <?php echo $mes." ".sistema('periodo'); ?><br>
          <strong>SALDO ANTERIOR:</strong>
          <?php
		  $dia_anterior = resta_fecha($fecha1,'day',1);
		  
			if($fecha1 == $periodo_inicio){
				$sql_saldo_anterior = "SELECT SUM(pagos.monto) AS saldo_anterior, pagos.tipo FROM pagos, bancos 
				WHERE pagos.id_banco = bancos.id_banco
				AND pagos.id_banco = $id_banco 
				AND pagos.tipo = 'SALDO INICIAL'";
				}
			else{
				$sql_saldo_anterior = "SELECT SUM(pagos.monto) AS saldo_anterior FROM pagos, bancos 
				WHERE pagos.id_banco = bancos.id_banco
				AND pagos.id_banco = $id_banco 
				AND pagos.fecha_emision BETWEEN '$periodo_inicio' AND '$dia_anterior'
				AND pagos.fecha_cobro BETWEEN '$periodo_inicio' AND '$dia_anterior'
				AND pagos.estado <> 'TRANSITO'
				ORDER BY pagos.fecha_emision, pagos.id_pago ASC";
				}
				
			$res = mysqli_query($bd, $sql_saldo_anterior);
			$array = mysqli_fetch_array($res);
			echo formato_moneda($array['saldo_anterior'],"ITALIANO");
			?></td>
      </tr>
        <tr height="15px">
   		<td colspan="4" align="right"><br><?php echo strtoupper(sistema('ciudad').". ".fecha('hoy','largo'));?></td>
 	  </tr>
    </table><br>

<table width='800px' align='center' class='tabla_lista'>
  <thead><tr>
    <td width="9%"><strong>FECHA</strong></td>
    <td width="17%"><p align="left"><b>REFERENCIA</b></p></td>
    <td width="38%"><p align="left"><b>DESCRIPCION</b></p></td>
    <td width="12%"><p align="center"><b>DEBE</b></p></td>
    <td width="12%"><p align="center"><b>HABER</b></p></td>
    <td width="12%"><p align="center"><b>SALDO</b></p></td>
  </tr>
  </thead>
<?php	
		
$sql = "SELECT * FROM pagos, bancos
		WHERE pagos.id_banco = bancos.id_banco
		AND pagos.id_banco = $id_banco 
		AND pagos.fecha_emision BETWEEN '$periodo_inicio' AND '$fecha2'
		ORDER BY pagos.fecha_emision, pagos.id_pago ASC";	

//echo "<strong>CODIGO SQL: </strong>".$sql."<br>";

$cantidad = 0;
$suma_pagos = 0;  

$res = mysqli_query($bd,$sql);		
while(@$row=mysqli_fetch_array($res)){

$id_pago = $row["id_pago"];
$id_movimiento = pago_tiene_mov($id_pago);

if($id_movimiento > 0){
	$movimiento = @mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM movimientos WHERE id_movimiento = $id_movimiento"));
	$concepto = "<a href='../mod_pagos/reg_pago1.php?id_movimiento=".$movimiento["id_movimiento"]."'>
				<strong>".op($movimiento["id_operacion"])." ".$movimiento["nro_movimiento"]."</strong></a>";
	}
else{
	$concepto = $row['tipo'];
	}
@$suma_pagos += $row["monto"];
if($row["fecha_emision"]>=$fecha1)
	{	
	echo "<tbody><tr>
			<td align='center'>".fecha($row["fecha_emision"],'corto')."</td>
			<td align='left'>".tipo_pago_abreviado($row['tipo'])." (".$row['referencia'].")</td>
			<td align='left'>".$row['descripcion']."</td>
			<td align='right'>";if($row["monto"]>0){echo moneda($row["monto"],"SI","NO");} echo "</td>
			<td align='right'>";if($row["monto"]<0){echo moneda($row["monto"],"SI","NO");} echo "</td>
			<td align='right'>".moneda($suma_pagos,"SI","NO")."</td>		
		</tr></tbody>\n
				";
	@$cantidad++;
	}
};
?>
  <tfoot><tr>
    <td colspan="3"><?php echo $cantidad. " REGISTROS"?></td>
    <td colspan="3" align="right"><?php echo "Bs. ".moneda($suma_pagos,"SI") ?></td>
  </tr></tfoot>
</table>
<br>
<table width="800px" align="center" class="tabla_firma">
      <tr>
        <td align="left" valign="top">
        <b>SALDO DISPONIBLE EN LETRAS: </b><?php echo convertir_numeros($suma_pagos); ?></td>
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
</body> 
</html>