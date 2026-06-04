<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

$id = @$_REQUEST['id'];
$row = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM configuracion WHERE id = $id"));
$id = $row['id'];
$nombre_apellido = $row['firma_principal'];
$rif_cedula = $row['cedula_principal'];

if(!empty ($_POST['registrar'])){
	$id = $_POST['id'];
	$nombre_apellido = $_POST['nombre_apellido'];
	$rif_cedula      = $_POST['rif_cedula'];

	// Directorio donde se guardarán las imágenes
	$directorio = "../images/";

	// Procesar imagen de cédula
	$imgCedula = $_FILES['img_cedula']['name'];
	$tmpCedula = $_FILES['img_cedula']['tmp_name'];
	$nombreCedula = time()."_cedula_".basename($imgCedula);
	move_uploaded_file($tmpCedula, $directorio.$nombreCedula);

	// Procesar imagen de firma
	$imgFirma = $_FILES['img_firma']['name'];
	$tmpFirma = $_FILES['img_firma']['tmp_name'];
	$nombreFirma = time()."_firma_".basename($imgFirma);
	move_uploaded_file($tmpFirma, $directorio.$nombreFirma);

	// Guardar en BD solo los nombres de archivo
	$sql = "UPDATE configuracion 
			SET firma_principal='$nombre_apellido',
				cedula_principal='$rif_cedula',
				cedula_admon='$nombreCedula',
				firma_admon='$nombreFirma'
			WHERE id='$id'";

	if(mysqli_query($bd,$sql)){
		echo "Registro actualizado correctamente.";
		header ('location: ../main/confjef.php');
	}else{
		echo "Error al actualizar: ".mysqli_error($bd);
	}
}
?>
<html>
<head>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<script type="text/javascript" src="../funciones/funciones.js"></script>

<body>
<table width="100%" height="100%">
  <tr>
    <td>
<form method="post" name="formulario" id="formulario" 
      onSubmit="return confirm('¿Está seguro de que todos los datos son correctos?')" 
      enctype="multipart/form-data">
    <table width="600" class="tabla_formulario" align="center">
      <thead>
        <tr>
          <td colspan="2" align="center">REGISTRAR MÁXIMA AUTORIDAD</td>
        </tr>
      </thead>
      <tr>
        <td colspan="2" align="center">
          <input type="hidden" name="id" value="<?php echo $id; ?>">&nbsp;
        </td>
      </tr>
      <tr>
        <td width="200" align="right"><strong>NOMBRE Y APELLIDO</strong></td>
        <td width="400" align="left">
          <input name="nombre_apellido" type="text" size="40" required 
                 value="<?php echo $nombre_apellido; ?>" autocomplete="off">
        </td>
      </tr>
      <tr>
        <td align="right"><strong>RIF / CÉDULA</strong></td>
        <td>
          <input name="rif_cedula" type="text" maxlength="20" required 
                 value="<?php echo $rif_cedula; ?>" autocomplete="off">
        </td>
      </tr>
      <tr>
        <td align="right"><strong>IMG CÉDULA</strong></td>
        <td>
          <input type="file" name="img_cedula" accept="image/*">
        </td>
      </tr>
      <tr>
        <td align="right"><strong>IMG FIRMA</strong></td>
        <td>
          <input type="file" name="img_firma" accept="image/*">
        </td>
      </tr>
      <tfoot>
        <tr>
          <td colspan="2" align="center">
            <?php boton_volver(); ?>&nbsp;
            <input name="registrar" type="submit" value="GUARDAR"/>
          </td>
        </tr>
      </tfoot>
    </table>
</form>
</td>
  </tr>
</table>

</body>
</html>