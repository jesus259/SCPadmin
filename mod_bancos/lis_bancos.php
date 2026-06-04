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
  <table width="750" align="center" class="tabla_filtro">
    <thead><tr><td colspan="2">BANCOS</td></tr></thead>
    <tbody>
    <tr>
      <td align="left" class="espaciar"><strong>FILTRAR POR</strong>
        <select name="seleccion" id="seleccion">
          <option value="banco">BANCO</option>
          </select>
        &nbsp;
        <input name="variable" type="text" id="variable" maxlength="10" autocomplete="off"/>
        &nbsp;
        <input name="eliminar" type="submit" id="eliminar" value="FILTRAR"/></td>
      <td width="147" align="right" class="espaciar"><input name="registrar" type="button"  id="registrar" value="REGISTRAR" onClick="window.location='reg_banco1.php'"/></td>
    </tr>
    </tbody>
    </table>
</form>
<table width="750"   align='center' class='tabla_lista'>
  <thead><tr>
    <td width='60'>COD</td>	
    <td width='200'><p align="left">BANCO</p></td>
    <td width='200'><p align="left">NUMERO DE CUENTA</p></td>
    <td width='150'><p align="left">TIPO DE CUENTA</p></td>
    <td width='200'><p align="left">ASIGNACION</p></td>
    <td width='10'></td>
    <td width='10'></td>
  </tr></thead>
  <?php
$cantidad = 0;
$seleccion = @$_REQUEST['seleccion'];
$variable = @$_REQUEST['variable'];
$filtro = "";

if(!empty($variable)){$filtro = " WHERE $seleccion LIKE '%$variable%' ";}

	$sql = "SELECT * FROM bancos $filtro ORDER BY id_banco ASC";
	$res = mysqli_query($bd,$sql);  				   
				   
while($row=mysqli_fetch_array($res)){
echo "<tbody><tr height='20'>
			<td align='center'><b>".$row["id_banco"]."</b></td>
			<td align='left'>".$row["banco"]."</td>
			<td align='left'>".$row["nro_cuenta"]."</td>
      <td align='left'>".$row["tipo_cuenta"]."</td>
      <td align='left'>".$row["asignacion"]."</td>
			<td align='center' width='15'><a href='mod_banco1.php?id_banco=".$row["id_banco"]."'>
				<img src='../images/img_editar.png' width='16' height='16'></a></td>
			<td align='center' width='15'><a href='eli_banco1.php?id_banco=".$row["id_banco"]."'>
				<img src='../images/img_borrar.png' width='16' height='16'></a></td>
			</tr></tbody>\n
			";			
		@$cantidad++;
		};
?>
  <tfoot><tr><td colspan='7'><?php echo "<strong>".$cantidad. " REGISTROS</strong>"?></td></tr></tfoot>
</table>
</body> 
</html>
<?php timer_fin(); ?>