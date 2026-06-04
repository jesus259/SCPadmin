<?
include("../login/logueado.php");
include("../funciones/funciones.php");

$id=$_GET['id'];

$del=$conf->query("DELETE FROM adicionales_nomina WHERE id='$id'");
if($del){
header ("location: adicionales.php");
}else{echo "error al eliminar el adicional de nomina";}