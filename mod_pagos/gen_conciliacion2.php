<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

//@$periodo_inicio = sistema('periodo_inicio');

@$id_banco = $_REQUEST['id_banco'];
@$mes = $_REQUEST['mes'];
$numero_mes = numero_mes($mes);

//EVALUA SI LA CONCILIACION YA ESTA REALIZADA

$sql = "SELECT * FROM conciliaciones WHERE id_banco = $id_banco AND numero_mes = $numero_mes";
$res = mysqli_query($bd, $sql);	

if(mysqli_num_rows($res)==0)
	{
	echo "<script>window.location='gen_conciliacion3.php?id_banco=$id_banco&mes=$mes'</script>";
	}
else
	{
	$conciliacion = mysqli_fetch_array($res);
	$saldo_banco = formato_moneda($conciliacion['saldo'],"ITALIANO");
	echo "<script>window.location='gen_conciliacion4.php?id_banco=$id_banco&mes=$mes&saldo_banco=$saldo_banco'</script>";
	}
?>