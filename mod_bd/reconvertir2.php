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
$tabla = $_REQUEST['tabla'];
$campo = $_REQUEST['campo'];
$autonumerico = $_REQUEST['autonumerico'];
$operador = $_REQUEST['operador'];
$valor = $_REQUEST['valor'];

$sql = "SELECT * FROM $tabla";
//echo "<strong>CODIGO SQL: </strong>".$sql."<br>";
$res = mysqli_query($bd,$sql);		

set_time_limit(0);
				   
while(@$row=mysqli_fetch_array($res)){

if($operador=='*')
	{$nuevo_valor = bcdiv(($row["$campo"]*$valor), '1', 2);}
if($operador=='/')
	{$nuevo_valor = bcdiv(($row["$campo"]/$valor), '1', 2);}

echo "<tr height='20'>
			<td align='center'><strong>".$row["$campo"]."</strong></td>
			<td align='center'>----></td>
			<td align='center'><strong>".$nuevo_valor."</strong></td>
			</tr>\n
			";
		$sql = "UPDATE $tabla SET $campo = $nuevo_valor WHERE $autonumerico = ".$row["$autonumerico"];
		mysqli_query($bd,$sql);
		};
?>

</table>
</body> 
</html>