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

</head>

<body>
<table width="100%" height="100%"   >
  <tr>
    <td align="center">
  
<!-- onSubmit="return (valida() && confirm('Esta seguro que todos los datos suministrados son correctos?'))"> -->

<form action="gen_reporte2.php" method="post" name="formulario" id="formulario"
onSubmit="return confirm('Esta seguro que los parametros suministrados son correctos?')">
    <table width="650" class="tabla_formulario">
      <thead><tr>
      	<td colspan="2" align="center">GENERAR REPORTE DE MOVIMIENTOS</td>
      </tr></thead>
      <tr>
        <td colspan="2" align="right">&nbsp;</td>
      </tr>
      <tr>
        <td colspan="2" align="center"><strong>DESDE EL DIA </strong><strong>
          <input name="fecha1" type="text" id="fecha1" class="fecha"
        readonly="true" onClick="displayCalendar(document.forms[0].fecha1,'yyyy-mm-dd',this)" value="<?php echo sistema('periodo_inicio') ?>"/>
          </strong><strong>&nbsp;&nbsp;HASTA EL DIA 
            <input name="fecha2" type="text" id="fecha2" class="fecha"
        readonly="true" onClick="displayCalendar(document.forms[0].fecha2,'yyyy-mm-dd',this)" value="<?php echo fecha_hoy() ?>"/>&nbsp;
             EN ORDEN 
             <select name="orden2" id="orden2">
               <option value="ASC" selected>ASCENDENTE</option>
               <option value="DESC">DESCENDENTE</option>
             </select> &nbsp;
             <img src="../images/calendario.png"  height="15"></strong></td>
        </tr>
      <tr>
        <td colspan="2" align="right">&nbsp;</td>
      </tr>
      <tr>
        <td width="158" align="right"><strong>TIPO DE MOVIMIENTO</strong></td>
        <td width="484" align="left"><select name='id_operacion'>
          <option value='' selected>TODOS</option>
          <?php
            opciones_operacion();
          ?>
          </select></td>
      </tr>
      <tr>
        <td colspan="2" align="center">&nbsp;</td>
      </tr>
      <tr>
        <td align="right"><strong>BENEFICIARIO</strong><br></td>
        <td align="left">
          <select name='id_beneficiario'>
          <option value='' selected>TODOS</option>
          <?php
            opciones_beneficiarios('ENTIDAD', 'ENTIDAD');
            opciones_beneficiarios('EMPLEADO', 'EMPLEADOS');
            opciones_beneficiarios('PROVEEDOR', 'PROVEEDORES');
            opciones_beneficiarios('GOBIERNO', 'GOBIERNO');
          ?>
          </select></td>
      </tr>
      <tr>
        <td colspan="2">&nbsp;</td>
      </tr>
      <tfoot><tr>
        <td colspan="2" align="center">
          <input name="boton_limpiar" type="reset"  id="boton_limpiar" value="LIMPIAR"/>
          &nbsp;
          <input name="generar" type="submit"  id="generar" value="GENERAR REPORTE"/></td>
      </tr></tfoot>
    </table>
</form>
</td>
</tr>
</table>
</body>
</html>