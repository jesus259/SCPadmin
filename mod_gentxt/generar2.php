<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

//mostrar_post();
?>

<html>
<head>


<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<body>
 
<?php
$formato = $_REQUEST["formato"];
$fecha_emision = $_REQUEST["fecha_emision"];

$sql_emp = mysqli_query($bd,"SELECT * FROM beneficiarios WHERE estado = 'ACTIVO' ORDER BY rif_cedula ASC");

$monto_total = 0;
$cantidad = 0;
$contador = 0;
$registros = array();

while($empleado=mysqli_fetch_array($sql_emp))
	{
	$cedula = $_REQUEST["cedula".$contador];
	$monto = formato_moneda($_REQUEST["monto".$contador],"AMERICANO");
	
	if($monto != 0)
		{
		$registros[] = array("rif_cedula" => $cedula, "monto" => $monto);
		$cantidad++;
		}

	$monto_total += $monto;
	$contador++;
	};	
	
$_SESSION['registros'] = $registros;
//echo "MONTO TOTAL: ".$monto_total."<br>";
//var_dump($registros);

echo "<script>window.location='".$formato."?fecha_emision=".$fecha_emision."&monto_total=".$monto_total."&cantidad=".$cantidad."'</script>";
?>
</body>
</html>
