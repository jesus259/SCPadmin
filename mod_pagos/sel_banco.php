<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
timer_inicio();
?>
<html>
<head>
<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

<script language="javascript">
function envia(id_banco, banco, nro_cuenta, disponible_banco){
opener.document.formulario.id_banco.value = id_banco;
opener.document.formulario.banco.value = banco;
opener.document.formulario.nro_cuenta.value = nro_cuenta;
opener.document.formulario.disponible_banco.value = disponible_banco
close();
}
</script>
</head>

<body>
<form action="#" method="POST" name="formulario" id="formulario">
  <table width="750" align="center" class="tabla_filtro">
    <thead><tr>
      <td align="center" class="espaciar">FILTRAR POR&nbsp;
        <input name="variable" type="text" id="variable" maxlength="50" autocomplete="off" size="85"/>
        &nbsp;
        <input name="eliminar" type="submit"  id="eliminar" value="FILTRAR"/></td>
      </tr></thead>
  </table>
</form>
<table width="750" align='center' class='tabla_lista'>
  <thead><tr>
    <td width=''><p align=""><b>NUMERO DE CUENTA</b></p></td>
    <td width=''><p align="left"><b>BANCO</b></p></td>
    <td width='120'><b>EN BANCO</b></td>
    <td width='120'><b>EN TRANSITO</b></td>
    <td width='120'><p align="right"><b>DISPONIBLE</b></p></td>
  </tr></thead>
  <?php

$variable = @$_REQUEST['variable'];

if($variable=='')
	{
	$sql = "SELECT * FROM bancos ORDER BY id_banco ASC";
	}
else
	{
	$sql = "SELECT * FROM bancos
			WHERE banco LIKE '%$variable%'
			OR nro_cuenta LIKE '%$variable%'
			ORDER BY id_banco ASC";
	}

	$res = mysqli_query($bd,$sql);

$total = 0;				   				   
$cantidad = mysqli_num_rows($res);

while($row=mysqli_fetch_array($res)){
	
$totales_banco = totales_banco($row["id_banco"]);	

echo "<tbody><tr>
			<td align='center'>
			<a href='#' onclick='envia(\"".$row["id_banco"]."\",\"".$row["banco"]."\",\"".$row["nro_cuenta"]."\",\"".moneda($totales_banco["disponible"],"NO")."\")'>
			<b>".$row["nro_cuenta"]."</b></a></td>
			<td align='left'>".$row["banco"]."</td>
			<td align='right'>".moneda($totales_banco["enbanco"],"SI")."</td>
			<td align='right'>".moneda($totales_banco["transito"],"SI")."</td>
			<td align='right'>".moneda($totales_banco["disponible"],"SI")."</td>
			</tr></tbody>\n
			";		
		@$total_enbanco+=$totales_banco["enbanco"];	
		@$total_entransito+=$totales_banco["transito"];	
		@$total_disponible+=$totales_banco["disponible"];		
		};
?>
  <tfoot><tr>
    <td><p align='left'><?php echo "<strong>".$cantidad. " REGISTROS</strong>"?></p></td>
    <td align="right"><strong>TOTALES:</strong></td>
    <td align="right"><?php echo moneda($total_enbanco,"SI")?></td>
    <td align="right"><?php echo moneda($total_entransito,"SI")?></td>
    <td align="right"><?php echo moneda($total_disponible,"SI")?></td>
  </tr>
  </tfoot>
</table>
</body> 
</html>
<?php timer_fin(); ?>