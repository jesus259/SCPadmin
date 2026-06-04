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
    <thead><tr><td colspan="2">LISTADO DE EMPLEADOS</td></tr></thead>
    <tbody><tr>
      <td align="left" class="espaciar"><strong>FILTRAR POR</strong>
        <select name="seleccion" id="seleccion">
          <option value="rif_cedula" selected>CEDULA</option>
          <option value="nombres">NOMBRES</option>
          <option value="apellidos">APELLIDOS</option>
          <option value="sexo">GENERO</option>
          <option value="direccion">DIRECCION</option>
          </select>
        &nbsp;
        <input name="variable" type="text" id="variable" autocomplete="off"/>&nbsp;
        <strong>ESTADO</strong>&nbsp;
        <select name="estado" id="estado">
          <option value="" selected>TODOS</option>
          <option value="ACTIVO">ACTIVO</option>
          <option value="INACTIVO">INACTIVO</option>
          </select>
        &nbsp;
        <input name="eliminar" type="submit"  id="eliminar" value="FILTRAR"/></td>
      <td align="right" class="espaciar"><input name="registrar" type="button"  id="registrar" value="REGISTRAR" onClick="window.location='reg_emp1.php'"/></td>
    </tr></tbody>
    </table>
</form>
<table width="100%"   align='center' class='tabla_lista'>
  <thead><tr>
    <td width='93'>CEDULA</td>
    <td>EMPLEADO</td>
    <td>TELEFONO</td>
    <td>EMAIL</td>
    <td>ANT</td>
    <td>NRO. CUENTA BDV</td>
    <td>NRO. CUENTA BIC</td>
    <td>ESTADO</td>
    <td width='10'>&nbsp;</td>
    <td width='10'>&nbsp;</td>
  </tr></thead>
  <?php
$estado	= @$_REQUEST['estado'];

$sql_busqueda = '';
if(!empty($_REQUEST['variable']))
	{$sql_busqueda = " AND ".$_REQUEST['seleccion']." LIKE '%".$_REQUEST['variable']."%' ";}

$sql_estado = '';
if(!empty($_REQUEST['estado']))
	{$sql_busqueda = " AND estado = '".$_REQUEST['estado']."' ";}

$sql = "SELECT * FROM beneficiarios WHERE tipo = 'EMPLEADO' $sql_estado $sql_busqueda ORDER BY rif_cedula ASC";
$res = mysqli_query($bd,$sql);						   

//echo "CODIGO SQL: ".$sql;

while($row=mysqli_fetch_array($res)){
	
	echo "<tbody><tr height='20'>
			<td align='center'>
				<a href='mod_emp1.php?rif_cedula=".$row["rif_cedula"]."'>".beneficiario($row["id_beneficiario"],'rif_cedula')."</a></td>
			<td align='left'>".$row["nombres"]." ".$row["apellidos"]."</td>
			<td align='center'>".formato_telefono($row["telefono1"])."</a></td>
			<td align='left'>".$row["email"]."</a></td>
			<td align='left'>".$row["antiguedad"]."</a></td>
			<td align='center'>".$row["nro_cuenta_bdv"]."</a></td>
			<td align='center'>".$row["nro_cuenta_bic"]."</a></td>
			<td align='center'>".$row["estado"]."</a></td>
			<td align='center' width='15'>
				<a href='mod_emp1.php?rif_cedula=".$row["rif_cedula"]."'>
				<img src='../images/img_editar.png' width='16' height='16'></a></td>
			<td align='center' width='15'>
				<a href='eli_emp1.php?id_beneficiario=".$row["id_beneficiario"]."'>
				<img src='../images/img_borrar.png' width='16' height='16'></a></td>
			</tr></tbody>\n
			";			
	@$cantidad++;
	};
?>
  <tfoot><tr>
    <td colspan='9'><?php echo "<strong>".$cantidad. " EMPLEADOS</strong>"?></td>
  </tr></tfoot>
</table>
</body> 
</html>
<?php timer_fin(); ?>