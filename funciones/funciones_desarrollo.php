<?php
//include("../funciones/funciones_desarrollo.php"); mostrar_array(); mostrar_post(); mostrar_get();

/* 
TIEMPO DE EJECUCION PHP
AL INICIO DE LA PAGINA
$time_start = microtime(true);
AL FINAL DE LA PAGINA
<?php $time_end = microtime(true); $time_total = $time_end - $time_start; echo $time_total; ?> segundos
*/

function mostrar_array($array){
	echo "<pre>";
	echo var_dump($array);
	echo "</pre>";
}

function mostrar_post(){
	echo "<table  style='border-collapse: collapse'>";
	echo "<tr><td style='border: 1px solid #000' bgcolor='#D6DBDF'><b>POST</b></td>";
	echo "<td style='border: 1px solid #000' bgcolor='#D6DBDF'><b>VALOR</b></td></tr>";
	while ($post = each($_POST))
		{
		echo "<tr>";	
		echo "<td style='border: 1px solid #000'>".$post[0]."</td>";
		echo "<td style='border: 1px solid #000'>".$post[1]."</td>";
		echo "</tr>";
		}
	echo "</table>";
}

function mostrar_get(){
	echo "<table  style='border-collapse: collapse'>";
	echo "<tr><td style='border: 1px solid #000' bgcolor='#D6DBDF'><b>GET</b></td>";
	echo "<td style='border: 1px solid #000' bgcolor='#D6DBDF'><b>VALOR</b></td></tr>";
	while ($get = each($_GET))
		{
		echo "<tr>";	
		echo "<td style='border: 1px solid #000'>".$get[0]."</td>";
		echo "<td style='border: 1px solid #000'>".$get[1]."</td>";
		echo "</tr>";
		}
	echo "</table>";
}


?>
