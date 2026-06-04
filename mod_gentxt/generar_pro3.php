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
	<textarea name='txt' readonly style="resize: none; width: 850px; height: 400px; font-family: 'Lucida Console'">
<?php
// DATOS ENTIDAD ----------------------------------------------------------------------------------------
$array_banco = datos_banco("banco","BANCO DE VENEZUELA");
$entidad_rif = str_replace("-","",sistema('rif'));
$entidad_razon_social = substr(sistema('razon_social'),0,35);
$entidad_nro_cuenta = $array_banco["nro_cuenta"];

// HEADER -----------------------------------------------------------------------------------------------
$array_banco = datos_banco("banco","BANCO DE VENEZUELA");
$prov_nro_lote = $_SESSION["prov_nro_lote"];
$prov_nro_lote2 = str_pad($prov_nro_lote, 8, "0", STR_PAD_LEFT);
$prov_nro_neg = $array_banco["prov_nro_neg"];
$prov_nro_neg2 = str_pad($prov_nro_neg, 8, "0", STR_PAD_LEFT);

$fecha_emision = $_SESSION["fecha_emision"];
$fecha_emision = date('d/m/Y',strtotime($fecha_emision));

$header = "HEADER  ".$prov_nro_lote2.$prov_nro_neg2.$entidad_rif.$fecha_emision.$fecha_emision;
echo $header;

// CICLO FOREACH  -----------------------------------------------------------------------------------------------------	

$contador = 0;
$registros = $_SESSION['registros'];
$monto_total = 0;

foreach($registros as $registro) {

	// DEBITO -----------------------------------------------------------------------------------------------------
	$contador++;
	$monto_total = $registro['monto'];
	$contador2 = str_pad($contador, 8, "0", STR_PAD_LEFT);
	$fecha_valor = $registro['fecha_valor'];
	$fecha_valor = date('d/m/Y',strtotime($fecha_valor));
	$monto = str_replace(".",",",$registro['monto']);
	$monto = str_pad($monto, 18, "0", STR_PAD_LEFT);
	$banco = $registro['id_ben_cuenta'];
	
	$debito = "\n"."DEBITO  ".$contador2.$entidad_rif.$entidad_razon_social.$fecha_valor."00".$entidad_nro_cuenta.$monto."VEB40";
	echo $debito;
	
	// CREDITO -----------------------------------------------------------------------------------------------------
	$ben_rif_ced = $registro['rif_cedula']; 
	$beneficiario = array_beneficiarios('rif_cedula',$ben_rif_ced);
	$ben_rif_ced2 = $beneficiario['identificador'].str_pad($beneficiario['rif_cedula'],9, "0", STR_PAD_LEFT); 
	$ben_nombres = $beneficiario['nombres'];
	if(strlen($ben_nombres)<30)
		{
		$ben_nombres = str_pad($ben_nombres, 30, " ", STR_PAD_RIGHT);
		}
	else{
		$ben_nombres = substr($ben_nombres,0,30);
		}
	
		
	$id_ben_cuenta = $registro['id_ben_cuenta'];
	$ben_cuenta = array_beneficiario_cuenta('id_ben_cuenta', $id_ben_cuenta);
	$tipo_cuenta = $ben_cuenta['tipo_cuenta'];
	$tc = ($tipo_cuenta == "CORRIENTE") ? "00" : "01";
	$nro_cuenta = $ben_cuenta['nro_cuenta'];
	$final = "10BSCHVECA";
	$final = str_pad($final, 71, " ", STR_PAD_RIGHT);
	$credito = "\n"."CREDITO ".$contador2.$ben_rif_ced2.$ben_nombres.$tc.$nro_cuenta.$monto.$final;
	
	echo $credito;
	}

	// TOTAL -----------------------------------------------------------------------------------------------------

	$contador3 = str_pad($contador, 5, "0", STR_PAD_LEFT);
	$monto_total2 = str_replace(".",",",$monto_total);
	$monto_total2 = str_pad($monto_total2, 18, "0", STR_PAD_LEFT);	
	$total = "\n"."TOTAL   ".$contador3.$contador3.$monto_total2;
	echo $total;

?>
</textarea>
<br />
<br />
<table width="850"   style="border: 1px solid #666; border-collapse: collapse">
  <tr>
    <td style="background-color: #CCC; border: inherit"><p><strong>NUMERO DE LOTE</strong></p></td>
    <td><?php echo $prov_nro_lote; ?></td>
    <td width="102" rowspan="5" align="center" style="border: 1px solid #666"><img src="../images/img_txt.jpg" width="100"></td>
    <td width="168" rowspan="5" align="center" style="border: 1px solid #666"><p><strong>NOMBRE DEL ARCHIVO</strong><br>
      <br>
<input type="text" name="archivo" id="archivo" autocomplete="off">
<br>
<input name="fecha_emision" type="hidden" value="<?php echo $fecha_emision ?>"/>
<input name="prov_nro_neg" type="hidden" value="<?php echo $prov_nro_neg ?>"/>
<input name="prov_nro_lote" type="hidden" value="<?php echo $prov_nro_lote ?>"/>
<br>
<input name="descargar" type="submit" value="DESCARGAR TXT"/>
    </p></td>
  </tr>
    <tr>
    <td bgcolor="#CCCCCC"><strong>FECHA EMISION</strong></td>
    <td><?php echo fecha($fecha_emision,'largo'); ?></td>
    </tr>
  <tr>
    <td bgcolor="#CCCCCC"><strong>NUMERO DE CUENTA</strong></td>
    <td><?php echo $nro_cuenta; ?></td>
    </tr>
  <tr>
    <td bgcolor="#CCCCCC" width="165"><strong>CANTIDAD DE EMPLEADOS</strong></td>
    <td width="223"><?php echo $contador; ?></td>
    </tr>
  <tr>
    <td bgcolor="#CCCCCC"><strong>MONTO TOTAL</strong></td>
    <td><?php echo "Bs. ".moneda($monto_total, 'NO'); ?></td>
    </tr>
</table>
<br>
    </form>
    </td>
  </tr>
</table>
</body>
</html>
