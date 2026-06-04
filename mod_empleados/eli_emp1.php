<?PHP
include_once ('../main/conexion.php');
$id= $_GET['id_beneficiario'];
//echo $id;
$BD=$bd->query("DELETE FROM beneficiarios WHERE id_beneficiario='$id'");
if($BD){
	header ('location: lis_emp.php');
}else{echo "error fatal al eliminar llamar al desarrollador" .$id;}