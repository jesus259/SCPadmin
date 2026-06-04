<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
include("../funciones/convertir_numeros.php");

timer_inicio();
$id_movimiento = @$_REQUEST['id_movimiento'];
$total_movimiento = total_movimiento($id_movimiento);

$movimiento = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM movimientos WHERE id_movimiento = $id_movimiento"));
$cant_facturas = mysqli_num_rows(mysqli_query($bd,"SELECT * FROM facturas WHERE id_movimiento = $id_movimiento"));
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<!-- INICIO VENTANA MODAL ----------------------------------> 
<link href="../funciones/custombox.min.css" rel="stylesheet">
<script src="../funciones/custombox.min.js"></script>
<script src="../funciones/modal.js"></script>
<!-- FIN VENTANA MODAL ---------------------------------->

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<script src="../funciones/funciones.js"></script>
<script src="funciones_moneda.js"></script>

<script language="javascript">
function formato_americano(monto){
	monto = monto.replace(/\./g,'');
	monto = monto.replace(/\,/g,'.');
	monto = parseFloat(monto);
	return monto;
}

function valida_monto(){
partida = document.getElementById('partida').value;
parametro = document.getElementById('parametro').value;

var disponibilidad = formato_americano(document.getElementById('disponibilidad').value);
var monto = formato_americano(document.getElementById('monto').value);

//alert("Disponible: " + disponibilidad + " | Monto: " + monto + " | Parametro: " + parametro);

if(partida!='') // VERIFICA PARTIDA SELECCIONADA
	{	
	if(parametro=='-') // MOVIMIENTO DE EGRESO PRESUPUETARIO
		{
		if(disponibilidad>0) // VERIFICA SELECCION DE PARTIDA
			{
			if(monto>0) // VERIFICA MONTO DE MOVIMEINTO
				{
				if(monto<=disponibilidad) // VERIFICA MONTO MENOR IGUAL DISPONIBILIDAD
					{
					return true;
					}
				else{
					alert("El monto a procesar no puede ser superior a la disponibilidad presupuestaria existente");
					document.getElementById('monto').focus();
					return false;
					}		
				}
			else{
				alert("El monto debe ser mayor a cero")
				document.getElementById('monto').focus();
				return false;
				}
			}
		else
			{
			alert("Esta partida no tiene suficiente disponibilidad presupuestaria")
			return false;
			}	
		}
	else // MOVIMIENTO DE INGRESO PRESUPUETARI0
		{ 
		if(monto>0)
			{
			return true;
			}
		else
			{
			alert("El monto debe ser mayor a cero")
			document.getElementById('monto').focus();
			return false;
			}
		}
		}
	else
		{
		alert("Debe seleccionar una partida");
		return false;
		}
}

function MM_jumpMenu(selObj,restore){ //v3.0
  eval(selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}
</script>

</head>

<body>
    <form action="reg_movimiento_detalle2.php" method="post" name="formulario" id="formulario"
onSubmit="return valida_monto() && confirm('Esta seguro que todos los datos suministrados son correctos?') ">

<table width="900" class="tabla_formulario" align="center">
      <thead><tr>
        <td colspan="4">MOVIMIENTO PRESUPUESTARIO
          <input type="hidden" name="id_movimiento" id="id_movimiento" value="<?php echo $id_movimiento; ?>"></td>
        </tr></thead>
      <tr>
      <tr class="fondo_claro">
              <td width="325"><strong>MOVIMIENTO</strong></td>
              <td width="277"><strong>OFICIO</strong></td>
              <td colspan="2" align="right"	 valign="middle">
              <select name="menu" id="menu" onChange="MM_jumpMenu(this,0)">
  <option>SELECCIONAR</option>
                <optgroup <?php if($total_movimiento["total_movimiento"]!=0){echo "disabled";}; ?> label="CARGAR">
                  <option value="this.location='../mod_nomina/carga_txt1.php?id_movimiento=<?php echo $id_movimiento ?>">NOMINA POR TXT</option>
                </optgroup>
                <optgroup <?php if($total_movimiento["total_movimiento"]==0){echo "disabled";}; ?> label="GENERAR">
                  <option value="this.location='gen_documento.php?id_movimiento=<?php echo $id_movimiento ?>">DOCUMENTO</option>
                  <!-- <option value="this.location='mod_pago1.php?id_movimiento=<?php echo $id_movimiento ?>">ESTADO DE PAGO</option> -->
                  <option value="this.location='gen_comprobante.php?id_movimiento=<?php echo $id_movimiento ?>">COMPROBANTE</option>
                  <option value="this.location='gen_recibo.php?id_movimiento=<?php echo $id_movimiento ?>">RECIBO</option>
                </optgroup>
                <optgroup <?php if($total_movimiento["total_movimiento"]==0){echo "disabled";}; ?> label="REGISTRAR" >
                  <option value="this.location='../mod_facturas/reg_factura1.php?id_movimiento=<?php echo $id_movimiento ?>">FACTURAS</option>
                  <option <?php /* if($cant_facturas==0){echo "disabled";}; */?>
                  value="this.location='../mod_retenciones/reg_retencion1.php?id_movimiento=<?php echo $id_movimiento ?>">RETENCIONES</option>
                  <option value="this.location='../mod_pagos/reg_pago1.php?id_movimiento=<?php echo $id_movimiento ?>">PAGOS</option>
                </optgroup>
                <optgroup label="EDICION">
                  <option value="this.location='edi_movimiento1.php?id_movimiento=<?php echo $id_movimiento ?>">MODIFICAR</option>
                  <option value="this.location='eli_movimiento1.php?id_movimiento=<?php echo $id_movimiento ?>">ELIMINAR</option>
                </optgroup>
  </select></td>
      </tr>
            <tr>
              <td><strong>TIPO: </strong><?php echo operacion($movimiento["id_operacion"]); ?>
                <input type="hidden" name="parametro" id="parametro" value="<?php echo parametro($id_movimiento); ?>"></td>
              <td><strong>DEPARTAMENTO: </strong><?php echo departamento($movimiento["id_departamento"],'referencia'); ?></td>
              <td align="right" valign="middle"><strong>TOTAL MOVIMIENTO: </strong></td>
              <td align="right" valign="middle"><strong><?php echo moneda(abs($total_movimiento["total_movimiento"]),"SI") ?></strong></td>
      </tr>
            <tr>
              <td><strong>NUMERO: </strong><?php echo nro_movimiento($id_movimiento); ?></td>
              <td><strong>NUMERO: </strong><?php echo $movimiento["nro_oficio"]."-".sistema('periodo'); ?></td>
              <td align="right" valign="middle"><strong>TRANSITO: </strong></td>
              <td align="right" valign="middle"><strong><?php echo moneda(abs($total_movimiento["total_transito"]),"NO") ?></strong></td>
      </tr>
            <tr>
              <td><strong>FECHA: </strong><?php echo strtoupper(fecha($movimiento['fecha_movimiento'],'largo')); ?></td>
              <td><strong>FECHA: </strong><?php echo strtoupper(fecha($movimiento['fecha_oficio'],'largo')); ?></td>
              <td width="150" align="right" valign="middle"><strong>PAGADO : </strong></td>
              <td width="106" align="right" valign="middle"><strong><?php echo moneda(abs($total_movimiento["total_pagado"]),"SI") ?></strong></td>
      </tr>
            <tr class="fondo_claro">
              <td colspan="2"><strong>BENEFICIARIO: </strong><?php echo beneficiario($movimiento["id_beneficiario"],'rif_cedula'); ?>, <?php echo beneficiario($movimiento["id_beneficiario"],'nombre'); ?></td>
              <td align="right"><strong>TOTAL DEUDA:</strong></td>
              <td align="right"><strong><?php echo moneda($total_movimiento["total_deuda"],"SI") ?></strong></td>
      </tr>
            <tr>
              <td colspan="4"><strong>CONCEPTO: </strong><?php echo $movimiento["concepto"]; ?></td>
      </tr>
            
</table>
      <br>
      <!-- INICIO REGISTRAR PARTIDA -->      
  <table width="900" class="tabla_formulario" align="center">
      <thead><tr>
        <td colspan="7">REGISTRAR MOVIMIENTO PRESUPUESTARIO</td>
      </tr></thead>
      <tr >
        <td width="49" rowspan="2" align="center"><img src="../images/lupa.jpg"  width="40" height="40"	 onClick="modal.open()"/></td>
        <td width="116"><strong>CODIGO
            <input type="hidden" name="id_partida" id="id_partida">
        </strong></td>
        <td width=""><strong>PARTIDA</strong></td>
        <td width=""><strong>DISP.</strong></td>
        <td width="7" class="fondo_claro">&nbsp;</td>
        <td width="" class="fondo_claro"><strong>MONTO</strong></td>
        <td width="" class="fondo_claro">&nbsp;</td>
      </tr>
      <tr>
        <td><strong>
          <input name="cod_partida" type="text" id="cod_partida" readonly style="width:110px; font-weight:bold"/>
        </strong></td>
        <td><strong>
          <input name="partida" type="text" id="partida" style="width:400px" readonly />
        </strong></td>
        <td><strong>
          <input name="disponibilidad" type="text" id="disponibilidad" onChange="AmountFormatter(this.id);"
                style="width:100px; text-align:center" readonly/>
        </strong></td>
        <td class="fondo_claro">&nbsp;</td>
        <td class="fondo_claro">
          <input name="monto" type="text" id="monto" maxlength="20" required autocomplete="off" placeholder="0,00"
                style="width:100px; text-align: right" onKeyPress="return solo_numeros(event)" onKeyUp="AmountFormatter(this.id);">
        </td>
        <td class="fondo_claro">
          <input name="registrar" type="submit" id="registrar" value="AGREGAR" autofocus />
        </td>
      </tr>
      </table>
      <br>
	<!-- INICIO LISTA PARTIDAS -->
    <table width="900" class="tabla_lista" align="center">
     <thead>
     <tr>
        <td width='140'><b>COD PARTIDA</b></td>
        <td><p align="left"><b>PARTIDA</b></p></td>
        <td><p align="right"><b>MONTO</b></p></td>
        <td width="40px">&nbsp;</td>
      </tr>
      </thead>
      
<?php
$sql_par = "SELECT * FROM movimientos_detalles, partidas
		WHERE id_movimiento = $id_movimiento
		AND movimientos_detalles.id_partida = partidas.id_partida
		AND partidas.tipo != 'RETENCION'
		ORDER BY id_detalle ASC";

$total_par = 0;	
$cant_par = 0;	
$res_par = mysqli_query($bd,$sql_par);  

while($row_par=mysqli_fetch_array($res_par)){
echo "<tr height='20'>
			<td align='center'><a href='../mod_partidas/analisis_partida.php?id_partida=".$row_par["id_partida"]."'><b>".formato_cod_partida(cod_partida($row_par["id_partida"]))."</b></a></td>
			<td align='left'>".recortar_texto(partida($row_par["id_partida"]),80)."</td>
			<td align='right'>".moneda(abs($row_par["monto"]),"SI")."</td>
			<td align='right' width='45'>					
		<a href='mod_movimiento_detalle1.php?id_movimiento=".$row_par["id_movimiento"]."&id_detalle=".$row_par["id_detalle"]."'>
				<img src='../images/img_editar.png' width='16' height='16'></a>
		<a href='eli_detalle1.php?id_movimiento=".$row_par["id_movimiento"]."&id_detalle=".$row_par["id_detalle"]."'>
				<img src='../images/img_borrar.png' width='16' height='16'></a></td>
			</tr>\n
			";	
			
		$total_par+=$row_par["monto"];
		$cant_par++;
		};
?>

<tfoot><tr>
        <td>&nbsp;<?php echo "<strong>".$cant_par. " PARTIDAS</strong>"?></td>
        <td colspan="2" align="right"><strong>Bs. </strong><?php echo moneda(abs($total_par),"SI") ?></td>
        <td>&nbsp;</td>
      </tr></tfoot>
</table>

<!-- INICIO LISTA  RETENCIONES -->

<?php

$total_ret = 0;
$cant_ret = 0;

$sql_ret = "SELECT * FROM movimientos_detalles, partidas
WHERE id_movimiento = $id_movimiento
AND movimientos_detalles.id_partida = partidas.id_partida
AND partidas.tipo = 'RETENCION'
ORDER BY id_detalle ASC";
				
$res_ret = mysqli_query($bd,$sql_ret);
if(mysqli_num_rows($res_ret)!=0)
	{
	echo "<br>
    <table width='900' class='tabla_lista' align='center'>
     <thead>
     <tr>
        <td width='140'><b>COD PARTIDA</b></td>
        <td><p align='left'><b>RETENCIONES</b></p></td>
        <td><p align='right'><b>MONTO</b></p></td>
        <td width='40px'>&nbsp;</td>
      </tr>
      </thead>	";
	 		   
while($row_ret=mysqli_fetch_array($res_ret)){
echo "<tr height='20'>
			<td align='center'><a href='../mod_partidas/analisis_partida.php?id_partida=".$row_ret["id_partida"]."'><b>".formato_cod_partida(cod_partida($row_ret["id_partida"]))."</b></a></td>
			<td align='left'>".recortar_texto(partida($row_ret["id_partida"]),80)."</td>
			<td align='right'>".moneda(abs($row_ret["monto"]),"SI")."</td>
			<td align='right'>";
			if(partida($row_ret["id_partida"]) == "RETENCION DE IVA")
				{
				$titulo = "COMPROBANTE DE RETENCION DE IVA";
				$url = "gen_comp_ret_iva.php";
				}
				
			if(partida($row_ret["id_partida"]) == "IMPUESTOS MUNICIPALES")
				{
				$titulo = "COMPROBANTE DE RETENCION DE IVA";
				$url = "gen_comp_ret_imp_mun.php";
				}
				
			if(partida($row_ret["id_partida"]) == "ESTAMPILLAS FISCALES")
				{
				$titulo = "COMPROBANTE DE ESTAMPILLAS FISCALES";
				$url = "gen_comp_ret_est_fis.php";	
				}
				
			if(partida($row_ret["id_partida"]) == "IMPUESTO SOBRE LA RENTA A PERSONAS JURIDICAS")
				{
				$titulo = "COMPROBANTE DE ISLR A PERSONAS JURIDICAS";
				$url = "gen_comp_ret_islr.php";	
				}
			
			if(partida($row_ret["id_partida"]) == "IMPUESTO SOBRE LA RENTA A PERSONAS NATURALES")
				{
				$titulo = "COMPROBANTE DE ISLR A PERSONAS NATURALES";
				$url = "gen_comp_ret_islr.php";	
				}
				
				echo "<a href='../mod_retenciones/".$url."?id_movimiento=".$row_ret["id_movimiento"]."&id_detalle=".$row_ret["id_detalle"]."'
					title='".$titulo."'><img src='../images/img_comprobante.png' width='16' height='16'></a>";
				
			echo "</td></tr>\n";
			
		$total_ret+=$row_ret["monto"];
		$cant_ret++;
		
	};
	
echo "<tfoot><tr>
        <td>&nbsp;<strong>$cant_ret RETENCIONES</strong></td>
		<td colspan='2' align='right'><strong>Bs. </strong>".moneda(abs($total_ret),"SI")."</td>
		<td>&nbsp;</td>
      </tr></tfoot>
</table>";

};
?>
<!-- TABLA FINAL -->

<?php
@$cantidad = $cant_par+$cant_ret;
@$total = $total_par + $total_ret;
?>

<br>
    <table width="900" class="tabla_lista" align="center">
      <tfoot>
	<tr>
      <td width="140">&nbsp;<?php echo "<strong>".$cantidad." REGISTROS</strong>"?></td>
        <td colspan="2" align="right"><strong>TOTAL Bs. </strong><?php echo moneda(abs($total),"SI") ?></td>
        <td width="35">&nbsp;</td>
      </tr>
      <tr>
        <td colspan="4" class="borde" bgcolor="#FFFFFF">
        <strong>TOTAL MOVIMIENTO:</strong> <?php echo convertir_numeros($total_movimiento["total_movimiento"]); ?></td>
      </tr>

      </tfoot>
</table>
</form>

<!-- INICIO DIV MODAL -->
<div id="modal" style="display: none">
<div style="width: 100%; height: 30px;" align="right">
<img src="../images/iconos/ico_cerrar2.png" width="20" height="20" onClick="Custombox.modal.close()"/></div>
<iframe src="sel_partida.php" style="width: 800px; height: 500px; background-color: #FFF; border-radius: 15px;
    border: 0px solid #000; box-shadow: 0px 0px 10px #999"></iframe>  
</div>
<!-- FINAL DIV MODAL -->
</body>
</html>
<?php timer_fin(); ?>