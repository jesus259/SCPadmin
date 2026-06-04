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
<table width="100%" height="100%"   >
  <tr>
    <td align="center">
  
    <form action="descargar_txt.php" method="post" target="new">
	<textarea name='txt' readonly style="resize: none; width: 700px; height: 400px">
<?php

// CABEZAL -----------------------------------------------------------------------------------------------
$array_banco = datos_banco("banco","BANCO DE VENEZUELA");

$entidad = $array_banco["txt_entidad"];
$entidad2 = str_pad($entidad, 41, " ", STR_PAD_RIGHT);
$nro_cuenta = $array_banco["nro_cuenta"];
$fecha_emision = $_REQUEST["fecha_emision"];
$fecha_emision_cabezal = date('d/m/y',strtotime($fecha_emision));
$monto_total = $_REQUEST["monto_total"];
$monto_total2 = str_pad(($monto_total*100), 13, "0", STR_PAD_LEFT);
$codigo = $array_banco["txt_codigo"];

$row = $entidad2.$nro_cuenta."20".$fecha_emision_cabezal.$monto_total2.$codigo;
echo $row;
//echo "     -> ".strlen($row)." caracteres";

// REGISTROS ---------------------------------------------------------------------------------------------
$registros = $_SESSION['registros'];
$contador = 0;

foreach($registros as $linea) {
	if($linea['monto']>0)
		{
		$empleado = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM beneficiarios WHERE rif_cedula = ".$linea['rif_cedula']));
		$rif_cedula = str_pad($linea["rif_cedula"], 10, "0", STR_PAD_LEFT);
		$monto = str_pad(($linea['monto']*100), 11, "0", STR_PAD_LEFT);
		
		$tipo_cuenta = substr($empleado['nro_cuenta_bdv'],11,1);
		$nombre_completo = quitar_acentos($empleado["nombres"]." ".$empleado["apellidos"]);
		$nombre_completo2 = str_pad($nombre_completo, 40, " ", STR_PAD_RIGHT);
		
		$rif_cedula2 = str_pad($empleado["rif_cedula"], 10, "0", STR_PAD_LEFT);
		
		$contador++;
		
		$row = "\n".$tipo_cuenta.$empleado["nro_cuenta_bdv"].$monto.$tipo_cuenta."770".$nombre_completo2.$rif_cedula2."0".$codigo;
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
    <td><?php echo $nro_cuenta; ?></td>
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
