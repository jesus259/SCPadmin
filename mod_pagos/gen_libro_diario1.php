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
  
<!-- onSubmit="return (valida() && confirm('Esta seguro que todos los datos suministrados son correctos?'))"> -->

<form action="gen_libro_diario2.php" method="post" name="formulario" id="formulario"
onSubmit="return confirm('Esta seguro que los parametros suministrados son correctos?')">
    <table width="500" class="tabla_formulario">
      <thead><tr>
        <td width="642" align="center">LIBRO DIARIO</td>
      </tr></thead>
      <tr>
        <td align="center">&nbsp;</td>
      </tr>
      <tr>
        <td align="center"><strong>BANCO&nbsp;</strong>
          <?php
			// SELECT DE BANCOS ------------------------------------------------------------------------------------------
			echo "<SELECT name='id_banco' required>";
			echo "<option value='' selected>SELECCIONE...</option>";
			
			// SQL DE BANCOS
			$sql = mysqli_query($bd,"SELECT * FROM bancos ORDER BY id_banco");
			
			// RELLENADO DE FILAS				
			while($banco=mysqli_fetch_object($sql))
				{
				echo "<option value='$banco->id_banco'>$banco->banco ($banco->nro_cuenta)</option>";
				}
			echo "</SELECT>";
			//FIN DE SELECT BANCOS  ------------------------------------------------------------------------------------------
			?></td>
      </tr>
      <tr>
        <td align="center">&nbsp;</td>
      </tr>
      <tr>
        <td align="center"><strong>MES 
          <select name="mes" id="mes" style="width:150px; text-align:center">
            <option value="" selected>SELECCIONE...</option>
            <option value="ENERO">ENERO</option>
            <option value="FEBRERO">FEBRERO</option>
            <option value="MARZO">MARZO</option>
            <option value="ABRIL">ABRIL</option>
            <option value="MAYO">MAYO</option>
            <option value="JUNIO">JUNIO</option>
            <option value="JULIO">JULIO</option>
            <option value="AGOSTO">AGOSTO</option>
            <option value="SEPTIEMBRE">SEPTIEMBRE</option>
            <option value="OCTUBRE">OCTUBRE</option>
            <option value="NOVIEMBRE">NOVIEMBRE</option>
            <option value="DICIEMBRE">DICIEMBRE</option>
            </select>
          &nbsp;<img src="../images/calendario.png"  height="15"></strong></td>
      </tr>
      <tr>
        <td align="center">&nbsp;</td>
      </tr>
      <tfoot><tr>
        <td align="center"><input name="generar" type="submit"  id="generar" value="GENERAR"/></td>
        <input name="generar_todos" type="submit" id="generar_todos" value="GENERAR 12 MESES"/>

      </tr></tfoot>
    </table>
</form>
</td>
</tr>
</table>
</body>
</html>