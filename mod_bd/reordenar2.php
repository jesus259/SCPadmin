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
$autonumerico = $_REQUEST['autonumerico'];
$campo_orden = $_REQUEST['campo_orden'];
$inicio = $_REQUEST['inicio'];

$sql = "SELECT * FROM $tabla ORDER by $campo_orden ASC";

echo "<strong>CODIGO SQL: </strong>".$sql."<br>";

$res = mysqli_query($bd,$sql);		
if ($res){echo "ok";}
//exit ();
set_time_limit(0);
				   
while(@$row=mysqli_fetch_array($res)){

echo "<tr height='20'>
			<td align='center'><strong>".$row["$autonumerico"]."</strong></td>
			<td align='center'>----></td>
			<td align='center'><strong>".$inicio."</strong></td>
			</tr>\n
			";

		$sql = "UPDATE ".$tabla." SET ".$autonumerico." = ".$inicio." WHERE ".$autonumerico." = ".$row[$autonumerico]."";
		echo $sql.";";
		//exit();
		//mysqli_query($bd,$sql);
			
		@$inicio=$inicio+1;
		};
		
echo "</table>";
mysqli_query($bd,"ALTER TABLE $tabla AUTO_INCREMENT = $inicio");
echo "<p align='center'><strong>NUEVO AUTONUMERICO:</strong> $inicio</p>";
?>

</table>
</body> 
</html>