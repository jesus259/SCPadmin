<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
timer_inicio();
?>

<html>
<head>
<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<body>
<form action="#" method="POST" name="formulario" id="formulario">
  <table width="800"   align="center" class="tabla_filtro">
    <thead><tr><td colspan="2">TIPOS DE OPERACIONES</td></tr></thead>
    <tbody><tr>
      <td width="445" class="espaciar"><strong>FILTRAR POR</strong>
        <select name="seleccion" id="seleccion">
          <option value="operacion">TIPO DE OPERACION</option>
        </select>
        &nbsp;
        <input name="variable" type="text" id="variable" maxlength="10" autocomplete="off"/>
        &nbsp;
        <input name="eliminar" type="submit" id="eliminar" value="FILTRAR"/></td>
      <td width="147" align="right" class="espaciar"><input name="registrar" type="button"  id="registrar" value="REGISTRAR" onClick="window.location='reg_operacion1.php'"/></td>
    </tr></tbody>
  </table>
</form>
<table width="800"   align='center' class='tabla_lista'>
  <thead><tr>
    <td width='55'><b>COD</b></td>
    <td width='509'><p align="left"><b>TIPO DE OPERACION</b></p></td>
    <td width='185'><strong>PARAMETRO</strong></td>
    <td width='13'>&nbsp;</td>
    <td width='18'>&nbsp;</td>
  </tr></thead>
<?php
$seleccion	= @$_REQUEST['seleccion'];
$variable	= @$_REQUEST['variable'];
$filtro = "";

if(!empty($fitro)){$filtro = " WHERE $seleccion LIKE '%$variable%' ";}

$sql = "SELECT * FROM operaciones $filtro ORDER BY id_operacion ASC";
$res  = mysqli_query($bd,$sql);
$cantidad = 0;
			   
while($row=mysqli_fetch_array($res)){
echo "<tbody><tr height='20'>
			<td align='center'><b>".$row["id_operacion"]."</b></td>
			<td align='left'>".$row["operacion"]."</td>
			<td align='center'>".$row["parametro"]."</td>
			<td align='center' width='15'><a href='mod_operacion1.php?id_operacion=".$row["id_operacion"]."'>
				<img src='../images/img_editar.png' width='16' height='16'></a></td>
			<td align='center' width='15'><a href='eli_operacion1.php?id_operacion=".$row["id_operacion"]."'>
				<img src='../images/img_borrar.png' width='16' height='16'></a></td>
			</tr></tbody>\n
			";		
		@$cantidad++;
		};
?>
  <tfoot><tr>
  	<td colspan='5'><?php echo "<strong>".$cantidad. " REGISTROS</strong>"?></td>
  </tr></tfoot>
</table>
</body> 
</html>
<?php timer_fin(); ?>