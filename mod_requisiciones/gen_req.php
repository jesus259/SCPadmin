<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

$id_req	= $_REQUEST['id_req'];
$sql = "SELECT * FROM requisiciones, departamentos
		WHERE requisiciones.id_departamento = departamentos.id_departamento
		AND requisiciones.id_req = $id_req";

$row = mysqli_fetch_array(mysqli_query($bd,$sql));
?>

<html>
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>

<body  style="font-family: Arial; font-size:9px">

<table width="800"  align="center"    style="font-size:12px"> 
  <tr>
    <td colspan="4" align="center">
    <table width="100%"  align="center"   style="font-size:12px">
  <tr>
    <td width="100" rowspan="2" align="center"><img src="../entidad/logo_izq.jpg" height="80"></td>
    <td width="379" rowspan="2" align="center"><strong>REPUBLICA BOLIVARIANA DE VENEZUELA<br>
      <?php echo sistema('razon_social') ;?><br>
      <?php echo sistema('ciudad') ;?>, EDO.<?php echo sistema('estado') ;?><br>
    ADMINISTRACION<br>
    RIF: <?php echo sistema('rif') ;?></strong></td>
    <td width="184" align="center" style="border: 1px solid #000; background-color:#CCC">
    <p style="text-align: center; font-size: 16px; font-weight:bold">REQUISICION DE <?php echo $row['tipo_req']; ?></p></td>
    <td width="121" rowspan="2" align="center"><img src="../entidad/logo_der.jpg"  height="80"></td>
  </tr>
  <tr>
    <td align="center" style="border: 1px solid #000">
    <p style="text-align: center; font-size: 20px; font-weight:bold"><?php echo nro_req($row['id_req']); ?></p>
    </td>
  </tr>
    </table></td>
  </tr>
    <tr height="30px">
      <td colspan="4" align="right"><?php echo strtoupper(sistema('ciudad').", ".fecha($row['fecha_req'],'largo'));?></td>
    </tr>
  <tr>
    <td colspan="4" align="center">
    <table width="100%"    style="font-size:12px; border-top: 1px solid #000">
      <tr>
        <td width="17%" ><strong>UNIDAD SOLICITANTE:</strong></td>
        <td width="83%"><?php echo $row['departamento']; ?></td>
      </tr>
      <tr>
        <td colspan="2"></td>
        </tr>
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td><strong>CONCEPTO:</strong></td>
        <td><?php echo $row['concepto']; ?></td>
      </tr>
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>

    </table></td>
  </tr>
  <tr>
    <td colspan="4" height="700px" valign="top">
    <table width="100%"  align='center' style="font-size:12px">
      <tr bgcolor="#CCCCCC">
        <td width='600' style='border-top: 1px solid #000'><b>DESCRIPCION Y CARACTERISTICA</b></td>
        <td width='100' style='border-top: 1px solid #000'><p align="left"><b>UNIDAD</b></p></td>
        <td width='100' style='border-top: 1px solid #000'><p align="right"><b>CANTIDAD</b></p></td>
        </tr>
      <?php
//PARTIDAS PRESUPUESTARIAS

$sql = "SELECT * FROM requisiciones_detalles WHERE item <> 'iva' AND id_req = $id_req";

$res = mysqli_query($bd,$sql);
				   
				   
while($row=mysqli_fetch_array($res)){
echo "	<tr height='20'>
			<td align='left'><b>".$row["item"]."</b></td>
			<td align='left'>".$row["unidad"]."</td>
			<td align='right'>".moneda(abs($row["cantidad"]),"NO")."</td>
			</tr>\n
			";		
			
		@$cantidad++;
		};
		
?>
      <tr>
        <td colspan='3' style="border-top: 1px solid #000"></td>
        </tr>
    </table></td>
  </tr>
  <tr>
    <td colspan="4">
    <table width="100%"   style="border-collapse:collapse ">
     <tr valign="middle" style="font-size:10px; border: 1px solid #000">
    <td width="33%" align="center" style="border: 1px solid #000"><p><strong>JEFE UNIDAD SOLICITANTE</strong><br>
      <br>
      ___________________</br>
      <br>
      FECHA:   ___ / ___ / ___
    </p></td>
    <td width="33%" align="center" style="border: 1px solid #000"><p><strong>ADMINISTRACION</strong><br>
      <br>
      ___________________<br>
        <?php //echo configuracion('firma_admon') ?><br>
FECHA:   ___ / ___ / ___ <br>
    </p></td>
    <td width="33%" align="center" style="border: 1px solid #000"><?php echo sistema('cargo_principal') ?><br>
      <br>
      ___________________<br>
      <?php echo configuracion('firma_principal') ?><br>      FECHA:   ___ / ___ / ___ </td>
    </tr>
    </table>
      </td>
  </tr>
</table>