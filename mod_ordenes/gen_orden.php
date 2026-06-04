<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
include("../funciones/convertir_numeros.php");
$id_req	= $_REQUEST['id_req'];
$sql = "SELECT * FROM requisiciones, beneficiarios
		WHERE requisiciones.id_beneficiario = beneficiarios.id_beneficiario
		AND requisiciones.id_req = $id_req";

$orden = mysqli_fetch_array(mysqli_query($bd,$sql));
?>

<html>
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>

<body style="font-family: Arial; font-size:9px">

<table width="800px" align="center" style="font-size:12px">
      <tr>      
        <td width="100" rowspan="2" align="center"><img src="../entidad/logo_izq.jpg"  height="80"></td>
        <td width="379" rowspan="2" align="center"><strong>REPUBLICA BOLIVARIANA DE VENEZUELA<br>
          <?php echo sistema('razon_social') ;?><br>
          <?php echo sistema('ciudad') ;?>, EDO.<?php echo sistema('estado') ;?><br>
          ADMINISTRACION<br>
          RIF: <?php echo sistema('rif') ;?></strong></td>
        <td width="184" align="center" style="border: 1px solid #000; background-color:#CCC"><p style="text-align: center; font-size: 16px; font-weight:bold">ORDEN DE <strong><?php echo tipo_orden_req($orden['tipo_req']); ?></strong></p></td>
        <td width="121" rowspan="2" align="center"><img src="../entidad/logo_der.jpg"  height="80"></td>
      </tr>
      <tr>
        <td align="center" style="border: 1px solid #000"><p style="text-align: center; font-size: 20px; font-weight:bold"> <?php echo nro_orden($orden['id_req']);?> </p></td>
      </tr>
        <tr height="30px">
    <td colspan="4" align="right"><?php echo strtoupper(sistema('ciudad').", ".fecha($orden['fecha_orden'],'largo'));?></td>
  </tr>
    </table>
     
<!-- DETALLE DE ORDEN -->
 <table width="800px" align="center" style="font-size:12px; border: 1px solid #000; border-collapse: collapse">
   <tr>
        <td width="13%"><strong>PROVEEDOR:</strong></td>
        <td width="64%"><?php echo beneficiario($orden['id_beneficiario'],'completo'); ?></td>
        <td colspan="2" align="center" bgcolor="#CCCCCC" style="border: 1px #000 solid"><strong>DATOS DE LA REQUISICION</strong></td>
        </tr>
      <tr>
        <td><strong>TELEFONO:</strong></td>
        <td><?php echo $orden['telefono1']; ?></td>
        <td width="9%" style="border: 1px #000 solid"><strong>FECHA</strong></td>
        <td width="14%" style="border: 1px #000 solid" align="right"><?php echo fecha($orden['fecha_req'],'corto');?></td>
        </tr>
      <tr>
        <td><strong>DIRECCION:</strong></td>
        <td><?php echo $orden['direccion']; ?></td>
        <td style="border: 1px #000 solid"><strong>NUMERO</strong></td>
        <td style="border: 1px #000 solid"align="right"><?php echo nro_req($orden['id_req']);?></td>
      </tr>
      <tr>
        <td colspan='5' style="border-top: 1px solid #000"></td>	
      </tr>
      <tr>
        <td valign="top"><strong>CONCEPTO:</strong></td>
        <td colspan="4"><?php echo mayusculas($orden['concepto']); ?></td>
      </tr>
    </table>
    
<br>
<!-- CONTENEDOR -->
<table width="800px" height="450px" align="center" style="border: 1px solid #000" cellpadding="0" cellspacing="0">
<tr>
  <td valign="top">
<!-- CONTENEDOR --> 
  <table width="800" align='center' style="font-size:12px">
  <tr  bgcolor="#CCCCCC">
    <td width='450'><p align="left">&nbsp;<strong>DESCRIPCION</strong></p></td>
    <td width='100'><p align="right"><b>UNIDAD</b></p></td>
    <td width='100'><p align="right"><b>CANTIDAD</b></p></td>
    <td width='100'><p align="right"><b>PRECIO</b></p></td>
    <td width='100'><p align="right"><b>MONTO</b></p></td>
  </tr>
  <?php

$sql = "SELECT * FROM requisiciones_detalles WHERE id_req = $id_req AND item != 'IVA' ORDER BY id_req_det ASC";

$cantidad = 0;
$subtotal = 0;
$total = 0;
$por_iva = 0;
$iva = 0;
	
$res = mysqli_query($bd,$sql);  

while($row=mysqli_fetch_array($res)){
$monto = $row["cantidad"] * $row["precio"];
echo "<tr height='20'>
			<td align='left'>&nbsp;".$row["item"]."</td>
			<td align='right'>".$row["unidad"]."</td>
			<td align='right'>".$row["cantidad"]."</td>
			<td align='right'>".moneda($row["precio"],"NO")."</td>
			<td align='right'>".moneda($monto,"NO")."</td>
			</tr>\n
			";	
		
		$cantidad++;
		$subtotal+=$monto;
    };

    $sql_iva = "SELECT * FROM requisiciones_detalles WHERE id_req = $id_req AND item = 'IVA' ORDER BY id_req_det ASC";
    $res_iva = mysqli_query($bd,$sql_iva);
	
	if(mysqli_num_rows($res_iva)>0)
		{
		$row_iva = mysqli_fetch_array($res_iva);
		$por_iva = $row_iva["cantidad"];
		$iva = $row_iva["precio"];
		$id_partida_iva = $row_iva["id_partida"];
		}
	
	$total = $subtotal + $iva;
?>
  </table>

<!-- CONTENEDOR --> 
</td></tr>
</table>
<br>
<table width="800px" height="200px"  align="center" style="border: 1px solid #000"  cellpadding="0" cellspacing="0">
  <tr>
    <td valign="top"><!-- CONTENEDOR -->
      <table width="800"   class='borde' align='center' style="font-size:12px">
        <tr  bgcolor="#CCCCCC">
          <td colspan="3"><p align="left">&nbsp;<strong>DESCRIPCION DE LA PARTIDA</strong></td>
          <td width='150'><p align="right">&nbsp;</p></td>
          <td width='100'><p align="right"><b>MONTO</b></p></td>
        </tr>
<?php
//DETALLE DE PARTIDAS

$sql_partida = "SELECT id_partida, SUM(cantidad*precio) AS total_partida
				FROM requisiciones_detalles
				WHERE id_req = $id_req
				AND item != 'IVA'
				GROUP BY id_partida";
				
$res_partida = mysqli_query($bd,$sql_partida); 
			
while($row_partida=mysqli_fetch_array($res_partida)){
	echo "<tr height='20'>
	<td align='left' colspan='3'>".recortar_texto(partida($row_partida["id_partida"]),70)."</td>
	<td align='left'>".formato_cod_partida(cod_partida($row_partida["id_partida"]))."</td>
	<td align='right'>".moneda($row_partida["total_partida"],"NO")."</td>
	</tr>\n";
	}

//DETALLE DE PARTIDA IVA
	if($iva>0)
		{
		echo "<tr height='20'>
			<td align='left' colspan='3'>".recortar_texto(partida($id_partida_iva),70)."</td>
			<td align='left'>".formato_cod_partida(cod_partida($id_partida_iva))."</td>
			<td align='right'>".moneda($iva,"NO")."</td>
			</t}r>\n";
		}
		
?>
      </table>
      <!-- CONTENEDOR --></td>
  </tr>
</table>
<br>
  <!-- CONTENEDOR -->
<table width="800" align="center"  style="border: 1px #000 solid; font-size: 12px">
  <tr>
      <td width="630" rowspan="3" valign="top" style="border-right: 1px #000 solid">
      <strong>MONTO TOTAL EN LETRAS:</strong> <br>        
      <?php echo convertir_numeros($total);  ?></td>
      <td width="10" rowspan="3" valign="top">&nbsp;</td>
      <td width="90"><strong>SUB TOTAL</strong></td>
      <td width="90" align="right"><?php echo moneda($subtotal,"NO");?></td>
    </tr>
    <tr>
      <td><strong>IVA </strong><?php echo $por_iva. "%";?></td>
      <td align="right"><?php echo moneda($iva,"NO");?></td>
    </tr>
    <tr>
      <td><strong>TOTAL</strong></td>
      <td align="right"><?php echo moneda($total,"NO");?></td>
    </tr>
  </table>
  <br>
<table width="800px" height="100px" style="border-collapse:collapse" align="center">
     <tr valign="middle" style="font-size:10px; border: 1px solid #000">
    <td width="25%" align="center" style="border: 1px solid #000"><p><strong>ELABORADO POR</strong><br>
      <br>
      ___________________</br>
      <br>
      FECHA:   ___ / ___ / ___
    </p></td>
    <td width="25%" align="center" style="border: 1px solid #000"><p><strong>ADMINISTRACION</strong><br>
      <br>
      ___________________<br>
        <?php //echo configuracion('firma_admon') ?><br>
FECHA:   ___ / ___ / ___ <br>
    </p></td>
    <td width="25%" align="center" style="border: 1px solid #000"><?php echo sistema('cargo_principal') ?><br>
      <br>
      ___________________<br>
      <?php echo configuracion('firma_principal') ?><br>      FECHA:   ___ / ___ / ___ </td>
    <td width="25%" align="center" style="border: 1px solid #000"><strong>RECIBE CONFORME</strong><br>
      <br>
      ___________________</br>
      <?php echo beneficiario($orden['id_beneficiario'],'rif_cedula'); ?><br>
    FECHA:   ___ / ___ / ___ </td>
  </tr>
</table>