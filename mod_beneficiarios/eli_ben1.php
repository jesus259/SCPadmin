<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
</head>

<body>
<table width="100%" height="95%"  >
  <tr>
    <td align="center">
<?php
$id_beneficiario = $_REQUEST['id_beneficiario'];

$sql = "SELECT * FROM movimientos WHERE id_beneficiario = $id_beneficiario";
$res = mysqli_query($bd,$sql);
$cantidad = mysqli_num_rows($res);
if($cantidad==0)
	{
	saltar("eli_ben2.php?id_beneficiario=$id_beneficiario",0);
	}
else
	{
	mensaje("error","ESTE BENEFICARIO NO PUEDE SER ELIMINADO DEBIDO A QUE TIENE $cantidad MOVIMIENTOS REGISTRADOS");
	}
saltar("lis_ben.php",3000);
?>

 </td>
  </tr>
</table>
</body>
</html>