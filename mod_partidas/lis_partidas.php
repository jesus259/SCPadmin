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
    <thead><tr><td colspan="2" >LISTADO DE  PARTIDAS</td></tr></thead>
    <tbody>
    <tr>
    <td class="espaciar"><strong>FILTRAR POR</strong>&nbsp;
        <input name="variable" type="text" id="variable" maxlength="50" autocomplete="off" size="20"/>
        &nbsp;
      <input name="eliminar" type="submit"  id="eliminar" value="FILTRAR"/></td>
      <td width="30%" class="espaciar" align="right"><input name="registrar" type="button"  id="registrar" value="REGISTRAR" onClick="window.location='reg_partida1.php'"/></td>
    </tr>
    </tbody>
    </table>
</form>
<table width="100%"   align='center' class="tabla_lista">
  <thead><tr>
    <td width='30'><b>ID</b></td>
    <td width='139'><b>CODIGO</b></td>
    <td width='832'><p align="left"><b>PARTIDA</b></p></td>
    <td width='5'>&nbsp;</td>
    <td width='10'>&nbsp;</td>
  </tr></thead>
  <?php

$variable = @$_REQUEST['variable'];

if($variable=='')
	{
	$sql = "SELECT * FROM partidas ORDER BY cod_partida ASC";
	}
else
	{
	$sql = "SELECT * FROM partidas
			WHERE cod_partida LIKE '%$variable%'
			OR partida LIKE '%$variable%'
			ORDER BY cod_partida ASC";
	}
	
	$res = mysqli_query($bd,$sql);
				   				   
$cantidad = 0;

while($row=@mysqli_fetch_array($res)){
$cantidad++;
echo "<tbody><tr height='20'>
			<td align='center'>".$row["id_partida"]."</td>
			<td align='center'><a href='analisis_partida.php?id_partida=".$row["id_partida"]."'><b>".formato_cod_partida($row["cod_partida"])."</b></a></td>
			<td align='left' title='".$row["partida"]."'>".recortar_texto($row["partida"],80)."</td>
			<td align='center' width='15'><a href='mod_partida1.php?id_partida=".$row["id_partida"]."'>
				<img src='../images/img_editar.png' width='16' height='16'></a></td>
			<td align='center' width='15'><a href='eli_partida1.php?id_partida=".$row["id_partida"]."'>
				<img src='../images/img_borrar.png' width='16' height='16'></a></td>
			</tr></tbody>\n
			";			
		};
?>
  <tfoot><tr>
    <td colspan='5'><?php echo "<strong>".$cantidad. " REGISTROS</strong>"?></td>
  </tr></tfoot>
</table>
<?php timer_fin(); ?>
</body> 
</html>