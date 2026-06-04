<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
$cantidad = 0;
timer_inicio();

if(isset($_GET['delete_id'])){
    $id = intval($_GET['delete_id']);
    $sqlDel = "DELETE FROM resoluciones WHERE id = $id";
    if(mysqli_query($conf, $sqlDel)){
        echo "<script>alert('Registro eliminado correctamente');</script>";
    } else {
        echo "Error al eliminar: ".mysqli_error($conf);
    }
}
?>

<html>
<head>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<body>
<br>
<form action="#" method="POST" name="formulario" id="formulario">
  <table width="800"   align="center" class="tabla_filtro">
    <thead><tr><td colspan="2">RESOLUCIONES</td></tr></thead>
    <tbody><tr>
      <td width="147" align="right" class="espaciar"><input name="registrar" type="button"  id="registrar" value="REGISTRAR" onClick="window.location='reg_resolucion.php'"/></td>
    </tr></tbody>
  </table>
</form>
<br>
<table width="800" align='center' class="tabla_lista">
  <thead>
  <tr>
    <td width='69'><b>ID</b></td>
    <td width='305'><p align="left"><b>EMPLEADO</b></p></td>
    <td width='256'><p align="left"><b>RESOLUCION</b></p></td>
    <td width='11'>&nbsp;</td>
    <td width='14'>&nbsp;</td>
  </tr>
  </thead>
  <?php

	$sql = "SELECT * FROM resoluciones";
	$res = mysqli_query($conf,$sql);
				   				   
				   
while($row=mysqli_fetch_array($res)){
	$id = $row['id_beneficiario'];
	$benefsql = "SELECT * FROM beneficiarios WHERE id_beneficiario = '$id'";
	$benef = mysqli_query ($bd, $benefsql);
		$benefRow = mysqli_fetch_array($benef);

		$nombre = $benefRow['nombres'] . " " . $benefRow['apellidos'];

echo "<tbody><tr>
			<td align='center'><b>".$row["id"]."</b></td>
			<td align='left'>".$nombre."</td>
			<td align='left'>".$row["resolucion"]."</td>
			<td align='center' width='15'><a href='mod_res.php?id=".$row["id"]."'>
				<img src='../images/img_editar.png' width='16' height='16'></a></td>
			<td align='center' width='15'>
				<a href='?delete_id=". $row['id']." 
				   onclick='return confirm('¿Está seguro de eliminar este registro?')'>
					<img src='../images/img_borrar.png' width='16' height='16'>
				</a>
			</td>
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