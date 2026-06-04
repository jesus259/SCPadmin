<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

$id_pago = $_REQUEST['id_pago'];
$retorno = $_REQUEST['retorno'];
$pago = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM pagos WHERE id_pago = '$id_pago'"));

if($pago['monto']>0){$parametro = 1;}else{$parametro = -1;}
$monto = formato_moneda(abs($pago['monto']),"ITALIANO");
?>

<html>
<head>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

<script type="text/javascript" src="../funciones/funciones.js"></script>
<link rel="stylesheet" media="screen" href="../funciones/calendar.css?random=20051112"></link>
<script type="text/javascript" language="javascript" src="../funciones/calendar.js?random=20060118"></script>

<script>
function valida(){

if(document.getElementById('estado').value == 'TRANSITO')
	{
	return confirm("ESTA SEGURO DE QUE TODOS LOS DATOS SON CORRECTOS");
	}
else
	{	
	if(document.getElementById('fecha_cobro').value == '' || document.getElementById('referencia').value == '')
		{	
		alert("LA FECHA DE PAGO/ABONO O EL NUMERO DE REFERENICA NO PUEDEN ESTAR VACIOS");
		return false;
		}
	else
		{	
		var fecha1 = document.getElementById('fecha_emision').value;
		var fecha2 = document.getElementById('fecha_cobro').value;

		if(fecha2 >= fecha1)
			{	
			return confirm("ESTA SEGURO DE QUE TODOS LOS DATOS SON CORRECTOS");
			}
		else
			{	
			alert("LA FECHA DE COBRO NO PUEDE SER MENOR A LA FECHA DE EMISION");
			return false;
			}
		}
	}
}

</script>

</head>

<body onLoad="ContarCaracteres(formulario.descripcion2,formulario.contador,50)">
<table width="100%" height="100%">
  <tr>
    <td>
<form action="mod_estado_pago2.php" method="post" name="formulario" id="formulario" onSubmit="return valida()">
    <table width="400" align="center" class="tabla_formulario">
     <thead><tr>
       <td colspan="2" align="center">MODIFICAR ESTADO DE PAGO
         <input name="id_pago" type="hidden" id="id_beneficiario" value="<?php echo $pago['id_pago']; ?>"/>
         <input name="retorno" type="hidden" id="retorno" value="<?php echo $retorno; ?>"/></td>
     </tr></thead>
      <tr class="subtitulo">
        <td align="right"><strong>TIPO</strong></td>
        <td align="left"><strong><?php echo $pago['tipo'] ?></strong>
  <input name="tipo" type="hidden" id="tipo" value="<?php echo $pago['tipo']; ?>"/></td>
      </tr>
      <tr>
        <td align="right"><strong>FECHA DE EMISION</strong></td>
        <td align="left">
          <input name="fecha_emision" type="text" class="fecha" id="fecha_emision"
        required maxlength="0" autocomplete="off" value="<?php echo $pago['fecha_emision']; ?>"
        onClick="displayCalendar(document.forms[0].fecha_emision,'yyyy-mm-dd',this)"
         />
          <img src="../images/calendario.png"  height="15"></td>
      </tr>
      <tr>
        <td align="right"><strong>NRO DE REFERENCIA</strong></td>
        <td align="left">
          <input name="referencia" type="text" id="referencia" maxlength="15"
          value="<?php echo $pago['referencia'] ?>" onKeyPress="return solo_numeros(event)"
              autocomplete="off" style="width:120px; text-align:center" >
          </td>
      </tr>
      <tr>
        <td align="right"><strong>MONTO</strong></td>
        <td align="left">
          <input name="monto" type="text" id="monto" maxlength="20" required autocomplete="off" value="<?php echo $monto ?>"
                style="width:100px; text-align: right" onKeyPress="return solo_numeros(event)" onKeyUp="AmountFormatter(this.id);">
        </span></td>
      </tr>
      <tr>
        <td width="194" align="right"><strong>ESTADO</strong></td>
        <td align="left">
        <?php
		select_estado_pago($id_pago);		
		?>
          <input name="parametro" type="hidden" id="parametro" value="<?php echo $parametro; ?>"/></td>
      </tr>
      <tr>
        <td align="right"><strong>FECHA DE PAGO/ABONO</strong></td>
        <td align="left">
          <input name="fecha_cobro" type="text" class="fecha" id="fecha_cobro"
        maxlength="0" autocomplete="off" value="<?php if($pago['fecha_cobro'] <> ""){echo $pago['fecha_cobro'];}else{echo $pago['fecha_emision'];} ?>"
        onClick="displayCalendar(document.forms[0].fecha_cobro,'yyyy-mm-dd',this)"
         />
          <img src="../images/calendario.png"  height="15"></td>
      </tr>
      <tr class="subtitulo">
        <td colspan="2" align="center"><strong>DESCRIPCION</strong></td>
      </tr>
      <tr>
        <td colspan="2" align="center">
          <br>
          <select name="descripcion1" id="descripcion1" style="width: 350px">
            <option value=""></option>
            <?php
			@$id_movimiento = pago_tiene_mov($id_pago);
			if($id_movimiento>0)
				{
				$opcion = operacion_movimiento($id_movimiento)." (".nro_movimiento($id_movimiento).")"; 
				echo "<option value='$opcion'>".$opcion."</option>";
				}			
			?>
            <option value="COMISION">COMISION</option>
            <option value="COMISION PROCESO NOMINA">COMISION PROCESO NOMINA</option>
            <option value="COMISION ALTO VALOR">COMISION ALTO VALOR</option>
            <option value="INTERES">INTERES</option>
            </select>
          <br>
          <br>
          <textarea name="descripcion2" id="descripcion2" rows="3" placeholder="" style="width: 350px"
                      
        onkeydown="ContarCaracteres(this.form.descripcion2,this.form.contador,50);"
        onkeyup="ContarCaracteres(this.form.descripcion2,this.form.contador,50); "><?php echo $pago['descripcion']; ?></textarea>
          <br>
          <font color="#999999">Caracteres restantes
            <input readonly type="text" name="contador" size="3" maxlength="3" value="50" style="border:none; font-family: Arial; font-size: 8pt; color: #999999">
            </font></td>
      </tr>
      <tfoot><tr>
        <td colspan="2" align="center"><input name="guardar" type="submit"  id="guardar" value="GUARDAR"/></td>
      </tr></tfoot>
    </table>
</form>
</td>
  </tr>
</table>

</body>
</html>