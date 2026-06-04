<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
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
<table width="100%" height="100%"   >
  <tr>
    <td align="center">
<form action="reg_inicial2.php" method="post" name="formulario" id="formulario"
onSubmit="return confirm('Esta seguro que todos los datos suministrados son correctos?')">
    <table width="450" class="tabla_formulario">
      <thead><tr>
        <td colspan="2" align="center">REGISTRO DE SALDO INICIAL EN BANCO</td>
      </tr></thead>
      <tr>
        <td colspan="2" align="center" class="subtitulo"><strong>
          <?php
		  	@$id_banco = $_REQUEST['id_banco'];
			$banco = bancos($id_banco,'banco');
			$nro_cuenta = bancos($id_banco,'nro_cuenta');
			echo "$banco ($nro_cuenta)";
			?>
          </strong></td>
      </tr>
      <tr>
        <td colspan="2" align="center">&nbsp;</td>
      </tr>
      <tr>
        <td width="45%" align="right"><strong>FECHA</strong></td>
        <td width="55%"><input name="fecha" type="text" class="fecha" id="fecha"
        readonly="true" onClick="displayCalendar(document.forms[0].fecha,'yyyy-mm-dd',this)" value="<?php echo sistema("periodo_inicio") ?>"/>
          <img src="../images/calendario.png"  height="15"></td>
      </tr>
      <tr>
        <td align="right"><strong>MONTO</strong></td>
        <td align="left">
          <input name="monto" type="text" id="monto" maxlength="20" required autocomplete="off" placeholder="0,00"
                class="monto" onKeyPress="return solo_numeros(event)" onKeyUp="AmountFormatter(this.id);">
          </td> 
      </tr>
      <tr>
        <td colspan="2" align="center"><input type="hidden" name="id_banco" id="id_banco" value="<?php echo $id_banco; ?>">&nbsp;</td>
      </tr>
      <tfoot><tr>
        <td colspan="2" align="center"><input name="registrar" type="submit"  id="registrar" value="REGISTRAR"/></td>
      </tr></tfoot>
    </table>
</form>
</td>
</tr>
</table>
</body>
</html>