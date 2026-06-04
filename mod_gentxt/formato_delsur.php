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
<table width="100%" height="100%">
  <tr>
    <td align="center">    
    <form action="descargar_txt.php" method="post" target="new">
	<textarea name='txt' readonly style="resize: none; width: 700px; height: 400px">
<?php

// CABEZAL -----------------------------------------------------------------------------------------------

$nro_cuenta = "";
$fecha_emision = $_REQUEST["fecha_emision"];
$monto_total = $_REQUEST["monto_total"];

// REGISTROS ---------------------------------------------------------------------------------------------
$registros = $_SESSION['registros'];
$contador = 0;

foreach($registros as $linea) {
	if($linea['monto']>0)
		{
		$empleado = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM beneficiarios WHERE rif_cedula = ".$linea['rif_cedula']));
		
		$codigo_inicial = "00000995";
		$identificador = $empleado["identificador"];
		$rif_cedula = str_pad($linea["rif_cedula"], 10, "0", STR_PAD_LEFT);
		$monto = str_pad(($linea['monto']*100), 20, "0", STR_PAD_LEFT);
		$codigo_final = "0001";
		
		$contador==0 ? $salto = "" : $salto = "\n";

		$row = $salto.$codigo_inicial.$identificador.$rif_cedula."   ".$monto.$codigo_final;
		echo $row;
		$contador++;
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
