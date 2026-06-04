<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
include("../funciones/convertir_numeros.php");
$id_req	= $_REQUEST['id_req'];
$porcentaje = formato_moneda($_REQUEST['porcentaje'],"AMERICANO");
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
        <td width="100" align="center"><img src="../entidad/logo_izq.jpg"  height="80"></td>
        <td align="center"><strong>REPUBLICA BOLIVARIANA DE VENEZUELA<br>
          <?php echo sistema('razon_social') ;?><br>
          <?php echo sistema('ciudad') ;?>, EDO.<?php echo sistema('estado') ;?><br>
          ADMINISTRACION<br>
          RIF: <?php echo sistema('rif') ;?></strong></td>
        <td width="121" align="center"><img src="../entidad/logo_der.jpg"  height="80"></td>
      </tr>
      <tr height="30px">
        <td colspan="3" align="center" style="font-size: 20px;"><strong><br>
        PRESUPUESTO BASE<br>
        <br>
        </strong></td>
      </tr>
      <tr height="30px">
      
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
@$descripcion .= $row["item"]." (".$row["cantidad"]."), ";
    };
	$descripcion = substr($descripcion, 0, -2);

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
      
    <td colspan="3" align="justify" style="font-size: 14px; line-height: 25px">&nbsp;&nbsp;&nbsp;&nbsp;En la realización del procedimiento para la compra denominado: <strong>&quot;<?php echo $descripcion; ?>&quot;</strong>, se ha definido como presupuesto base, el siguiente:</td>
  </tr>
    </table>   
<br>
<!-- CONTENEDOR -->
<table width="800px" height="450px" align="center" style="border: 1px solid #000;" cellpadding="0" cellspacing="0">
<tr>
  <td valign="top">
<!-- CONTENEDOR --> 
  <table width="800" align='center' style="font-size:12px">
  <tr  bgcolor="#CCCCCC">
    <td width='393'><p align="left">&nbsp;<strong>ARTICULO</strong></p></td>
    <td width='97'><p align="right"><b>CANTIDAD</b></p></td>
    <td width='185'><p align="right"><b>PRECIO UNITARIO</b></p></td>
    <td width='105'><p align="right"><b>MONTO</b></p></td>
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
$incremento = ($porcentaje/100)+1;
$precio_unitario = $row["precio"] * $incremento;
$monto = ($row["cantidad"] * $precio_unitario);
echo "<tr height='20'>
			<td align='left' style='font-size: 14px'>&nbsp;".$row["item"]."</td>
			<td align='right' style='font-size: 14px'>".$row["cantidad"]."</td>
			<td align='right' style='font-size: 14px'>".moneda($precio_unitario,"NO")."</td>
			<td align='right' style='font-size: 14px'>".moneda($monto,"NO")."</td>
			</tr>\n
			";	
		
		$cantidad++;
		$subtotal+=$monto;
    };

    $sql_iva = "SELECT * FROM requisiciones_detalles WHERE id_req = $id_req AND item = 'IVA' ORDER BY id_req_det ASC";
    $res_iva = mysqli_query($bd,$sql_iva);
	
	if(mysqli_num_rows($res_iva)>0)
		{
		$por_iva = $row_iva["cantidad"];
		$iva = $subtotal*($por_iva/100);
		}
	
	$total = $subtotal + $iva;
?>
  </table>

<!-- CONTENEDOR --> 
</td></tr>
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
     <tr valign="middle" style="font-size:14px; border: none">
    <td align="center"><p><strong>ADMINISTRACION</strong><br>
        <br>
        ___________________<br>
        <?php //echo configuracion('firma_admon') ?><br>
        UNIDAD CONTRATANTE
      </p></td>
  </tr>
</table>