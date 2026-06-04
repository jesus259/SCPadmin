<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
@$id_banco = $_REQUEST['id_banco'];
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<script type="text/javascript" src="../funciones/funciones.js"></script>
<link rel="stylesheet" media="screen" href="../funciones/calendar.css?random=20051112"></link>
<script type="text/javascript" language="javascript" src="../funciones/calendar.js?random=20060118"></script>

<script language="javascript">
function ContarCaracteres(field, count, max) {
if (field.value.length > max)
field.value = field.value.substring(0, max);
else
count.value = max - field.value.length;
}
</script>
</head>

<body>
<table width="100%" height="100%">
  <tr>
    <td align="center">
 <!-- onSubmit="return (valida() && confirm('Esta seguro que todos los datos suministrados son correctos?'))"> -->
<form action="reg_otros2.php" method="post" name="formulario" id="formulario"
onSubmit="return confirm('Esta seguro que todos los datos suministrados son correctos?')">
    <table width="450" class="tabla_formulario">
      <thead><tr>
        <td colspan="3" align="center"><strong>REGISTRO DE OTROS DEBITOS O CREDITOS</strong></td>
      </tr></thead>
      <tr class="subtitulo">
        <td colspan="3" align="center"><strong>
          <?php
			$banco = bancos($id_banco,'banco');
			$nro_cuenta = bancos($id_banco,'nro_cuenta');
			echo "$banco ($nro_cuenta)";
			?>
          </strong>
          <input name="id_banco" type="hidden" value="<?php echo $id_banco; ?>"></td>
      </tr>
      <tr class="espaciar_row">
        <td colspan="3" align="center"><strong>TIPO </strong> 
          <select name="tipo" id="tipo" required style="width:150px; text-align:center">
            <option value="" selected>SELECCIONE...</option>
            <option value="TRANSFERENCIA (+)">TRANSFERENCIA (+)</option>
            <option value="TRANSFERENCIA (-)">TRANSFERENCIA (-)</option>
            <option value="CHEQUE (+)">CHEQUE (+)</option>
            <option value="CHEQUE (-)">CHEQUE (-)</option>
            <option value="COMISION">COMISION</option>
            <option value="INTERES">INTERES</option>
            </select></td>
      </tr>
      <tr class="subtitulo">
        <td>FECHA</td>
        <td>REFERENCIA</td>
        <td>MONTO</td>
      </tr>
      <tr class="espaciar_row">
        <td align="center"><strong>
          <input name="fecha" type="text" class="fecha" id="fecha"
        readonly="true" onClick="displayCalendar(document.forms[0].fecha,'yyyy-mm-dd',this)" value="<?php echo fecha_hoy() ?>"/>
          </strong><strong> <img src="../images/calendario.png"  height="15"></strong></td>
        <td align="center"><input name="referencia" type="text" id="referencia" maxlength="15" required
              autocomplete="off" style="width:120px; text-align: center" onKeyPress="return solo_numeros(event)"></td>
        <td align="center"><input name="monto" type="text" id="monto" maxlength="20" required autocomplete="off" placeholder="0,00"
           style="width:100px; text-align: right" onKeyPress="return solo_numeros(event)" onKeyUp="AmountFormatter(this.id);"></td> 
      </tr>
      <tr class="subtitulo">
        <td colspan="3" >DESCRIPCION</td>
      </tr>
      <tr>
        <td colspan="3" align="center"><br>
          <select name="descripcion1" id="descripcion1" style="width: 400px">
          <option value=""></option>
          <option value="COMISION">COMISION</option>
          <option value="COMISION PROCESO NOMINA">COMISION PROCESO NOMINA</option>
          <option value="COMISION ALTO VALOR">COMISION ALTO VALOR</option>
          <option value="INTERES">INTERES</option>
          </select>
          <br>
          <br>
          <textarea name="descripcion2" id="descripcion2" style="width: 400px" rows="3" placeholder="ESCRIBA AQUI..."
                      
        onkeydown="ContarCaracteres(this.form.descripcion2,this.form.contador,50);"
        onkeyup="ContarCaracteres(this.form.descripcion2,this.form.contador,50); "></textarea>
          <br>
          <font color="#999999">Caracteres restantes
            <input readonly type="text" name="contador" size="3" maxlength="3" value="50" style="border:none; font-family: Arial; font-size: 8pt; color: #999999">
            <br>
          </font></td>
      </tr>
      <tfoot><tr>
        <td colspan="3" align="center">
          <input name="boton_limpiar" type="reset"  id="boton_limpiar" value="LIMPIAR"/>
          &nbsp;
          <input name="registrar" type="submit"  id="registrar" value="REGISTRAR"/></td>
      </tr></tfoot>
    </table>
</form>
</td>
</tr>
</table>
</body>
</html>