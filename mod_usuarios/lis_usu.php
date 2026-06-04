<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
$cantidad = 0;
timer_inicio();
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>
</head>

<body>
<form action="lis_usu.php" method="POST" name="formulario" id="formulario">
  <table width="600" class="tabla_filtro" align="center">
    <thead>
    <tr>
      <td colspan="2"><strong>USUARIOS</strong></td>
    </tr>
    </thead>
    <tr>
      <td width="401" align="left" class="espaciar"><strong>FILTRAR POR</strong>
        <select name="seleccion" id="seleccion">
          <option value="cedula_usu">CEDULA</option>
          <option value="nombre1">NOMBRES</option>
          <option value="apellido1">APELLIDOS</option>
        </select>
        &nbsp;
        <input name="variable" type="text" id="variable" maxlength="10" required/>
        &nbsp;
        <input name="eliminar" type="submit"  id="eliminar" value="FILTRAR"/></td>
      <td width="151" align="right" class="espaciar"><input name="registrar" type="button"  id="registrar" value="REGISTRAR" onClick="window.location='reg_usu1.php'"/></td>
    </tr>
  </table>
</form>
<table width='600' class='tabla_lista' align='center'>
  <thead>
  <tr>
    <td width='100'><b>CEDULA</b></td>
    <td width='300'><b>NOMBRES Y APELLIDOS</b></td>
    <td width='100'><b>TIPO</b></td>
    <td width='100'><b>ESTADO</b></td>
    <td width='2'>&nbsp;</td>
    <td width='2'>&nbsp;</td>
  </tr>
  </thead>
<?php
@$seleccion	= $_REQUEST['seleccion'];
@$variable	= $_REQUEST['variable'];
$filtro = "";

if(!empty($variable)){$filtro = " WHERE $seleccion LIKE '%$variable%' ";}

$sql = "SELECT * FROM usuarios $filtro WHERE jerarquia>'0' ORDER BY cedula_usu ASC";
$res = mysqli_query($conf,$sql);	   				   
				   
while($row=mysqli_fetch_array($res)){
echo "<tbody><tr height='20'>
		<td align='center'>
			<a href='admin_usu.php?cedula_usu=".$row["cedula_usu"]."'>V-".$row["cedula_usu"]."</a></td>
		<td>".$row["nombre1"]." ".$row["apellido1"]."</td>
		<td align='center'>".$row["tipo"]."</td>
		<td align='center'>".$row["estado"]."</td>
		<td align='center'><a href='mod_usu1.php?cedula_usu=".$row["cedula_usu"]."'>
			<img src='../images/img_editar.png' width='16' height='16'></a></td>
		<td align='center'><a href='eli_usu1.php?cedula_usu=".$row["cedula_usu"]."'>
			<img src='../images/img_borrar.png' width='16' height='16'></a></td>
		</tr></tbody>\n
	";
	$cantidad++;
	};
?>
  <tfoot>
  <tr>
    <td colspan='6'><strong><?php echo $cantidad?> REGISTROS</strong></td>
    </tr>
   </tfoot>
</table>
</body> 
</html>
<?php timer_fin(); ?>