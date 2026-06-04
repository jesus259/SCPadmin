<?php
include("../main/conexion.php");
include("../funciones/funciones.php"); 
?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<link type="image/ico" rel="icon" href="../images/logo.ico">
<link type="text/css" rel="stylesheet" href="../main/estilo.php"/>
</head>

<body>

<table width="100%" height="100%">
  <tr>
    <td>
      <table width="600" height="225" align="center" class="tabla_formulario">
        <tr>
          <td><table width="100%" height="225px">
            <tr>
              <td height="40" align="center" style="font-size:24px; color:#FFF; background-color:#000"><strong>Respaldo Automático</strong></td>
            </tr>
            <tr>
              <td width="33%" height="133" align="center" bgcolor="#C4FFC4" style="font-size: 13px">
	<?php
	$resultado = respaldo();
	echo $resultado;

	//ACTUALIZA EL ULTIMO INICIO
	mysqli_query($conf,"UPDATE sistema SET ult_inicio = '".date('Y-m-d')."'");
	//SALTA AL INICIO DEL SISTEMA
	$cedula_usu = @$_REQUEST['cedula_usu'];
	saltar("../login/login3.php?cedula_usu=$cedula_usu",1500);	
	?></td>
            </tr>
          </table></td>
        </tr>
      </table>
    </td>
  </tr>
</table>
</body>
</html>
	