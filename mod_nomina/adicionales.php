<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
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
          <option value="Resolucion" selected>RESOLUCION</option>
          <option value="Descripcion">DESCRIPCION</option>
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
		
      <td align="right" class="espaciar">
	  
	  <input name="registrar" type="button"  id="registrar" value="REGISTRAR" onClick="window.location='reg_adi1.php'"/></td>
    </tr></tbody>
    </table>
</form>
<table width="100%"   align='center' class='tabla_lista'>
  <thead><tr>
    <td>DESCRIPCION</td>
    <td>RESOLUCION</td>
    <td>MONTO MENSUAL</td>
    <td>MONTO QUINCENAL</td>
    <td>PARTIDA</td>
    <td>ESTADO</td>
    <td>TIPO</td>
    <td width='10'>&nbsp;</td>
    <td width='10'>&nbsp;</td>
  </tr></thead>
  <?php
	$bdadic= $conf->query("SELECT * FROM adicionales_nomina");
	
	WHILE($rowadic= $bdadic->fetch_assoc()){
		
	$Descripcion= $rowadic['descripcion'];
	$Resolucion= $rowadic['resolucion'];
	$estado= $rowadic['estado'];
	$monto= $rowadic['monto'];
  $partida= $rowadic['partida'];
	$tipo= $rowadic['tipo'];
	$monto_quincenal= $monto / 2;
	
	?>
	<tbody align='center'>
    <tr>
        <td><?php echo $Descripcion; ?></td>
        <td><?php echo $Resolucion; ?></td>
        <td><?php echo number_format($monto, 2); ?></td>
        <td><?php echo number_format($monto_quincenal, 2); ?></td>
        <td><?php echo $partida; ?></td>  
        <td><?php echo $estado; ?></td>
        <td><?php echo $tipo; ?></td>
		<td align='center' width='15'>
			<a href='mod_adi.php?id=<? echo $rowadic['id'] ?>'>
			<img src='../images/img_editar.png' width='16' height='16'></a></td>
		<td align='center' width='15'>
			<a href='eli_adi.php?id=<? echo $rowadic['id'] ?>'>
			<img src='../images/img_borrar.png' width='16' height='16'></a></td>
    </tr>
</tbody>
	<?}?>
  <tfoot><tr>
    <td colspan='9'><?php //echo "<strong>".$cantidad. " ADICIONALES</strong>"?></td>
  </tr></tfoot>
</table>
</body> 
</html>
