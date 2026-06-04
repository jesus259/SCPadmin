<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
include("../funciones/convertir_numeros.php");

$tipo=$_REQUEST['tipo'];
$op=$_REQUEST['op'];
$fecha=date('y-m-d');

//TOMA DE VALORES
//$_REQUEST['tipo'];
$ordenP = $_REQUEST['op'];
$ordenCS = $_REQUEST['cs'];
if($_REQUEST['tipo'] == "invP"){
	$buscar_OP=$bd->query("SELECT * FROM movimientos WHERE nro_movimiento ='$ordenP' AND id_operacion='3'");
		$row_op = $buscar_OP->fetch_assoc();
			$id_beneficiario=$row_op['id_beneficiario'];
				$buscar_beneficiario=$bd->query("SELECT * FROM beneficiarios WHERE id_beneficiario='$id_beneficiario'");
					$row_B = $buscar_beneficiario->fetch_assoc();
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
    <td width="183" height="50%" align="center" style="border: 1px solid #000; background-color:#CCC">
    <p style="text-align: center; font-size: 13px; font-weight:bold">ACTA DE INVITACION</p></td>
    <td width="121" rowspan="2" align="center"><img src="../entidad/logo_der.jpg"  height="80"></td>
  </tr>
  <tr>
    <td align="center" style="border: 1px solid #000">
    <p style="text-align: center; font-size: 20px; font-weight:bold">
    <?php echo $row_op['fecha_movimiento'] ;?>
    </p>
    </td>
  </tr>
    </table></td>
  </tr>
    <tr height="30px">
      <td colspan="4" align="right"><?php echo strtoupper(sistema('ciudad').", ".date ('Y-M-d'));?></td>
    </tr>
  <tr>
    <td colspan="4" align="center">
    <table width="100%" style="font-size:12px; border-top: 1px solid #000">
      <tr>
        <td width="20%"><strong>PROVEEDOR:</strong></td>
        <td width="80%" style="text-align:left; font-size:medium;"><?php echo $row_B['nombres']." ".$row_B['apellidos']; ?></td>
      </tr>
      <tr>
        <td><strong>RIF:</strong></td>
        <td><?php echo $row_B['identificador']."-".$row_B['rif_cedula']; ?></td>
      </tr>
      <tr>
        <td><strong>DOMICILIO:</strong></td>
        <td><?php if($row_B['direccion'] <> "" OR $row_B['direccion']<>"0"){echo $row_B['direccion'];}  ?></td>
      </tr>
      <tr>
        <td valign="top"><strong>TELEFONO DE CONTACTO:</strong></td>
        <td><?php if($row_B['telefono1'] <> "" OR $row_B['telefono1']<>"0"){echo $row_B['telefono1'];}  ?></td>
      </tr>
      <tr>
        <td>&nbsp;</td>	
      </tr>
    </table></td>
  </tr>
  <tr>
    <td colspan="4" height="700px" valign="top">
	<P style="text-align: justify; font-size:medium;">Me dirijo a usted(es) en la oportunidad de informarle(s) que ha(n) sido seleccionado(s), para participar en la modalidad de selección de contratistas Consulta de Precios Nº <input type="text" style="border:none; width:100px; font-size:medium;"/>. Se le agradece manifestar la voluntad de participar o de ofertar en el lapso indicado en las condiciones de la contratación anexas a la presente invitación. Indicando Número de Cotización o Presupuesto, Condiciones de Pago, Plazo de Entrega, Fecha, RIF y Validez de Oferta. El lapso para solicitar aclaratorias es de 01 día hábil que empieza a correr a partir de la fecha del pliego de condiciones correspondiente a la invitación dichas aclaratorias serán hechas en la Dirección de Administración. del Servicio de Administración Tributaria del Municipio Ezequiel Zamora (SATRIMEZ), La oferta presentada será sometida a evaluación cualitativa y cuantitativa.</P>
	<p style="text-align:center;font-weight: bold;font-size:16px;" bgcolor="#CCCCCC">MATERIALES</p>
    <table width="100%"  align='center' style="font-size:12px">
      <tr bgcolor="#CCCCCC">
        <td width='148' style='border-top: 1px solid #000'><b>RENGLON</b></td>
        <td width='240' style='border-top: 1px solid #000'><p align="left"><b>DESCRIPCION</b></p></td>
        <td width='200' style='border-top: 1px solid #000'><p align="right"><b>UNIDAD DE MEDIDA</b></p></td>
        <td width='200' style='border-top: 1px solid #000'><p align="right"><b>CANTIDAD</b></p></td>
        </tr>
      <?php
//PARTIDAS PRESUPUESTARIAS
/*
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
	}*/
?>
      <tr>
        <td colspan='4' style="border-top: 1px solid #000"></td>
        </tr>
    </table>
	</td>
  
  </tr>
  <td>
  <b>Condiciones de Entrega:</b><br> 
05 DIAS DESPUES DE RECIBIDA LA ORDEN DE SERVICIO/COMPRA <br>
<b>Dirección: </b><br>Calle Ayacucho, Sector Centro de Punta de Mata, municipio Ezequiel Zamora del estado Monagas.<br>
<b>Teléfono: </b><br>
<b>Correo Electrónico:</b><br>
</td>
  <tr height="30px">
  
    <td colspan='2' style="border-top: 1px solid #000"><p align="right"><strong>TOTAL A PAGAR: Bs. </strong><?php //echo moneda(abs($total_movimiento["total_movimiento"]),"SI") ?></p></td>
  </tr>
  <tr>
    <td colspan="4">
    <table width="100%"   style="border-collapse:collapse ">
     <tr valign="bottom" style="font-size:10px; border: 1px solid #000">
    <td width="25%" align="center" style="border: 1px solid #000"><p><strong>ELABORADO POR</strong><br>
      <br>
      ___________________</br>
      <br>
      FECHA:   ___ / ___ / ___
    </p></td>
    <td width="25%" align="center" style="border: 1px solid #000"><p><strong>ADMINISTRACION</strong><br>
      <br>
      ___________________<br>
        <?php echo configuracion('firma_admon') ?><br>
FECHA:   ___ / ___ / ___ <br>
    </p></td>
    <td width="25%" align="center" style="border: 1px solid #000"><?php echo sistema('cargo_principal') ?><br>
      <br>
      ___________________<br>
      <?php //echo configuracion('firma_principal') ?><br>      FECHA:   ___ / ___ / ___ </td>
    <td width="25%" align="center" style="border: 1px solid #000"><strong>RECIBE CONFORME</strong><br>
      <br>
      ___________________</br>
      <?php //echo beneficiario($movimiento['id_beneficiario'],'rif_cedula'); ?><br>
    FECHA:   ___ / ___ / ___ </td>
  </tr>
    </table>
      </td>
  </tr>
</table>
<?
}else{echo "vacio";}
?>