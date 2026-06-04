<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
$id=$_GET['id'];
$espeid=$conf->query("SELECT * FROM espe WHERE id = '$id'");
$esperow=$espeid->fetch_assoc();

if(isset ($_POST['mod_cargo'])){
	$id= $_POST['id'];
	$nivel= $_POST['nivel'];
	$porcentaje= $_POST['porcentaje'];
	
	$update=$conf->query("UPDATE espe SET nivel='$nivel', porcentaje='$porcentaje' WHERE id = '$id'");
	if ($update){
		header("location: conf_pago.php");
	}else{echo "error";exit();}
}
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
    <form method="POST" name="formulario" id="formulario" onSubmit="return confirm('¿ESTA SEGURO QUE DESEA CONTINUAR?')" >
  <table width="400" align="center" class="tabla_formulario">
    <thead><tr>
      <td>MODIFICAR NIVEL DE ESPECIALIDAD</td>
    </tr></thead>
    <tr>
      <td align="center">&nbsp;</td>
	  <input name="id" type="TEXT" value="<?echo $esperow['id']?>" required hidden /></td>
    </tr>
    <tr>
      <td align="center"><strong>nivel&nbsp;</strong>
        <input name="nivel" type="TEXT" value="<?echo $esperow['nivel']?>" required /></td>
    </tr>
      <tr>
        <td align="center"><strong>porcentuaje</strong> &nbsp;
          <input name="porcentaje" type="float" value="<?echo $esperow['porcentaje']?>" required /></td>
      </tr>
        <tr>
          <td align="center">&nbsp;</td>
        </tr>
        <tfoot>
        <tr>
      <td align="center"><input name="mod_cargo" type="submit" value="MODIFICAR"/></td>
    </tr></tfoot>
    </table>
</form>

</td>
  </tr>
</table>

</body>
</html>