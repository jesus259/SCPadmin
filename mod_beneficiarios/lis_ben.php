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
  <table width="100%"   align="center" class="tabla_filtro">
    <thead><tr><td colspan="2">BENEFICIARIOS</td></tr></thead>
    <tbody><tr>
      <td align="left" class="espaciar"><strong>FILTRAR POR</strong>
        <select name="seleccion" id="seleccion">
          <option value="rif_cedula">CEDULA</option>
          <option value="nombres">NOMBRES</option>
          <option value="tipo">TIPO</option>
          </select>
        &nbsp;
        <input name="variable" type="text" id="variable" maxlength="10"/>
        &nbsp;
        <input name="eliminar" type="submit" id="eliminar" value="FILTRAR"/></td>
      <td width="106" align="right" class="espaciar">
        <input name="registrar" type="button" id="registrar" value="REGISTRAR" onClick="window.location='reg_ben1.php'"/></td>
    </tr></tbody>
    </table>
</form>
<table width="100%"  align='center' class='tabla_lista'>
  <thead><tr>
    <td width='95'>RIF / CEDULA</td>
    <td width='539'>RAZON SOCIAL / NOMBRE</td>
    <td width='159'>TELEFONO</td>
    <td width='159'>EMAIL</td>
    <td width='159'>TIPO</td>
    <td width='5'></td>
    <td width='9'></td>
  </tr></thead>
  <?php

$seleccion	= @$_REQUEST['seleccion'];
$variable	= @$_REQUEST['variable'];

if($variable=='')
	{
	$sql = "SELECT * FROM beneficiarios WHERE tipo != 'EMPLEADO' ORDER BY nombres ASC";
	}
else
	{
	$sql = "SELECT * FROM beneficiarios WHERE tipo != 'EMPLEADO' AND $seleccion LIKE '%$variable%' ORDER BY nombres ASC";
	}
	$res = mysqli_query($bd,$sql);
				   				   				   
while($row=mysqli_fetch_array($res)){

echo "<tbody><tr height='20'>
			<td align='center'>
				<a href='mod_ben1.php?id_beneficiario=".$row["id_beneficiario"]."'>".beneficiario($row["id_beneficiario"],'rif_cedula')."</a></td>
			<td align='left'>".$row["nombres"]."</td>
			<td align='center'>".formato_telefono($row["telefono1"])."</a></td>
			<td align='left'>".$row["email"]."</a></td>
			<td align='center'>".$row["tipo"]."</a></td>
			<td align='center' width='15'><a href='mod_ben1.php?id_beneficiario=".$row["id_beneficiario"]."'>
				<img src='../images/img_editar.png' width='16' height='16'></a></td>
			<td align='center' width='15'><a href='eli_ben1.php?id_beneficiario=".$row["id_beneficiario"]."'>
				<img src='../images/img_borrar.png' width='16' height='16'></a></td>
			</tr></tbody>\n
			";		
		@$cantidad++;
		};
?>
  <tfoot><tr>
    <td colspan='7'><?php echo "<strong>".$cantidad. " REGISTROS</strong>"?></td>
  </tr></tfoot>
</table>
</body> 
</html>
<?php timer_fin(); ?>