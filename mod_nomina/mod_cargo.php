<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
$id=$_GET['cargo'];
$cargoid=$conf->query("SELECT * FROM cargos WHERE id = '$id'");
$cargorow=$cargoid->fetch_assoc();

if(isset ($_POST['mod_cargo'])){
	$id= $_POST['id'];
	$cargo= $_POST['cargo'];
	$jerarquia= $_POST['jerarquia'];
	$salario= $_POST['salario'];
	
	$update=$conf->query("UPDATE cargos SET cargo='$cargo', jerarquia='$jerarquia', salario='$salario' WHERE id = '$id'");
	if ($update){
		header("location: conf_pago.php");
	}else{echo "error";}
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
      <td>MODIFICAR CARGO</td>
    </tr></thead>
    <tr>
      <td align="center">&nbsp;</td>
	  <input name="id" type="TEXT" value="<?echo $cargorow['id']?>" required hidden /></td>
    </tr>
    <tr>
      <td align="center"><strong>CARGO&nbsp;</strong>
        <input name="cargo" type="TEXT" value="<?echo $cargorow['cargo']?>" required /></td>
    </tr>
      <tr>
        <td align="center"><strong>JERARQUIA</strong> &nbsp;
          <input name="jerarquia" type="NUMBER" value="<?echo $cargorow['jerarquia']?>" required /></td>
      </tr>
      <tr>
        <td align="center"><strong>SALARIO</strong>
          <input name="salario" type="number" value="<?echo $cargorow['salario']?>" required /></td>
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