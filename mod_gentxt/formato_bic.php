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
    
    <form action="descargar_txt.php" method="post" target="new">
	<textarea name='txt' readonly style="resize: none; width: 700px; height: 400px">
<?php
 
// PERSONALIZADO -----------------------------------------------------------------------------------------
$array_banco = datos_banco("nro_cuenta","01750101130074900446");

// CABEZAL -----------------------------------------------------------------------------------------------
$nro_cuenta_entidad = $array_banco["nro_cuenta"];
$fecha_emision = $_REQUEST["fecha_emision"];
$fecha_emision_cabezal = date('Ymd',strtotime($fecha_emision));
$monto_total = $_REQUEST["monto_total"];
$monto_total2 = str_pad(($monto_total*100), 17, "0", STR_PAD_LEFT);
$cantidad = $_REQUEST["cantidad"];
$cantidad2 = str_pad(($cantidad), 4, "0", STR_PAD_LEFT);

$row = $nro_cuenta_entidad.$fecha_emision_cabezal.$monto_total2.$cantidad2;
echo $row;
//echo "     -> ".strlen($row)." caracteres";

// REGISTROS ---------------------------------------------------------------------------------------------
$registros = $_SESSION['registros'];
$contador = 0;

foreach($registros as $linea) {
	if($linea['monto']>0)
		{
		$codigo = $array_banco["txt_codigo"];
		$empleado = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM beneficiarios WHERE rif_cedula = ".$linea['rif_cedula']));
		$monto = str_pad(($linea['monto']*100), 12, "0", STR_PAD_LEFT);	
		$nro_cuenta_empleado = $empleado["nro_cuenta_bic"];	
		$rif_cedula = str_pad($linea["rif_cedula"], 10, "0", STR_PAD_LEFT);
		$rif_cedula2 = str_pad($empleado["rif_cedula"], 10, "0", STR_PAD_LEFT);
		
		$contador++;
		
		$row = "\n".$codigo.$monto.$nro_cuenta_empleado.$rif_cedula2."00000000";
		echo $row;
		//echo "     -> ".strlen($row)." caracteres";
		}
	}
?>
</textarea>
<br />
<br />
<table width="700"   style="border: 1px solid #666; border-collapse: collapse">
  <tr>
    <td style="background-color: #CCC; border: inherit"><strong>NUMERO DE CUENTA</strong></td>
    <td><?php echo $nro_cuenta_entidad; ?></td>
    <td width="102" rowspan="4" align="center" style="border: 1px solid #666"><img src="../images/img_txt.jpg" width="100"></td>
    <td width="168" rowspan="4" align="center" style="border: 1px solid #666"><p><strong>NOMBRE DEL ARCHIVO</strong><br>
      <br>
<input type="text" name="archivo" id="archivo" autocomplete="off">
<br>
<input name="fecha_emision" type="hidden" value="<?php echo $fecha_emision ?>"/>
<br>
<input name="descargar" type="submit" value="DESCARGAR TXT"/>
    </p></td>
  </tr>
  <tr>
    <td bgcolor="#CCCCCC"><strong>FECHA VALOR</strong></td>
    <td><?php echo fecha($fecha_emision,'largo'); ?></td>
    </tr>
  <tr>
    <td bgcolor="#CCCCCC" width="165"><strong>MONTO TOTAL</strong></td>
    <td width="223"><?php echo "Bs. ".moneda($monto_total, 'NO'); ?></td>
    </tr>
  <tr>
    <td bgcolor="#CCCCCC"><strong>CANTIDAD DE EMPLEADOS</strong></td>
    <td><?php echo $contador; ?></td>
    </tr>
</table>
<br>
    </form>
    </td>
  </tr>
</table>
</body>
</html>
