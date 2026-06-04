<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
include("../funciones/convertir_numeros.php");
$id_movimiento	= $_REQUEST['id_movimiento'];
$sql = "SELECT * FROM movimientos, beneficiarios, operaciones
		WHERE movimientos.id_beneficiario = beneficiarios.id_beneficiario
		AND movimientos.id_operacion = operaciones.id_operacion
		AND id_movimiento = $id_movimiento";

$movimiento = mysqli_fetch_array(mysqli_query($bd,$sql));
$total_movimiento = total_movimiento($id_movimiento);
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<link href="../main/estilo_doc.php" rel="stylesheet" type="text/css"/>
</head>

<body>

<table width="800"  align="center"> 
  <tr>
    <td colspan="4" align="center">
    <table width="100%"  align="center">
  <tr>
    <td width="100" rowspan="2" align="center"><img src="../entidad/logo_izq.jpg" height="80"></td>
    <td width="379" rowspan="2" align="center"><strong>REPUBLICA BOLIVARIANA DE VENEZUELA<br>
      <?php echo sistema('razon_social') ;?><br>
      <?php echo sistema('ciudad') ;?>, EDO.<?php echo sistema('estado') ;?><br>
    ADMINISTRACION<br>
    RIF: <?php echo sistema('rif') ;?></strong></td>
    <td width="184" align="center" style="border: 1px solid #000; background-color:#CCC">
    <p style="text-align: center; font-size: 16px; font-weight:bold"><?php echo $movimiento['operacion'] ;?></p></td>
    <td width="121" rowspan="2" align="center"><img src="../entidad/logo_der.jpg"  height="80"></td>
  </tr>
  <tr>
    <td align="center" style="border: 1px solid #000">
    <p style="text-align: center; font-size: 20px; font-weight:bold">
    <?php echo nro_movimiento($movimiento['id_movimiento']);?>
    </p>
    </td>
  </tr>
    </table></td>
  </tr>
    <tr height="30px">
      <td colspan="4" align="right"><?php echo strtoupper(sistema('ciudad').", ".fecha($movimiento['fecha_movimiento'],'largo'));?></td>
    </tr>
  <tr>
    <td colspan="4" align="center">
    <table width="100%" style="font-size:12px; border-top: 1px solid #000">
      <tr>
        <td width="20%"><strong>PAGUESE A LA ORDEN DE:</strong></td>
        <td width="80%"><?php echo beneficiario($movimiento['id_beneficiario'],'completo'); ?></td>
      </tr>
      <tr>
        <td><strong>DIRECCION:</strong></td>
        <td><?php echo $movimiento['direccion']; ?></td>
      </tr>
      <tr>
        <td><strong>LA CANTIDAD DE:</strong></td>
        <td><?php echo convertir_numeros($total_movimiento["total_movimiento"]);  ?></td>
      </tr>
      <tr>
        <td colspan='3' style="border-top: 1px solid #000"></td>	
      </tr>
      <tr>
        <td valign="top"><strong>POR CONCEPTO DE:</strong></td>
        <td><?php echo mayusculas($movimiento['concepto']); ?></td>
      </tr>
      <tr>
        <td>&nbsp;</td>	
      </tr>
    </table></td>
  </tr>
  <tr>
    <td colspan="4" height="700px" valign="top">
    <table width="100%"  align='center' style="font-size:12px">
      <tr bgcolor="#CCCCCC">
        <td width='148' style='border-top: 1px solid #000'><b>SE.PR.AC.PA.GE.ES.SE</b></td>
        <td width='540' style='border-top: 1px solid #000'><p align="left"><b>PARTIDA</b></p></td>
        <td width='100' style='border-top: 1px solid #000'><p align="right"><b>MONTO</b></p></td>
        </tr>
      <?php
//PARTIDAS PRESUPUESTARIAS

$sql = "SELECT * FROM movimientos_detalles, partidas
		WHERE id_movimiento = $id_movimiento
		AND movimientos_detalles.id_partida = partidas.id_partida
		AND partidas.tipo != 'RETENCION'
		ORDER BY id_detalle ASC";

$res = mysqli_query($bd,$sql);
				   
while($row=mysqli_fetch_array($res)){
echo "	<tr height='20'>
			<td align='left'><b>".formato_cod_partida($row["cod_partida"])."</b></td>
			<td align='left'>".recortar_texto(partida($row["id_partida"]),65)."</td>
			<td align='right'>".moneda(abs($row["monto"]),"SI")."</td>
			</tr>\n
			";		
			
		@$cantidad++;
		};
		
//RETENCIONES		
		
$sql = "SELECT * FROM movimientos_detalles, partidas
		WHERE id_movimiento = $id_movimiento
		AND movimientos_detalles.id_partida = partidas.id_partida
		AND partidas.tipo = 'RETENCION'
		ORDER BY id_detalle ASC";

$res = mysqli_query($bd,$sql);

$existe = mysqli_num_rows($res);

if($existe>0)
	{
	echo "<tr bgcolor='#CCCCCC'>
			<td width='148'></td>
			<td width='510'><strong>RETENCIONES</strong></td>
			<td width='130'></td>
			</tr>";
					   
	while($row=mysqli_fetch_array($res)){
	echo "	<tr height='20'>
				<td align='left'><b>".formato_cod_partida($row["cod_partida"])."</b></td>
				<td align='left'>".recortar_texto(partida($row["id_partida"]),70)."</td>
				<td align='right'>".moneda(abs($row["monto"]),"SI")."</td>
				</tr>\n
				";		
				
			@$cantidad++;
			};
	}
?>
      <tr>
        <td colspan='3' style="border-top: 1px solid #000"></td>
        </tr>
    </table></td>
  </tr>
  <tr height="30px">
    <td colspan='2' style="border-top: 1px solid #000"><p align="right"><strong>TOTAL A PAGAR: Bs. </strong><?php echo moneda(abs($total_movimiento["total_movimiento"]),"SI") ?></p></td>
  </tr>
  <tr>
    <td colspan="4">
    <table width="100%"   style="border-collapse:collapse ">
     <tr valign="bottom" style="font-size:10px; border: 1px solid #000">
    <td width="25%" align="center" style="border: 1px solid #000"><p><strong>ELABORADO POR</strong><br>
      <br><br><br>
      ___________________</br>
      <br>
      FECHA:   ___ / ___ / ___
    </p></td>
    <td width="25%" align="center" style="border: 1px solid #000"><p><strong>ADMINISTRACION</strong><br>
      <br><br><br>
      ___________________<br>
        <?php echo configuracion('firma_admon') ?><br>
FECHA:   ___ / ___ / ___ <br>
    </p></td>
    <td width="25%" align="center" style="border: 1px solid #000">
      <?php echo sistema('cargo_principal') ?>
	  <img src="mercado_firma.png" 
         alt="Firma del Superintendente" 
		 style="			
			 position: relative;
			 left: 20%;
			 transform: translateX(-50%);
			 width: 120px;/*bottom: -290px;*/
         ">
      ___________________<br>
      <?php echo configuracion('firma_principal') ?><br>      FECHA:   ___ / ___ / ___ </td>
    <td width="25%" align="center" style="border: 1px solid #000"><strong>RECIBE CONFORME</strong><br>
      <br><br><br>
      ___________________</br>
      <?php echo beneficiario($movimiento['id_beneficiario'],'rif_cedula'); ?><br>
    FECHA:   ___ / ___ / ___ </td>
  </tr>
    </table>
      </td>
  </tr>
</table>