<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
timer_inicio();
?>

<html>
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<link rel="stylesheet" media="screen" href="../funciones/calendar.css?random=20051112"></link>
<script type="text/javascript" language="javascript" src="../funciones/calendar.js?random=20060118"></script>
<script type="text/javascript" src="../funciones/funciones.js"></script>
</head>

<script language="javascript">
function val_fechas()
{	
	if(document.getElementById('fecha1').value > document.getElementById('fecha2').value)
		{
		alert("LA FECHA FINAL DEBE SER MAYOR A LA FECHA INICIAL");
		return false;
		}
}
</script>

<body>
<table width="100%" height="100%">
  <tr>
    <td align="center">
<form action="balance_impresion2.php" method="POST" name="formulario" id="formulario" onSubmit="return val_fechas()">
  <table width="550px" align="center" class="tabla_formulario">
    <thead><tr>
      <td>BALANCE GENERAL</td>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td width="856" height="79" align="center" class="espaciar"><table width="100%"   >
          <tr>
            <td width="30"><strong>ACT</strong></td>
            <td width="30"><strong>PAR</strong></td>
            <td width="30"><strong>GEN</strong></td>
            <td width="30"><strong>ESP</strong></td>
            <td width="30"><strong>SUB</strong></td>
            <td width="20">&nbsp;</td>
            <td width="350"><strong>DESCRIPCION DE PARTIDA</strong></td>
          </tr>
          <tr>
            <td><strong>
              <input name="act" type="text" maxlength="2" onKeyPress="return solo_numeros(event)" autocomplete="off" style="text-align:center; width: 30px"/>
            </strong></td>
            <td><strong>
              <input name="par" type="text" maxlength="3" onKeyPress="return solo_numeros(event)" autocomplete="off" style="text-align:center; width: 30px"/>
            </strong></td>
            <td><strong>
              <input name="gen" type="text" maxlength="2" onKeyPress="return solo_numeros(event)" autocomplete="off" style="text-align:center; width: 30px"/>
            </strong></td>
            <td><strong>
              <input name="esp" type="text" maxlength="2" onKeyPress="return solo_numeros(event)" autocomplete="off" style="text-align:center; width: 30px"/>
            </strong></td>
            <td><strong>
              <input name="sub" type="text" maxlength="2" onKeyPress="return solo_numeros(event)" autocomplete="off" style="text-align:center; width: 30px"/>
            </strong></td>
            <td>&nbsp;</td>
            <td>
              <input name="partida" type="text" style="width: 300px" autocomplete="off"/>
            </td>
          </tr>
        </table></td>
      </tr>
      <tr>
        <td height="45" align="center"><strong>ENTRE LAS FECHAS</strong><strong>&nbsp;&nbsp;
          <input name="fecha_inicio" type="text" id="fecha_inicio" readonly class="fecha"
             value="<?php echo sistema('periodo_inicio');?>"
              onClick="displayCalendar(document.forms[0].fecha_inicio,'yyyy-mm-dd',this)"/>
  &nbsp;&nbsp;Y&nbsp;&nbsp;
  <input name="fecha_cierre" type="text" id="fecha_cierre" readonly class="fecha"
              value="<?php echo sistema('periodo_cierre');?>" 
               onClick="displayCalendar(document.forms[0].fecha_cierre,'yyyy-mm-dd',this)"/>
  <span class="espaciar_row"><img src="../images/calendario.png"  height="15"></span></strong></td>
      </tr>
      </tbody>
    <tfoot>
      <tr>
        <td align="center">
          <input name="mostrar" type="submit"  id="mostrar" value="MOSTRAR REGISTROS" autofocus/></td>
      </tr>
      </tfoot>      
  </table>
</form>
    </td>
  </tr>
</table>
</body> 
</html>
<?php timer_fin(); ?>