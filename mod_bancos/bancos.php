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
  <table width="100%" align="center" class="tabla_filtro">
    <thead><tr>
      <td>BANCOS</td>
    </tr></thead>
    </table>
<br>
<table width="100%" align='center' class='tabla_lista'>
  <thead><tr>
    <td width='25'>COD</td>
    <td><p align="left">BANCO</p></td>
    <td><p align="left">NUMERO DE CUENTA</p></td>
    <td width='100'>MOVIMIENTOS</td>
    <td width='100'>SALDO INICIAL</td>
    <td width='100'>INGRESOS</td>
    <td width='100'>EGRESOS</td>
    <td width='100'>EN BANCO</td>
    <td width='100' bgcolor="#FFCC66">TRANSITO</td>
    <td width='100' bgcolor="#FFCC66">DISPONIBLE</td>
  </tr></thead>
  <?php

$sql = "SELECT * FROM bancos ORDER BY id_banco ASC";
$res  = mysqli_query($bd,$sql);
				   				   			   
while($row=mysqli_fetch_array($res)){
$totales_banco = totales_banco($row["id_banco"]);

//echo var_dump($totales_banco);

echo "<tbody><tr height='20'>
  			<td align='center'>".$row["id_banco"]."</td>
  			<td align='left'><a href='../mod_pagos/lis_pagos_banco.php?id_banco=".$row["id_banco"]."'>".$row["banco"]."</a></td>
  			<td align='left'>".$row["nro_cuenta"]."</td>
  			<td align='center'><strong>".cant_pagos_banco($row["id_banco"])."</strong></td>
  			<td align='right' width='15'>".moneda($totales_banco["saldo_inicial"],"SI")."</td>
  			<td align='right' width='15'>".moneda($totales_banco["ingresos"],"SI")."</td>
			<td align='right' width='15'>".moneda($totales_banco["egresos"],"SI")."</td>
			<td align='right' width='15'>".moneda($totales_banco["enbanco"],"SI")."</td>
  			<td align='right' width='15'>".moneda($totales_banco["transito"],"SI")."</td>		
  			<td align='right' width='15'>".moneda($totales_banco["disponible"],"SI")."</td>
		</tr></tbody>\n
  			";		
		@$total_inicial += $totales_banco["saldo_inicial"];
		@$total_ingresos += $totales_banco["ingresos"];		
		@$total_egresos += $totales_banco["egresos"];
		@$total_enbanco += $totales_banco["enbanco"];
		@$total_transito += $totales_banco["transito"];
		@$total_saldo += $totales_banco["disponible"];	
		@$cantidad++;
		};
?>
  <tfoot><tr>
    <td colspan='3' align="left"><?php echo "<strong>".$cantidad. " REGISTROS</strong>"?></td>
    <td align="center"><strong>TOTALES</strong></td>
    <td colspan='1' align="right"><?php echo moneda($total_inicial,"SI")?></td>
    <td colspan='1' align="right"><?php echo moneda($total_ingresos,"SI")?></td>
    <td colspan='1' align="right"><?php echo moneda($total_egresos,"SI")?></td>
    <td colspan='1' align="right"><?php echo moneda($total_enbanco,"SI")?></td>
    <td colspan='1' align="right"><?php echo moneda($total_transito,"SI")?></td>
    <td colspan='1' align="right"><?php echo moneda($total_saldo,"SI")?></td>
  </tr></tfoot>
</table>
</body> 
</html>
<?php timer_fin(); ?>