<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

$sql = "SELECT * FROM movimientos WHERE id_operacion='3' ORDER BY nro_movimiento ASC";
$resultado = $bd->query($sql);
$compra_servicio = "SELECT * FROM requisiciones ORDER BY id_req ASC";
$ordencs = $bd->query($compra_servicio);
?>
        
<html>
<head>
<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<script type="text/javascript" src="../funciones/funciones.js"></script>
</head>

<body>

<table width="100%" height="100%">
  <tr>
    <td>
    <form action="gen_procedimiento2.php" method="GET" name="formulario" id="formulario" onSubmit="return confirm('¿ESTA SEGURO QUE DESEA CONTINUAR?')" >
  <table width="400" align="center" class="tabla_formulario">
    <thead><tr>
      <td>GENERAR PROCEDIMIENTO DE CONTRATACION</td>
      
    </tr></thead>
    <tr>
      <td align="center">&nbsp;</td>
    </tr>
      <tr>
		<td align="center"><strong>TIPO DE PROCEDIMIENTO</strong>
          <select name="tipo">
			<option value="invP">INVITACION y BASE PRESUPUESTARIA</option>
		  </select><br><br>
		  <strong>ORDEN DE PAGO</strong>
		  <select name="op">
			<?if ($resultado->num_rows > 0) {
				
				// Recorrer los resultados y generar las opciones del select
				while ($fila = $resultado->fetch_assoc()) {
					echo '<option value="' . $fila['nro_movimiento'] . '">' . $fila['nro_movimiento'] . '</option>';
				}
				
			} else {
				echo "No se encontraron resultados.";
			}?>
		  </select><br><br>
		  <strong>ORDEN DE COMPRA/SERVICIO</strong>
		  <select name="cs">
			<?if ($ordencs->num_rows > 0) {
				
				// Recorrer los resultados y generar las opciones del select
				while ($cs = $ordencs->fetch_assoc()) {
					echo '<option value="' . $cs['id_req'] . '">' . $cs['tipo_req']." - ". $cs['nro_req'] . '</option>';
				}
				
			} else {
				echo "No se encontraron resultados.";
			}?>
		  </select>
		  </td>
      </tr>
        <tr>
          <td align="center">&nbsp;</td>
        </tr>
        <tfoot>
        <tr>
      <td align="center"><input name="proc" type="submit" value="GENERAR"/></td>
    </tr></tfoot>
    </table>
</form>

</td>
  </tr>
</table>

</body>
</html>
