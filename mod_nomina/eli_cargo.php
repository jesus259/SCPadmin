<?
include("../login/logueado.php");
include("../funciones/funciones.php");

$id=$_GET['cargo'];
$cargoid=$conf->query("SELECT * FROM cargos WHERE id = '$id'");
$cargorow=$cargoid->fetch_assoc();

$validar=$bd->query("SELECT * FROM beneficiarios WHERE tipo='EMPLEADO' AND estado='ACTIVO' AND id_cargo='$id'");
if($validar->num_rows >= 1 ){
	echo "Imposible eliminar tiene datos asociados a un empleado";
}else{
	$del=$conf->query("DELETE FROM cargos WHERE id='$id'");
}
?>