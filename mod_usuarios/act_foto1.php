<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>

<script language="JavaScript" type="text/javascript">
function val_formulario(theform)
{
	for (var i = 0; i < theform.length; i++)
	{
		if (theform[i].value == "")
			{
			alert ("Debe seleccionar un archivo de imagen");
			theform[i].focus();
			return false;
			document.getElementById("buscar")
			}
	}
return status;
}
</script>
</head>

<body>
<table width="100%" height="100%">
  <tr>
    <td align="center">
<form action="act_foto2.php" enctype="multipart/form-data" method="post">
  <table width="400" class="tabla_formulario">
    <thead><tr>
      <td>ACTUALIZAR FOTO</td>
    </tr></thead>
    <tr>
      <td align="center" class="espaciar_row">
        <?php
        $cedula_usu = $_REQUEST['cedula_usu'];
		
		$sql = "SELECT * FROM usuarios WHERE cedula_usu = $cedula_usu";
		$res = mysqli_query($conf,$sql);
		$usuario = mysqli_fetch_array($res);
		
		echo "<strong>".$usuario['nac']."-".$usuario['cedula_usu'].", </strong>";
		echo $usuario['nombre1']." ".$usuario['apellido1'];
		
		echo "<input name='nac' type='text' id='nac' value='".$usuario['nac']."' style='display:none'>";
		echo "<input name='cedula_usu' type='text' id='cedula' value='".$usuario['cedula_usu']."' style='display:none'>";
		?>
	</td>
    </tr>
    <tr>
      <td align="right">
      </td>
      </tr>
    <tr>
      <td align="center"><input id="imagen" name="imagen" size="30" type="file" accept="image/jpeg" required/></td>
    </tr>
    <tr>
      <td align="center"><strong>NOTA:</strong> EL SISTEMA SOLO ACEPTARA IMAGENES EN FORMATO <strong>JPG</strong></td>
    </tr>
    <tr>
      <td align="center">
      <input type="hidden" name="cedula_usu" id="cedula_usu" value="<?php echo $cedula_usu?>"></td>
    </tr>
    <tfoot><tr>
      <td align="center">
      	<input name="borrar" type="button" value="ELIMINAR FOTO ACTUAL" 
        onClick="window.location='eli_foto.php?cedula_usu=<?php echo $cedula_usu ?>'"/>
        &nbsp;&nbsp;
      <input name="submit" type="submit" value="ACTUALIZAR"/></td>
      </tr></tfoot>
  </table>
</form>
</td>
  </tr>
</table>
</body>
</html>