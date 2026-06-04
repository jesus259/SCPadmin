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
<table width="100%" height="100%">
  <tr>
    <td align="center">
<form action="reg_partidas_ret2.php" method="post" name="formulario" id="formulario"
onSubmit="return confirm('Esta seguro que todos los datos suministrados son correctos?')">
    <table width="600" class="tabla_formulario">
      <thead><tr>
        <td colspan="2" align="center">CARGA DE PARTIDAS PARA RETENCIONES</td>
      </tr></thead>
      <tbody>
      <tr>
        <td colspan="2" class="subtitulo">SELECCIONE LA ACTIVIDAD (XX) ADECUADA PARA LAS PARTIDAS DE RETENCIONES</td>
      </tr>
      <tr>
        <td colspan="2" align="center">&nbsp;</td>
      </tr>
      <tr>
        <td colspan="2" align="center">
		<?php 	
		$sql = mysqli_query($bd,"SELECT * FROM departamentos ORDER BY cod_actividad");
		echo "<SELECT name='cod_actividad'>";
		echo "<option value='' selected></option>";
		while ($departamento=mysqli_fetch_object($sql))
			{
			echo "<option value='$departamento->cod_actividad'>$departamento->cod_actividad - $departamento->departamento ($departamento->referencia)</option>";
			}
	echo "</SELECT>";	 ?></td> 
      </tr>
      <tr>
        <td colspan="2" align="center">&nbsp;</td>
      </tr>
      </tbody>
      <tfoot>
      <tr>
        <td colspan="2" align="center"><input name="cargar" type="submit"  id="cargar" value="CARGAR"/></td>
      </tr></tfoot>
    </table>
</form>
</td>
</tr>
</table>
</body>
</html>