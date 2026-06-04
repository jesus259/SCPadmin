<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
$cantidad = 0;
timer_inicio();
?>

<html>
<head>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<body>
<form action="#" method="POST" name="formulario" id="formulario">
  <table width="800"   class="tabla_filtro" align="center">
    <thead>
    <tr>
      <td colspan="2">DEPARTAMENTOS</td>
    </tr>
    </thead>
    <tbody>
    <tr>
      <td width="445" align="left" class="espaciar"><strong>FILTRAR POR</strong>
        <select name="seleccion" id="seleccion">
          <option value="departamento">DEPARTAMENTO</option>
          </select>
        &nbsp;
        <input name="variable" type="text" id="variable" maxlength="10" autocomplete="off"/>
        &nbsp;
        <input name="eliminar" type="submit"  id="eliminar" value="FILTRAR"/></td>
      <td width="147" align="right" class="espaciar">
      <input name="registrar" type="button"  id="registrar" value="REGISTRAR" onClick="window.location='reg_departamento1.php'"/></td>
    </tr></tbody>
    </table>
</form>
<table width="800" align='center' class="tabla_lista">
  <thead>
  <tr>
    <td width='69'><b>COD</b></td>
    <td width='305'><p align="left"><b>DEPARTAMENTO</b></p></td>
    <td width='256'><p align="left"><b>REFERENCIA</b></p></td>
    <td width='11'>&nbsp;</td>
    <td width='14'>&nbsp;</td>
  </tr>
  </thead>
  <?php

$seleccion	= @$_REQUEST['seleccion'];
$variable	= @$_REQUEST['variable'];
$filtro = "";

if(!empty($variable)){$filtro = " WHERE $seleccion LIKE '%$variable%' ";}

	$sql = "SELECT * FROM departamentos $filtro ORDER BY cod_actividad ASC";
	$res = mysqli_query($bd,$sql);
				   				   
				   
while($row=mysqli_fetch_array($res)){
echo "<tbody><tr>
			<td align='center'><b>".$row["cod_actividad"]."</b></td>
			<td align='left'>".$row["departamento"]."</td>
			<td align='left'>".$row["referencia"]."</td>
			<td align='center' width='15'><a href='mod_departamento1.php?id_departamento=".$row["id_departamento"]."'>
				<img src='../images/img_editar.png' width='16' height='16'></a></td>
			<td align='center' width='15'><a href='eli_departamento1.php?id_departamento=".$row["id_departamento"]."'>
				<img src='../images/img_borrar.png' width='16' height='16'></a></td>
			</tr></tbody>\n
			";		
			
		@$cantidad++;
		};
?>
  <tfoot><tr><td colspan='5'><?php echo "<strong>".$cantidad. " REGISTROS</strong>"?></td></tr></tfoot>
</table>
</body> 
</html>
<?php timer_fin(); ?>	