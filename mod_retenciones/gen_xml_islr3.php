<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
?>
<html>
<head>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
</head>

<body>
</p>
<table width="100%" height="100%"   >
  <tr>
    <td align="center">
    
    <form action="gen_xml_islr4.php" method="post" target="new">
	<textarea name='xml' readonly style="resize: none; width: 700px; height: 400px">
<?php
 
// PERSONALIZADO -----------------------------------------------------------------------------------------
$rif_entidad = str_replace("-", "", sistema('rif'));
$periodo = sistema('periodo');
$mes = $_REQUEST['mes'];
$numero_mes = numero_mes($mes);

// CABEZAL -----------------------------------------------------------------------------------------------

$cabezal = "<?xml version=\"1.0\" encoding=\"ISO-8859-1\"?>\n<RelacionRetencionesISLR RifAgente=\"$rif_entidad\" Periodo=\"$periodo$numero_mes\">\n";

echo $cabezal;	

// REGISTROS ---------------------------------------------------------------------------------------------
$cantidad = $_REQUEST['cantidad'];

for ($i=0 ; $i<$cantidad ; $i++)
	{
	$rif_cedula = $_REQUEST["rif_cedula".$i];
	$nro_factura = (int)$_REQUEST["nro_factura".$i]; 
	$nro_control = (int)$_REQUEST["nro_control".$i];
	$fecha = $_REQUEST["fecha".$i];
	$concepto = $_REQUEST["concepto".$i];
	$base = $_REQUEST["base".$i];
	$por_retencion = (int)$_REQUEST["por_retencion".$i];
	
	echo "<DetalleRetencion>\n";
	echo "<RifRetenido>".$rif_cedula."</RifRetenido>\n";
	echo "<NumeroFactura>".$nro_factura."</NumeroFactura>\n";
	echo "<NumeroControl>".$nro_control."</NumeroControl>\n";
	echo "<FechaOperacion>".$fecha."</FechaOperacion>\n";
	echo "<CodigoConcepto>".$concepto."</CodigoConcepto>\n";
	echo "<MontoOperacion>".$base."</MontoOperacion>\n";
	echo "<PorcentajeRetencion>".$por_retencion."</PorcentajeRetencion>\n";
	echo "</DetalleRetencion>\n";
}

echo "</RelacionRetencionesISLR>";

?>
</textarea>
<br />
<br />
<table width="700" height="110px" style="border: 1px solid #666; border-collapse: collapse">
  <tr>
    <td bgcolor="#CCCCCC">&nbsp;<strong>MES</strong></td>
    <td><?php echo $mes; ?></td>
    <td width="102" rowspan="3" align="center" style="border: 1px solid #666"><img src="../images/icon_xml.png" width="60"></td>
    <td width="168" rowspan="3" align="center" style="border: 1px solid #666"><p><strong>NOMBRE DEL ARCHIVO</strong><br>
      <br>
      <input type="text" name="nombre_archivo" id="nombre_archivo" autocomplete="off" style="text-align: center"
      readonly value="ISLR_<?php echo $mes."_".$periodo; ?>">
      <br>
      <br>
      <input name="descargar" type="submit" value="DESCARGAR XML"/>
    </p></td>
  </tr>
  <tr>
    <td bgcolor="#CCCCCC" width="165">&nbsp;<strong>PERIODO</strong></strong></td>
    <td width="223"><?php echo $periodo; ?></td>
    </tr>
  <tr>
    <td bgcolor="#CCCCCC">&nbsp;<strong>CANTIDAD DE REGISTROS</strong></td>
    <td><?php echo $cantidad; ?></td>
    </tr>
</table>
    </form>
    </td>
  </tr>
</table>
</body>
</html>
