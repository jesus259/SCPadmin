<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
include("../funciones/convertir_numeros.php");
$id_movimiento	= $_REQUEST['id_movimiento'];
$sql = "SELECT * FROM movimientos, beneficiarios
		WHERE movimientos.id_beneficiario = beneficiarios.id_beneficiario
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

<table width="800" align="center"> 
  <tr>
    <td colspan="4" align="center">
    <table width="100%" align="center">
  <tr>
    <td width="100" rowspan="2" align="center"><img src="../entidad/logo_izq.jpg" height="80"></td>
    <td width="379" rowspan="2" align="center"><strong>REPUBLICA BOLIVARIANA DE VENEZUELA<br>
        <?php echo sistema('razon_social') ;?><br>
        <?php echo sistema('ciudad') ;?>, EDO.<?php echo sistema('estado') ;?><br>
ADMINISTRACION<br>
RIF: <?php echo sistema('rif') ;?></strong></td>
    <td width="184" align="center" style="border: 1px solid #000; background-color:#CCC">
    <p style="text-align: center; font-size: 16px; font-weight:bold">COMPROBANTE</p></td>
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
    <table width="100%">
      <tr>
        <td colspan="2"><hr></td>
        </tr>
      <tr>
        <td width="20%"><strong>BENEFICIARIO:</strong></td>
        <td width="80%"><?php echo beneficiario($movimiento['id_beneficiario'],'completo'); ?></td>
      </tr>
      <tr>
        <td><strong>DIRECCION:</strong></td>
        <td><?php echo $movimiento['direccion']; ?></td>
      </tr>
      <tr>
        <td><strong>LA CANTIDAD DE:</strong></td>
        <td><?php echo convertir_numeros($total_movimiento["total_pagado"]);  ?></td>
      </tr>	
      <tr>
        <td><strong>POR CONCEPTO DE:</strong></td>
        <td><?php echo $movimiento['concepto']; ?></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td colspan="4" height="780px" valign="top">
    <table width="100%"  align='center'>
      <tr bgcolor="#CCCCCC">
        <td width='148'><b>SE.PR.AC.PA.GE.ES.SE</b></td>
        <td width='540'><p align="left"><b>PARTIDA</b></p></td>
        <td width='100'><p align="right"><b>MONTO</b></p></td>
        </tr>
      <?php

$sql = "SELECT * FROM movimientos_detalles WHERE id_movimiento = $id_movimiento ORDER BY id_detalle ASC";
$res = mysqli_query($bd,$sql);
				   
while($row=mysqli_fetch_array($res)){
echo "	<tr height='20'>
			<td align='left'><b>".formato_cod_partida(cod_partida($row["id_partida"]))."</b></td>
			<td align='left'>".recortar_texto(partida($row["id_partida"]),70)."</td>
			<td align='right'>".moneda($row["monto"],"SI")."</td>
			</tr>\n
			";		
			
		@$cantidad++;
		};
?>
      <tr>
        <td colspan='3' style="border-top: 1px solid #000"><p align="right"><strong>TOTAL A PAGAR: Bs. </strong><?php echo moneda($total_movimiento["total_movimiento"],"SI") ?></p></td>
        </tr>
    </table></td>
  </tr>
  
  <tr>
    <td colspan="4"></td>
  </tr>
</table>