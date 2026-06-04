<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

if(!empty ($_POST['reg_resolucion'])){
	// Recibir datos del formulario
	$id_beneficiario = $_POST['empleado']; 
	$resolucion      = $_POST['resolucion'];

		// Insertar en la tabla resolucion (BD $conf)
		$sqlInsert = "INSERT INTO resoluciones (id_beneficiario, resolucion)
					  VALUES ('$id_beneficiario', '".mysqli_real_escape_string($conf,$resolucion)."')";

		if(mysqli_query($conf, $sqlInsert)){
			echo "Registro guardado correctamente.";
			header ('location: resoluciones.php');
		} else {
			echo "Error al guardar: ".mysqli_error($conf);
		}
}
?>
<html>
<head>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<script type="text/javascript" src="../funciones/funciones.js"></script>

<body>
<script>
function contarLetras(textarea) {
    // Obtiene la longitud del texto
    var cantidad = textarea.value.length;
    // Muestra el resultado en el span con id "contador"
    document.getElementById("contador").textContent = cantidad;
}
</script>
  <table width="100%" height="100%">
  <tr>
    <td align="center">
<form method="post" name="formulario" id="formulario" onSubmit="return confirm('ESTA SEGURO DE QUE TODOS LOS DATOS SON CORRECTOS')">
    <table width="400" class="tabla_formulario">
      <thead><tr>
        <td align="center">REGISTRAR RESOLUCION</td>
      </tr></thead>
      <tr>
        <td align="right">&nbsp;</td>
        </tr>
      <tr>
        <td align="center"><strong>DATOS DE LA RESOLUCION</strong>
        <textarea name="resolucion" onkeyup="contarLetras(this)" required autocomplete="off"></textarea>
		<p>Letras escritas: <span id="contador">0</span>/500</p>
		</td>
        </tr>
      <tr>
        <td align="center"><strong>EMPLEADO </strong>
          <select name="empleado" id="empleado" required>
          <option value="" selected></option>
		<?php
			$sqlBenef = "SELECT id_beneficiario, rif_cedula, nombres, apellidos, tipo, jerarquia
						 FROM beneficiarios
						 WHERE tipo = 'EMPLEADO' 
						   AND jerarquia <= 2
						 ORDER BY apellidos ASC";

			$resBenef = mysqli_query($bd, $sqlBenef);

			while($row = mysqli_fetch_assoc($resBenef)) {
				echo "<option value='".$row['id_beneficiario']."'>".
					  $row['rif_cedula']." - ".
					  $row['nombres']." ".$row['apellidos']."</option>";
			}
		?>

        </select>
        </td>
      </tr>
      <tr>
        <td>&nbsp;</td>
      </tr>
      <tfoot><tr>
        <td align="center">
          <input name="reg_resolucion" type="submit" id="boton_registrar" value="REGISTRAR"/>
          </td>
      </tr></tfoot>
    </table>
    </form>
   	</td>
  </tr>
</table>

<?php

?>
</body>
</html>