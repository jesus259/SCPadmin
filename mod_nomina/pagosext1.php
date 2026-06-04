<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
$buscar=$conf->query("SELECT * FROM adicionales_nomina WHERE tipo='2' AND estado='ACTIVO'");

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
    <form action="pagosext2.php" method="GET" name="formulario" id="formulario" onSubmit="return confirm('¿ESTA SEGURO QUE DESEA CONTINUAR?')" >
  <table width="400" align="center" class="tabla_formulario">
    <thead><tr>
      <td>GENERAR NOMINA</td>
    </tr></thead>
    <tr>
      <td align="center">&nbsp;</td>
    </tr>
    <tr>
      <td align="center"><strong>FEHCA&nbsp;</strong>
        <input name="fecha" type="date" required/></td>
    </tr>
      <tr>
    <td align="center"><strong>BONIFICACION</strong> &nbsp;
        <select name="BONO" id="bonoSelect" required>
            <option value="">Seleccione una bonificación</option>
            <?php while ($resultado=$buscar->fetch_assoc()){ ?>
                <option value="<?php echo $resultado['id']; ?>">
                    <?php echo $resultado['descripcion']; ?>
                </option>
            <?php } ?>
        </select>
    </td>
	</tr>
	
	<tr>
		<td align="center"><strong>MONTO MENSUAL</strong>
			<input name="monto" id="montoInput" type="text" required readonly />
		</td>
	</tr>
  <tr>
		<td align="center"><strong>PARTIDA A CARGAR</strong>
			<input name="partida" id="partidaInput" type="text" required readonly />
		</td>
	</tr>
	
        <tr>
          <td align="center">&nbsp;</td>
        </tr>
        <tfoot>
        <tr>
      <td align="center"><input name="ext" type="submit" value="GENERAR"/></td>
    </tr></tfoot>
    </table>
</form>

</td>
  </tr>
</table>
<script>
document.getElementById('bonoSelect').addEventListener('change', function() {
    var bonoId = this.value;
    var montoInput = document.getElementById('montoInput');

    if (bonoId) {
        // Realiza una solicitud AJAX para obtener el monto
        fetch('getmonto.php?id=' + bonoId)
            .then(response => response.json())
            .then(data => {
                if (data.monto) {
                    montoInput.value = data.monto; // Actualiza el campo de monto
                    partidaInput.value = data.partida; // Actualiza el campo de partida
                } else {
                    montoInput.value = ''; // Limpia el campo si no hay monto
                    partidaInput.value = ''; // Limpia el campo si no hay partida
                }
            })
            .catch(error => console.error('Error:', error));
    } else {
        montoInput.value = ''; // Limpia el campo si no se selecciona nada
    }
});
</script>
</body>
</html>
