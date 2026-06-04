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
    <p>
	<?php
    if(isset($_REQUEST['eliminar']))
        {
        $id_partida = $_REQUEST['id_partida'];
        $sql = "DELETE FROM partidas WHERE id_partida = '$id_partida'";
        $res = mysqli_query($bd,$sql);
            
        if($res)
            {
            mensaje("exito","PARTIDA ELIMINADA EXITOSAMENTE");
            @$tiempo = 1000;
            }
        else
            {
            mensaje("error","NO SE HA PODIDO ELIMINAR ESTA PARTIDA, CONSULTE AL ADMINISTRADOR DEL SISTEMA");
            @$tiempo = 3000;
            }
        saltar("lis_partidas.php",$tiempo);
    }
    ?>
</p>
 </td>
  </tr>
</table>
</body>
</html>