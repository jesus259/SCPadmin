<?
include("../login/logueado.php");
include("../funciones/funciones.php");

$id=$_GET['id'];
$nivel=$_GET['nivel'];
//echo $nivel;
//exit();
$espeid=$conf->query("SELECT * FROM espe WHERE id = '$id'");
$esperow=$espeid->fetch_assoc();

$validar=$bd->query("SELECT * FROM beneficiarios WHERE tipo='EMPLEADO' AND estado='ACTIVO' AND profesion='$nivel'");
if($validar->num_rows >= 1 ){
	echo "Imposible eliminar tiene datos asociados a un empleado";
}else{
	$del=$conf->query("DELETE FROM cargos WHERE id='$id'");
}
?>