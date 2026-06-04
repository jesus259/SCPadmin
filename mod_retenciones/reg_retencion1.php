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
<table width="100%" height="100%">
  <tr>
    <td align="center">
<?php
$id_movimiento = @$_REQUEST['id_movimiento'];
if(total_factura($id_movimiento,'total') == 0)
	{
	mensaje("error","PARA EFECTUAR RETENCIONES PRIMERO DEBE CARGAR LA FACTURA DEL MOVIMIENTO");
	saltar("../mod_movimientos/reg_movimiento_detalle1.php?id_movimiento=$id_movimiento",3000);
	}
else
	{
	saltar("reg_retencion2.php?id_movimiento=$id_movimiento",0);
	}
?>

 </td>
  </tr>
</table>
</body>
</html>