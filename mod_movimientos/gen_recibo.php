<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
include("../funciones/convertir_numeros.php");
$id_movimiento	= $_REQUEST['id_movimiento'];
$total_movimiento = total_movimiento($id_movimiento);

$sql = "SELECT * FROM movimientos, beneficiarios
		WHERE movimientos.id_beneficiario = beneficiarios.id_beneficiario
		AND id_movimiento = $id_movimiento";

$movimiento = mysqli_fetch_array(mysqli_query($bd,$sql));
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<link href="../main/estilo_doc.php" rel="stylesheet" type="text/css"/>
</head>

<body>

<table width="800" align="center" style="font-size:12px"> 
  <tr>
    <td align="center">
    <table width="100%"  align="center"   style="font-size:12px">
  <tr>
    <td width="100" rowspan="2" align="center"><img src="../entidad/logo_izq.jpg" height="80"></td>
    <td width="379" rowspan="2" align="center"><strong>REPUBLICA BOLIVARIANA DE VENEZUELA<br>
        <?php echo sistema('razon_social') ;?><br>
        <?php echo sistema('ciudad') ;?>, EDO.<?php echo sistema('estado') ;?><br>
ADMINISTRACION<br>
RIF: <?php echo sistema('rif') ;?></strong></td>
    <td width="184" align="center" style="border: 1px solid #000; background-color:#CCC">
    <p style="text-align: center; font-size: 16px; font-weight:bold">RECIBO DE PAGO</p></td>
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
    <tr>
      <td align="center"><hr></td>
    </tr>
  <tr>
    <td align="center">
    <table width="100%">
      <tr>
        <td><strong>FECHA:</strong></td>
        <td><?php echo strtoupper(fecha($movimiento['fecha_movimiento'],'largo'));?></td>
      </tr>
      <tr>
        <td width="29%"><strong>PAGUESE A LA ORDEN DE:</strong></td>
        <td width="71%"><?php echo beneficiario($movimiento['id_beneficiario'],'completo'); ?></td>
      </tr>

      <tr>
        <td><strong>DIRECCION:</strong></td>
        <td><?php echo $movimiento['direccion']; ?></td>
      </tr>
      <tr>
        <td height="25px"><strong>HE RECIBIDO LA CANTIDAD DE:</strong></td>
        <td><?php echo convertir_numeros($total_movimiento["total_pagos"]);  ?></td>
      </tr>	
      <tr>
        <td height="25px"><strong>POR CONCEPTO DE:</strong></td>
        <td><?php echo $movimiento['concepto']; ?></td>
      </tr>
      <tr>
        <td colspan="2">&nbsp;</td>
      </tr>
      </table>
    </td>
  </tr>
  <tr>
    <td height="" valign="top">
    <table width="900"  align='center' style="border-collapse: collapse">
      <tr bgcolor="#CCCCCC">
        <td width='423' style="1px solid #000"><p align="left"><b>BANCO</b></p></td>
        <td width='227' style="1px solid #000"><p align="left"><strong>REFERENCIA</strong></p></td>
        <td width='102' style="1px solid #000"><p align="left"><strong>EMISION</strong></p></td>
        <td width='130' style="1px solid #000"><p align="right"><b>MONTO</b></p></td>
      </tr>
      <?php

$sql = "SELECT * FROM pagos, pagos_mov, movimientos, bancos
		WHERE pagos.id_pago = pagos_mov.id_pago
		AND pagos_mov.id_movimiento = movimientos.id_movimiento
		AND movimientos.id_movimiento = $id_movimiento
		AND pagos.id_banco = bancos.id_banco
		ORDER BY pagos.id_pago ASC";
		
$res = mysqli_query($bd,$sql);
				   
while($row=@mysqli_fetch_array($res)){
echo "	<tr height='20'>
			<td align='left' style='border: 1px solid #000'>".$row["banco"]." (".$row["nro_cuenta"].")</td>
			<td align='left' style='border: 1px solid #000'>".$row["tipo"]." (Nro: ".$row["referencia"].")</td>
			<td align='left' style='border: 1px solid #000'>".fecha($row["fecha_emision"],'corto')."</td>
			<td align='right' style='border: 1px solid #000'>Bs. ".moneda(abs($row["monto"]),"NO")."</td>
			</tr>\n
			";		
			
		@$cantidad++;
		};
?>
      <tr>
        <td style="border: none" align="right" colspan='2'></td>
        <td style="border: 1px solid #000" align="right" colspan='2'><strong>TOTAL PAGADO: Bs. </strong><?php echo moneda(abs($total_movimiento["total_pagos"]),"SI") ?></td>
        </tr>
    </table>
    </td>
  </tr>
  <tr>
    <td><table width="100%"   style="border-collapse:collapse ">
     <tr valign="bottom" style="font-size:12px">
       <td align="center"><p>&nbsp;</p>      <p><br>
         </p></td>
       <td width="25%" align="center"><p>&nbsp;</p>
         <p>RECIBE CONFORME<br>
           <br>
           ___________________</br>
           <?php echo "<b>".beneficiario($movimiento['id_beneficiario'],'rif_cedula'); ?><br>
          FECHA:   ___ / ___ / ___ </p></td>
     </tr>
    </table>
      </td>
  </tr>
</table>