<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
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
  <table width="75%" align="center" class="tabla_lista">
    <thead><tr>
      <td>CARGOS</td>
      <td>JERARQUIA NUMERICA</td>
      <td>SALARIO ASIGNADO</td>
      <td>OPCIONES</td>
    </tr></thead>
	<?php
	$resultados = cargos($conf); // Llamamos a la función y guardamos los resultados
	if (is_array($resultados) && !empty($resultados)) { // Verificamos que sea un array y no esté vacío
		foreach ($resultados as $row) { 
		$id_cargo=$row['id'];
		?>
			<tr>
				<td align="center"><strong><?php echo $row['cargo']; ?>&nbsp;</strong></TD>
				<td align="center"><strong><?php echo $row['jerarquia']; ?>&nbsp;</strong></TD>
				<td align="center"><strong><?php echo $row['salario']; ?>&nbsp;</strong></TD>
				<td align="center"><strong><a href='<? echo "mod_cargo.php?cargo=".$id_cargo?>'>
				<img src='../images/img_editar.png' width='16' height='16'></a>
				<a href='<? echo "eli_cargo.php?cargo=".$id_cargo?>'>
				<img src='../images/img_borrar.png' width='16' height='16'></a>&nbsp;</strong></TD>
			</tr>
		<?php }
	} else {
		echo "<tr><td colspan='2'>No hay cargos disponibles.</td></tr>"; // Mensaje si no hay resultados
	}
	?>        
    </table>
</form>

</td>
  </tr>
</table>

<!-- MODIFICACION DE PARAMETROS DE LAS ESPECIALIDADES-->

<table width="100%" height="100%">
  <tr>
    <td>
    <form method="POST" name="formulario" id="formulario" onSubmit="return confirm('¿ESTA SEGURO QUE DESEA CONTINUAR?')" >
  <table width="75%" align="center" class="tabla_lista">
    <thead><tr>
      <td>NIVEL</td>
      <td>PORCENTAJE</td>
      <td>OPCIONES</td>
    </tr></thead>
	<?php
	$resultados = especialidades($conf); // Llamamos a la función y guardamos los resultados
	if (is_array($resultados) && !empty($resultados)) { // Verificamos que sea un array y no esté vacío
		foreach ($resultados as $row) { 
		$id=$row['id'];
		?>
			<tr>
				<td align="center"><strong><?php echo $row['nivel']; ?>&nbsp;</strong></TD>
				<td align="center"><strong><?php echo $row['porcentaje']."%"; ?>&nbsp;</strong></TD>
				<td align="center"><strong><a href='<? echo "mod_espe.php?id=".$id?>'>
				<img src='../images/img_editar.png' width='16' height='16'></a>
				<a href='<? echo "eli_espe.php?id=" . $id . "&nivel=" . $row['nivel']?>'>
				<img src='../images/img_borrar.png' width='16' height='16'></a>&nbsp;</strong></TD>
			</tr>
		<?php }
	} else {
		echo "<tr><td colspan='2'>No hay cargos disponibles.</td></tr>"; // Mensaje si no hay resultados
	}
	?>        
    </table>
</form>

</td>
  </tr>
</table>


</body>
</html>