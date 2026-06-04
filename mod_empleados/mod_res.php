<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

$id = $_GET['id'];
$consulta = "SELECT * FROM resoluciones WHERE id = '$id'";
$consultabd = mysqli_query ($conf, $consulta);
$resol = mysqli_fetch_array($consultabd);

$id_beneficiario = $resol['id_beneficiario'];
$nombres = mysqli_query ($bd, "SELECT * FROM beneficiarios WHERE id_beneficiario = '$id_beneficiario'");
$row_nombres = mysqli_fetch_array ($nombres);
$nombre = $row_nombres['nombres'];

if (!empty ($_POST['mod_resolucion'])){
	$id = $_POST['id'];
	$resolucion = $_POST['resolucion'];
	$empleado = $_POST['empleado'];
	
	$actualizar = mysqli_query ($conf, "UPDATE resoluciones SET id_beneficiario='$empleado',resolucion='$resolucion' WHERE id = '$id'");
		if ($actualizar){
			header ('location: resoluciones.php');
		}else{
			echo "Error al actualizar el registro";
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
		<input type="hidden" name="id" value="<?php echo $resol['id']?>">
        </tr>
      <tr>
        <td align="center"><strong>DATOS DE LA RESOLUCION</strong>
        <textarea name="resolucion" onkeyup="contarLetras(this)" required autocomplete="off"><?php echo $resol['resolucion']?></textarea>
		<p>Letras escritas: <span id="contador">0</span>/500</p>
		</td>
        </tr>
      <tr>
        <td align="center"><strong>EMPLEADO </strong>
          <select name="empleado" id="empleado" required>
          <option value="<?php echo $id_beneficiario?>" selected><?php echo $nombre?></option>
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
          <input name="mod_resolucion" type="submit" id="boton_registrar" value="REGISTRAR"/>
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