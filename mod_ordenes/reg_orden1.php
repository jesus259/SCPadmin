<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

$id_req = $_REQUEST['id_req'];
$row = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM requisiciones WHERE id_req = $id_req"));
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
<table width="100%" height="100%">
  <tr>
    <td align="center">
    <form action="reg_orden2.php" method="post" name="formulario" id="formulario"
onSubmit="return confirm('Esta seguro que todos los datos suministrados son correctos?')">
    <table width="500" class="tabla_formulario">
      <thead><tr>
        <td align="center"><strong>REGISTRO DE NUEVA ORDEN DE <?php echo tipo_orden_req($row['tipo_req']); ?></strong></td>
      </tr></thead>
      <tr>
        <td align="center"><input type="hidden" name="id_req" id="id_req" value="<?php echo $id_req; ?>">&nbsp;
          <input type="hidden" name="tipo_req" id="tipo_req" value="<?php echo $row['tipo_req']; ?>"></td>
      </tr>
      <tr>
        <td align="center"><strong>FECHA DE ORDEN
          <input name="fecha_orden" type="text" class="fecha" id="fecha_orden"
        readonly="true" onClick="displayCalendar(document.forms[0].fecha_orden,'yyyy-mm-dd',this)" value="<?php echo $row['fecha_req'] ?>"/>
        <img src="../images/calendario.png"  height="15"></strong></td>
        </tr>
      <tr>
        <td align="center">&nbsp;</td>
      </tr>
      <tr>
        <td class="subtitulo"><strong>PROVEEDOR</strong></td>
      </tr>
      <tr>
        <td align="center">&nbsp;</td>
      </tr>
      <tr>
        <td align="center"><SELECT name='id_beneficiario' required>
          <option value='' selected>SELECCIONE UN PROVEEDOR...</option>
          <?php
            opciones_beneficiarios('PROVEEDOR', 'PROVEEDORES');
          ?>
        </SELECT></td> 
        </tr>
      <tr>
        <td align="right">&nbsp;</td>
      </tr>
      <tfoot><tr>
        <td align="center">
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