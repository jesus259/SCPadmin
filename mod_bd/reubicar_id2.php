<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

?>

<html>
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
</head>

<body>
<table width="400px" align="center">
    <tr>
      <td><strong>RE-ORDENADO</strong></td>
    </tr>
</table>
     
<table width='400px' align='center'>
    <tr>
      <td><strong>VALOR ORIGINAL</strong></td>
      <td></td> 
      <td><strong>VALOR NUEVO</strong></td>   
    </tr>
<?php
set_time_limit(0);
  
$id_pos_original = $_REQUEST['id_movimiento'];
$id_pos_destino = $_REQUEST['id_reubicacion'];

echo "ID DE MOVIMIENTO A REUBICAR ".$id_pos_original."<br>";
echo "ID POSICION NUEVA ".$id_pos_destino."<br>";

$id_pos_temp = $id_pos_original+5000;
mysqli_query($bd,"UPDATE movimientos SET id_movimiento = $id_pos_temp WHERE id_movimiento = $id_pos_original");
echo "ID $id_pos_original UBICADO TEMPORALMENTE A LA POSICION $id_pos_temp <br>";

if($id_pos_original > $id_pos_destino)
	{
	$id_pos_original2 = $id_pos_original-1;
	$sql_a = "SELECT * FROM movimientos WHERE id_movimiento BETWEEN $id_pos_destino AND $id_pos_original2 ORDER BY id_movimiento DESC";
	}
else
	{$id_pos_original2 = $id_pos_original+1;
	$sql_a = "SELECT * FROM movimientos WHERE id_movimiento BETWEEN $id_pos_original2 AND $id_pos_destino ORDER BY id_movimiento ASC";
	}

$res_a = mysqli_query($bd,$sql_a);
while(@$row=mysqli_fetch_array($res_a)){

	//REPOSICIONANDO IDs
	if($id_pos_original > $id_pos_destino)
		{$id_reposicion_lote = $row['id_movimiento'] + 1;}
	else
		{$id_reposicion_lote = $row['id_movimiento'] - 1;}
		
	echo "<tr height='20'>
				<td align='center'><strong>".$row['id_movimiento']."</strong></td>
				<td align='center'>----></td>
				<td align='center'><strong>".$id_reposicion_lote."</strong></td>
				</tr>\n
				";
			
	$sql_b = "UPDATE movimientos SET id_movimiento = $id_reposicion_lote WHERE id_movimiento = ".$row['id_movimiento'];
	$res_b = mysqli_query($bd,$sql_b);
	mysqli_query($bd,$res_b);

};
			
	echo "</table>";



$sql_c = "UPDATE movimientos SET id_movimiento = $id_pos_destino WHERE id_movimiento = $id_pos_temp";
$res_c = mysqli_query($bd,$sql_c);
mysqli_query($bd,$res_c);
echo "SQL_C: $sql_c <br>";
echo "REUBICANDO ID $id_pos_original A POSICION DE DESTINO $id_pos_destino";
?>



</table>
</body> 
</html>