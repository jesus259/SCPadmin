<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
$id_beneficiario = $_REQUEST['id_beneficiario'];
$array_beneficiario = array_beneficiarios('id_beneficiario',$id_beneficiario);
$beneficiario = $array_beneficiario['nombres']." ".$array_beneficiario['apellidos'];
timer_inicio();
?>


<html>
<head>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<body>
<form action="#" method="POST" name="formulario" id="formulario">
  <table width="600"   align="center" class="tabla_filtro">
    <thead><tr>
      <td colspan="2">CUENTAS BANCARIAS</td></tr></thead>
    <tbody>
    <tr>
      <td width="390" align="left" class="espaciar"><strong><?php echo $beneficiario; ?></strong></td>
      <td width="198" align="right" class="espaciar">
      <input type="button"  id="volver" value="VOLVER" onClick="window.location='mod_ben1.php?id_beneficiario=<?php echo $id_beneficiario; ?>'"/>
      &nbsp;<input name="registrar" type="button"  id="registrar" value="REGISTRAR" onClick="window.location='reg_ben_cuenta1.php?id_beneficiario=<?php echo $id_beneficiario; ?>'"/></td>
    </tr>
    </tbody>
    </table>
</form>
<table width="600"   align='center' class='tabla_lista'>
  <thead><tr>
    <td width='40'>COD</td>	
    <td width='250'><p align="left">BANCO</p></td>
    <td width=''><p align="left">NUMERO DE CUENTA</p></td>
    <td width=''><p align="left">TIPO</p></td>
    <td width='17'></td>
  </tr></thead>
  <?php
$cantidad = 0;
$seleccion = @$_REQUEST['seleccion'];
$variable = @$_REQUEST['variable'];

$sql = "SELECT * FROM beneficiarios_cuentas, beneficiarios_bancos 
		WHERE beneficiarios_cuentas.id_ben_banco = beneficiarios_bancos.id_ben_banco
		AND beneficiarios_cuentas.id_beneficiario = $id_beneficiario
		ORDER BY beneficiarios_bancos.banco ASC";
$res = mysqli_query($bd,$sql);
//echo $sql;				   
				   
while($row=mysqli_fetch_array($res)){
echo "<tbody><tr height='20'>
			<td align='center'><b>".$row["id_ben_cuenta"]."</b></td>
			<td align='left'>".$row["banco"]."</td>
			<td align='left'>".formato_nro_cuenta($row["nro_cuenta"])."</td>
			<td align='left'>".$row["tipo_cuenta"]."</td>
			<td align='center' width='15'>
			<a href='eli_ben_cuenta1.php?id_beneficiario=$id_beneficiario&id_ben_cuenta=".$row["id_ben_cuenta"]."'>
				<img src='../images/img_borrar.png' width='16' height='16'></a></td>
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