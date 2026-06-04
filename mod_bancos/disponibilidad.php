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
<table width="100%" align="center" class="tabla_filtro">
  <thead>
    <tr>
      <td>DISPONIBILIDAD BANCARIA</td>
    </tr>
  </thead>
</table>
<br>
<table width="100%" align='center' class='tabla_lista'>
  <thead><tr>
    <td width='25'><b>COD</b></td>
    <td width='178'><p align="left"><b>BANCO</b></p></td>
    <td width='159'><p align=""><b>NUMERO DE CUENTA</b></p></td>
    <td width='179'><b>EN BANCO</b></td>
    <td width='216'><p align="right"><b>DISPONIBLE</b></p></td>
    <td width='216'><p align="right"><b>POR CONCILIAR</b></p></td>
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

$por_conciliar = $totales_banco["enbanco"]-$totales_banco["disponible"];

echo "<tbody><tr height='20'>
			<td align='center'>".$row["id_banco"]."</td>
			<td align='left'><a href='../mod_pagos/lis_pagos_banco.php?id_banco=".$row["id_banco"]."'>".$row["banco"]."</a></td>
			<td align='center'>".$row["nro_cuenta"]."</td>	
			<td align='right'>".moneda($totales_banco["enbanco"],"SI")."</td>
			<td align='right'>".moneda($totales_banco["disponible"],"SI")."</td>
			<td align='right'><strong>".moneda($por_conciliar,"NO")."</strong></td>
			</tr></tbody>\n
			";		
		@$total_dis_fin+=$totales_banco["enbanco"];	
		@$total_dis_pre+=$totales_banco["disponible"];	
		@$total_por_con+=$por_conciliar;		
		};
?>
  <tfoot><tr>
    <td colspan='2'><p align='left'><?php echo "<strong>".$cantidad. " REGISTROS</strong>"?></p></td>
    <td align="center"><strong>TOTALES</strong></td>
    <td align="right"><?php echo moneda($total_dis_fin,"SI")?></td>
    <td align="right"><?php echo moneda($total_dis_pre,"SI")?></td>
    <td align="right"><strong><?php echo moneda($total_por_con,"NO")?></strong></td>
  </tr></tfoot>
</table>
</body> 
</html>
<?php timer_fin(); ?>