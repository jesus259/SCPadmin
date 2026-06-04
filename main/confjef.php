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
<br>
<br>
<table width="800" align='center' class="tabla_lista">
  <thead>
  <tr>
    <td width='69'><b>ID</b></td>
    <td width='305'><p align="left"><b>NOMBRE Y APELLIDO</b></p></td>
    <td width='256'><p align="left"><b>RIF/CEDULA</b></p></td>
    <td width='256'><p align="left"><b>IMG CEDULA</b></p></td>
    <td width='256'><p align="left"><b>IMG FIRMA</b></p></td>
    <td width='11'>&nbsp;</td>
  </tr>
  </thead>
  <?php
	$sql = "SELECT * FROM configuracion";
	$res = mysqli_query($bd,$sql);
				   				   
				   
while($row=mysqli_fetch_array($res)){
echo "<tbody><tr>
			<td align='center'><b>".$row["id"]."</b></td>
			<td align='left'>".$row["firma_principal"]."</td>
			<td align='left'>".$row["cedula_principal"]."</td>
			<td align='left'><img style='width: 50%;' src='../images/".$row["cedula_admon"]."'></td>
			<td align='left'><img style='width: 50%;' src='../images/".$row["firma_admon"]."'></td>
			<td align='center' width='15'><a href='../mod_departamentos/mod_jef.php?id=".$row["id"]."'>
				<img src='../images/img_editar.png' width='16' height='16'></a></td>
			</tr></tbody>\n
			";		
			
		};
?>
  <tfoot><tr><td colspan='6'><?php echo "<strong>MAXIMA AUTORIDAD DEL INSTITUTO</strong>"?></td></tr></tfoot>
</table>
</body> 
</html>
<?php timer_fin(); ?>	