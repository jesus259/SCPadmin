<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
timer_inicio();

$id_movimiento = @$_REQUEST['id_movimiento'];
$total_movimiento = total_movimiento($id_movimiento);

$movimiento = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM movimientos WHERE id_movimiento = $id_movimiento"));
$monto = formato_moneda(abs($total_movimiento["total_deuda"]),"ITALIANO");

$retorno = @$_REQUEST['retorno'];
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<script type="text/javascript" src="../funciones/funciones.js"></script>
<link rel="stylesheet" media="screen" href="../funciones/calendar.css?random=20051112"></link>
<script type="text/javascript" language="javascript" src="../funciones/calendar.js?random=20060118"></script>

<script language="javascript">
	function formato_americano(monto){
		monto = monto.replace(/\./g,'');
		monto = monto.replace(/\,/g,'.');
		monto = parseFloat(monto);
		return monto;
	}

function valida_monto(){	
var nro_cuenta = document.getElementById('nro_cuenta').value;
var parametro = document.getElementById('parametro').value;
var disponible_banco = formato_americano(document.getElementById('disponible_banco').value);
var monto = formato_americano(document.getElementById('monto').value);

if(nro_cuenta!="")
	{
	if(monto!=0)
		{
		if(parametro=='+')
			{
			return true;
			}
		else{
			if(monto <= disponible_banco)
				{
				return confirm("¿ESTA SEGURO QUE LOS DATOS SON CORRECTOS?");
				}
			else{
				alert("El monto a procesar es mayor a la disponibilidad bancaria existente");
				document.getElementById('monto').focus();
				return false;
				}
			}
		}
	else{
		alert("El monto a procesar debe ser mayor cero");
		document.getElementById('monto').focus();
		return false;
		}
	}
else
	{
	alert("Seleccione una cuenta bancaria")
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
parametro = window.open("sel_banco.php","","width="+ventana_ancho+",height="+ventana_alto+",left="+margen_izq+",top="+margen_top+"");
parametro.document.getElementById('id_banco').value = "id_banco" ;
parametro.document.getElementById('nro_cuenta').value = "nro_cuenta" ;
parametro.document.getElementById('banco').value = "banco" ;
parametro.document.getElementById('disponible_banco').value = "disponible_banco";

}
</script>
</head>

<body>
<form action="reg_pago2.php" method="post" name="formulario" id="formulario"
onSubmit="return valida_monto()">
  <table width="900" align="center" class="tabla_formulario">
      <thead><tr>
        <td colspan="2">REGISTRAR PAGO
          <input type="hidden" name="id_movimiento" id="id_movimiento" value="<?php echo $id_movimiento; ?>">
        <input type="hidden" name="parametro" id="parametro" value="<?php echo parametro($id_movimiento); ?>"></td>
      </tr></thead>
      <tr class="fondo_claro">
              <td width="74%"><strong>NUMERO MOVIMIENTO: </strong><?php echo nro_movimiento($id_movimiento); ?></td>
              <td width="26%" align="right"><input name="gen_pago2" type="button"  id="volver" value="VOLVER"
          onClick="window.location='../mod_movimientos/reg_movimiento_detalle1.php?id_movimiento=<?php echo $id_movimiento ?>'"/></td>
    </tr>
            <tr>
              <td><strong>TIPO DE MOVIMIENTO: </strong><?php echo operacion($movimiento["id_operacion"]); ?></td>
              <td align="right"	 valign="middle"><strong>TOTAL MOVIMIENTO: <?php echo moneda(abs($total_movimiento["total_movimiento"]),"SI") ?></strong></td>
    </tr>
            <tr>
              <td><strong>FECHA DE OFICIO: </strong><?php echo strtoupper(fecha($movimiento['fecha_movimiento'],'largo')); ?></td>
              <td align="right"	 valign="middle"><strong>TRANSITO: <?php echo "<font color='orange'>".moneda(abs($total_movimiento["total_transito"]),"NO")."</font>"; ?></strong></td>
    </tr>
            <tr>
              <td><strong>NUMERO DE OFICIO: </strong><?php echo departamento($movimiento["id_departamento"],'referencia')." (".$movimiento["nro_oficio"]."-".sistema('periodo').")"; ?></td>
              <td width="26%" align="right"	 valign="middle"><strong>PAGADO : <?php echo moneda(abs($total_movimiento["total_pagado"]),"SI") ?></strong></td>
    </tr>
            <tr class="fondo_claro">
              <td><strong>BENEFICIARIO: </strong><?php echo beneficiario($movimiento["id_beneficiario"],'rif_cedula'); ?>, <?php echo beneficiario($movimiento["id_beneficiario"],'nombre'); ?></td>
              <td align="right"><strong>TOTAL DEUDA:</strong> <strong> <?php echo moneda($total_movimiento["total_deuda"],"SI") ?></strong></td>
    </tr>
      <tr>
     	<td colspan="2"><strong>CONCEPTO</strong>: <?php echo $movimiento["concepto"]; ?></td>
      </tr>
      </table>
  <br>
    <table width="900px%" align="center" class="tabla_formulario"
    <?php if($total_movimiento["total_deuda"]==0){echo "style='display: none'";} ?> >
      <thead><tr>
        <td colspan="3"><strong>SELECCIONAR BANCO</strong></td>
        <td colspan="3" align="center"><strong>DATOS DEL PAGO</strong></td>
      </tr></thead>
      <tr>	
        <td width="7%" rowspan="3" align="center"><img src="../images/lupa.jpg"  width="50" height="50" onClick="popup()"/></td>
        <td width="11%"><strong>CUENTA </strong></td>
        <td width="40%"><strong>
          <input name="nro_cuenta" type="text" id="nro_cuenta" required readonly style="width:150px; font-weight:bold"/>
          <input type="hidden" name="id_banco" id="id_banco">
          <br>
        </strong></td>
        <td align="center" class="fondo_claro"><strong><strong>TIPO DE PAGO</strong></strong></td>
        <td align="center" class="fondo_claro"><select name="tipo" id="tipo" required style="width:120px; text-align:center">
          <option value="" selected></option>
          <option value="CHEQUE">CHEQUE</option>
          <option value="TRANSFERENCIA">TRANSFERENCIA</option>
        </select></td>
        <td width="12%" align="center" class="fondo_claro">&nbsp;</td>
      </tr>
      <tr>
        <td><strong>BANCO</strong></td>
        <td><strong>
          <input name="banco" type="text" id="banco" style="width:250px" readonly/>
        </strong></td>
        <td width="15%" align="center" class="fondo_claro"><strong>MONTO</strong></td>
        <td width="15%" align="center" class="fondo_claro"><input name="monto" type="text" id="monto" maxlength="20" required autocomplete="off" placeholder="0,00"
                style="width:120px; text-align: right" onKeyPress="return solo_numeros(event)" onKeyUp="AmountFormatter(this.id);"
                 " value="<?php echo $monto; ?>"></td>
        <td align="center" class="fondo_claro">
		<input name='registrar' type='submit'  id='registrar' value='AGREGAR'/>
		</td>
      </tr>
      <tr>
        <td><strong>DISPONIBLE</strong></td>
        <td><strong>
          <input name="disponible_banco" type="text" id="disponible_banco" style="width:100px; text-align:center" readonly />
        </strong></td>
        <td align="center" class="fondo_claro"><strong><strong><strong><strong>FECHA EMISION</strong></strong></strong></strong></td>
        <td align="center" class="fondo_claro"><input name="fecha_emision" type="text" class="fecha" id="fecha_emision"
        required maxlength="0" autocomplete="off" value="<?php echo fecha_hoy() ?>"
        onClick="displayCalendar(document.forms[0].fecha_emision,'yyyy-mm-dd',this)"
         />
          <img src="../images/calendario.png"  height="15"></td>
        <td align="center" class="fondo_claro">&nbsp;</td>
      </tr>
    </table>
<br>
    <table width="900" align='center' class='tabla_lista'>
      <thead><tr>
        <td width='102'><b>TIPO</b></td>
        <td width='179'><p align="left"><b>BANCO</b></p></td>
        <td width='81'><strong>REFERENCIA</strong></td>
        <td width='109'><strong>EMISION</strong></td>
        <td width='84'><strong>COBRO</strong></td>
        <td width='98'><strong>ESTADO</strong></td>
        <td width='75'><p align="right"><b>MONTO</b></p></td>
        <td width='10'>&nbsp;</td>
        <td width='70'><strong>ACCIONES</strong></td>
      </tr></thead>
      <?php

$sql = "SELECT * FROM pagos, pagos_mov, bancos
		WHERE pagos.id_pago = pagos_mov.id_pago
		AND pagos_mov.id_movimiento = $id_movimiento
		AND pagos.id_banco = bancos.id_banco
		ORDER BY pagos.fecha_emision ASC";
		
$res = mysqli_query($bd,$sql);

$cantidad = 0;

while($row=mysqli_fetch_array($res)){
echo "	<tr height='20'>
			<td align='center'><b>".$row["tipo"]."</b></td>
			<td align='left'>".$row["banco"]."</td>
			<td align='center'>".$row["referencia"]."</td>
			<td align='center'>".fecha($row["fecha_emision"],'corto')."</td>
			<td align='center'>".fecha($row["fecha_cobro"],'corto')."</td>
			<td align='center'>".estado_pago($row["estado"])."</td>
			<td align='right'>Bs. ".moneda(abs($row["monto"]),"SI")."</td>
			<td align='right'></td>
			<td align='right' width='15'>
			<img src='../images/mensajes/info.png' onclick='window.open(\"gen_pago_cheque.php?id_pago=".$row["id_pago"]."\")' width='16' height='16'>
			<img src='../images/mensajes/alerta.png' onclick='window.open(\"gen_pago_cheque_blanco.php?id_pago=".$row["id_pago"]."\")' width='16' height='16'><img src='../images/img_editar.png' onclick='window.location=\"mod_estado_pago1.php?id_pago=".$row["id_pago"]."&retorno=reg_pago1\"' width='16' height='16'>
			<img src='../images/img_borrar.png' onclick='window.location=\"eli_pago1.php?id_pago=".$row["id_pago"]."\"' width='16' height='16'>
			</td>
			</tr>\n
			";		
			
		$cantidad++;
		};
?>
      <tfoot><tr>
        <td colspan='2'><p align='left'><?php echo "<strong>".$cantidad. " REGISTROS</strong>"?></p></td>
        <td>&nbsp;</td>
        <td align="right" colspan='4'><strong>TOTAL: Bs. </strong><?php echo moneda(abs($total_movimiento["total_pagos"]),"SI") ?></td>
        <td align="center">&nbsp;</td>
        <td align="center">&nbsp;</td>
      </tr></tfoot>
    </table>
     </div>
</form>
</body>
</html>
<?php timer_fin(); ?>