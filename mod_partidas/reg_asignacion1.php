<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
timer_inicio();
?>

<html>
<head>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<script src="../funciones/funciones.js"></script>

<body>
<form action="reg_asignacion2.php" method="POST" name="formulario" id="formulario">
  <table width="800px" align="center" class="tabla_filtro">
    <thead><tr>
      <td width="90%">PARTIDAS</td>
      <td width="10%"><input name="registrar" type="submit"  id="registrar" value="REGISTRAR"/></td>
    </tr></thead>
    </table>
   
  <br>
  <table width="800px"   align='center' class='tabla_lista'>
  <thead><tr>
    <td width='24'><b>ID</b></td>
    <td width='144'><b>CODIGO</b></td>
    <td width='606'><p align="left"><b>PARTIDA</b></p></td>
    <td width='0'></td>
    </tr></thead>
  <?php
$sql = "SELECT * FROM partidas WHERE NOT id_partida IN (SELECT id_partida FROM movimientos_detalles)";
//$sql = "SELECT * FROM partidas ORDER BY id_partida ASC";
$res = mysqli_query($bd,$sql);
				   				   
$cantidad = 0;

while($row=@mysqli_fetch_array($res)){
$cantidad++;
echo "<tbody><tr height='20'>
			<td align='center'>".$cantidad."</td>
			<td align='center'><b>".formato_cod_partida($row["cod_partida"])."</b></td>
			<td align='left'>".recortar_texto($row["partida"],80)."</td>
			<td align='center'>
			<input name='id_partida_".$cantidad."' id='id_partida_".$cantidad."' type='hidden' value='".$row["id_partida"]."'>
			<input name='activado_".$cantidad."' type='checkbox' value='1' checked>
			</td>
			</tr></tbody>\n
			";			
		};
?>
  <tfoot><tr>
    <td colspan='4'><?php echo "<strong>".$cantidad. " REGISTROS</strong>"?>&nbsp;</td>
    </tr>
  </table>
</form>
</body> 
</html>
