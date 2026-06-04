<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
include("../funciones/convertir_numeros.php");

timer_inicio();
$cantidad = 0;
$id_movimiento = @$_REQUEST['id_movimiento'];
$total_movimiento = total_movimiento($id_movimiento);
$movimiento = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM movimientos WHERE id_movimiento = $id_movimiento"));
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<script type="text/javascript" src="../funciones/funciones.js"></script>
<script src="funciones_moneda.js"></script>

<script language="javascript">
function valida_monto(){
disponibilidad = parseFloat(document.getElementById('disponibilidad').value);
monto = document.getElementById('monto').value;
if(disponibilidad>0)
	{
	if(monto <= disponibilidad)
		{
		return true;
		}
	else{
		alert("El monto a procesar no puede ser superior a la disponibilidad presupuestaria existente");
		document.getElementById('monto').focus();
		return false;
		}
	}
else
	{
	alert("Seleccione una partida presupuestaria")
	return false;
	}
}

function popup()
{
var parametro;
ventana_ancho = 800;
ventana_alto = 500;
margen_izq = (screen.width - ventana_ancho)/2;
margen_top = (screen.height - ventana_alto)/2;
parametro = window.open("sel_partida_retencion.php","","width="+ventana_ancho+",height="+ventana_alto+",left="+margen_izq+",top="+margen_top+"");
parametro.document.getElementById('id_partida').value = "id_partida" ;
parametro.document.getElementById('cod_partida').value = "cod_partida" ;
parametro.document.getElementById('partida').value = "partida" ;
parametro.document.getElementById('por_retencion').value = "por_retencion";

}
</script>
</head>

<body>
<form action="reg_retencion3.php" method="post" name="formulario" id="formulario"
onSubmit="return confirm('Esta seguro que todos los datos suministrados son correctos?')">
        <table width="900px" class="tabla_formulario" align="center">
        <thead><tr>
        <td colspan="3">RETENCIONES
        <input type="hidden" name="id_movimiento" id="id_movimiento" value="<?php echo $id_movimiento; ?>"></td>
      </tr></thead>
        <tr class="fondo_claro">
            <td width="36%"><b>MOVIMIENTO: </b></td>
            <td width="37%"><strong>OFICIO</strong></td>
            <td width="27%" align="right"><input name="volver" type="button"  id="volver" value="VOLVER"
          onClick="window.location='../mod_movimientos/reg_movimiento_detalle1.php?id_movimiento=<?php echo $id_movimiento ?>'"/></td>
          </tr>
          <tr>
            <td><strong>TIPO: </strong><?php echo operacion($movimiento["id_operacion"]); ?>
            <input type="hidden" name="parametro" id="parametro" value="<?php echo parametro($id_movimiento); ?>"></td>
            <td><strong>DEPARTAMENTO: </strong><?php echo departamento($movimiento["id_departamento"],'referencia'); ?></td>
            <td align="right"	 valign="middle"><strong>TOTAL BASE IMPONIBLE: <?php echo moneda(total_factura($id_movimiento,'base'),"SI") ?></strong></td>
          </tr>
          <tr>
            <td><strong>NUMERO: </strong><?php echo nro_movimiento($id_movimiento); ?></td>
            <td><strong>NUMERO: </strong><?php echo $movimiento["nro_oficio"]."-".sistema('periodo'); ?></td>
            <td width="27%" align="right"	 valign="middle"><strong>TOTAL EXENTO: <?php echo moneda(total_factura($id_movimiento,'exento'),"SI") ?></strong></td>
          </tr>
          <tr>
            <td><strong>FECHA: </strong><?php echo strtoupper(fecha($movimiento['fecha_movimiento'],'largo')); ?></td>
            <td><strong>FECHA: </strong><?php echo strtoupper(fecha($movimiento['fecha_oficio'],'largo')); ?></td>
            <td width="27%" align="right" valign="middle"><strong>TOTAL MONTO IVA: <?php echo moneda(total_factura($id_movimiento,'monto_iva'),"SI") ?></strong></td>
            </tr>
          <tr class="fondo_claro">
            <td ><strong>BENEFICIARIO: </strong><?php echo beneficiario($movimiento["id_beneficiario"],'rif_cedula'); ?>, <?php echo beneficiario($movimiento["id_beneficiario"],'nombre'); ?></td>
            <td>&nbsp;</td>
            <td width="27%" align="right" valign="middle"><strong>TOTAL FACTURAS: <?php echo moneda(total_factura($id_movimiento,'total'),"SI") ?></strong></td>
          </tr>
          <tr>
            <td colspan="3" align="left"><strong>CONCEPTO: </strong><?php echo $movimiento["concepto"]; ?></td>
          </tr>
          <tr class="fondo_claro">
            <td colspan="3"><strong>TOTAL MOVIMIENTO: <?php echo "(".moneda($total_movimiento["total_movimiento"],"SI").")</strong> ".convertir_numeros($total_movimiento["total_movimiento"]); ?></td>
          </tr>
          </table>      
      <br>
  <table width="900" align="center" class="tabla_formulario">
      <thead><tr>
        <td colspan="6">REGISTRAR RETENCION</td>
      </tr></thead>
            <tr>
              <td width="7%" rowspan="2" align="center"><img src="../images/lupa.jpg"  width="40" height="40" onClick="popup()"/></td>
              <td width="15%"><strong>CODIGO
                <input type="hidden" name="id_partida" id="id_partida">
              </strong></td>
              <td width="47%"><strong>PARTIDA</strong></td>
              <td align="center" class="fondo_claro"><strong>RENTENCION</strong></td>
              <td align="center" class="fondo_claro"><strong>SOBRE</strong></td>
              <td align="center" class="fondo_claro">&nbsp;</td>
              </tr>
            <tr>
              <td><strong>
                <input name="cod_partida" type="text" id="cod_partida" required readonly style="width:110px; font-weight:bold"/>
                </strong></td>
              <td><strong>
                <input name="partida" type="text" id="partida" style="width:380px" readonly/>
              </strong></td>
              <td width="12%" align="center" class="fondo_claro"><input name="por_retencion" type="text" id="por_retencion" maxlength="10"
                required autocomplete="off" style="width:50px; text-align: right"
                onKeyPress="return solo_montos(event)"  ">
                <strong>%</strong></td>
              <td width="11%" align="center" class="fondo_claro"><input name="base" type="text" id="base" maxlength="20" required autocomplete="off" placeholder="0,00"
                style="width:100px; text-align: right" onKeyPress="return solo_numeros(event)" onKeyUp="AmountFormatter(this.id);"></td>
              <td width="8%" align="center" class="fondo_claro">
              <?php
			  if(total_factura($id_movimiento,'total')>0)
			  	{echo "<input name='registrar' type='submit'  id='registrar' value='AGREGAR'/>";}
			  ?></td>
              </tr>
            </table>
    <br>
    <table width="900" align='center' class='tabla_lista'>
      <thead><tr>
        <td width='147'><b>COD PARTIDA</b></td>
        <td width='531'><p align="left"><b>PARTIDA</b></p></td>
        <td width='147'><p align="right"><b>MONTO</b></p></td>
        <td width='9'><p align="center">&nbsp;</p></td>
        <td width='17'>&nbsp;</td>
        <td width='21'>&nbsp;</td>
      </tr></thead>
      <?php

$sql = "SELECT * FROM movimientos_detalles, partidas
		WHERE id_movimiento = $id_movimiento
		AND movimientos_detalles.id_partida = partidas.id_partida
		AND partidas.tipo != 'RETENCION'
		ORDER BY id_detalle ASC";

$total = 0;		
$res = mysqli_query($bd,$sql);  

while($row=mysqli_fetch_array($res)){
echo "	<tr height='20'>
			<td align='center'><a href='../mod_partidas/analisis_partida.php?id_partida=".$row["id_partida"]."'><b>".formato_cod_partida(cod_partida($row["id_partida"]))."</b></a></td>
			<td align='left'>".recortar_texto(partida($row["id_partida"]),70)."</td>
			<td align='right'>".moneda(abs($row["monto"]),"SI")."</td>
			<td align='right'></td>
			<td align='center' width='15'></td>
			<td align='center' width='40'>
			</tr>\n
			";			
		$total = $total+$row["monto"];
		$cantidad++;
		};

	  	$sql = "SELECT * FROM movimientos_detalles, partidas
		WHERE id_movimiento = $id_movimiento
		AND movimientos_detalles.id_partida = partidas.id_partida
		AND partidas.tipo = 'RETENCION'
		ORDER BY id_detalle ASC";
				
$res = mysqli_query($bd,$sql);
if(mysqli_num_rows($res)!=0)
	{
	echo "
	  <tr class='fondo_medio'>
		<td width='156'>&nbsp;</td>
		<td width='548'><p align='left'><b>RENTECIONES</b></p></td>
		<td width='130'><p align='right'>&nbsp;</p></td>
		<td width='4'><p align='center'>&nbsp;</p></td>
		<td width='17'>&nbsp;</td>
		<td width='21'>&nbsp;</td>
	  </tr>";
	 		   
while($row=mysqli_fetch_array($res)){
echo "	<tr height='20'>
			<td align='center'><a href='../mod_partidas/analisis_partida.php?id_partida=".$row["id_partida"]."'><b>".formato_cod_partida(cod_partida($row["id_partida"]))."</b></a></td>
			<td align='left'>".recortar_texto(partida($row["id_partida"]),80)."</td>
			<td align='right'>".moneda(abs($row["monto"]),"SI")."</td>
			<td align='right'></td>
			<td align='center' width='15'>							
			<a href='eli_retencion1.php?id_movimiento=".$row["id_movimiento"]."&id_detalle=".$row["id_detalle"]."'>
				<img src='../images/img_borrar.png' width='16' height='16'></a></td>
			<td align='center' width='40'></td>
			</tr>\n
			";
		$total = $total+$row["monto"];
		$cantidad++;
		
	};
	
?>
      <?php
		};
?>
      <tfoot><tr>
        <td height="19" colspan='2'><?php echo "&nbsp;&nbsp;<strong>".$cantidad. " REGISTROS</strong>"?></td>
        <td width="147" align="right"><strong>TOTAL: Bs. </strong><?php echo moneda(abs($total),"SI") ?></td>
        <td width="9" align="right">&nbsp;</td>
        <td width="17" align="right">&nbsp;</td>
        <td width="21" align="right">&nbsp;</td>
      </tr></tfoot>
    </table>
</form>
</body>
</html>
<?php timer_fin(); ?>