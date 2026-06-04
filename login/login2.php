<?php
include("../main/conexion.php");
include("../funciones/funciones.php");
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<link type="image/ico" rel="icon" href="../images/logo.ico">
<link type="text/css" rel="stylesheet" href="../main/estilo.php"/>
<script src="../funciones/jquery-1.7.1.min.js" type="text/javascript"></script> <!-- carga jQuery -->
<script type="text/javascript">
$(document).ready(
	function() 
		{
		$("body").css("display", "none");
		$("body").fadeIn(500);	
		$("body").delay(1000);			
		$("body").fadeOut(500);
	}
);
</script>
</head>

<body>
<table width="100%" height="100%"    >
  <tr>
    <td align="center">
    <?php
	//$error = @$_REQUEST['error'];
	$cedula_usu = @$_REQUEST['cedula_usu'];
	$clave = @$_REQUEST['clave'];
	$periodo = @$_REQUEST['periodo'];
	$_SESSION['periodo'] = $periodo;
	$bd_base = $prefijo.$periodo;
	$_SESSION['bd_base'] = $bd_base;
					
	$sql = "SELECT * FROM usuarios WHERE cedula_usu = '$cedula_usu'";
	$res = mysqli_query($conf,$sql);
	$existe	= mysqli_num_rows($res); 	
	
	if($existe)
		{
		$row = mysqli_fetch_array($res);
		
		if($row['clave']==$clave)
			{
			$_SESSION[$bd_base.'_logueado'] = 'autenticado';
			$_SESSION[$bd_base.'_cedula_usu'] = $row['cedula_usu'];
			$_SESSION[$bd_base.'_tipo'] = $row['tipo'];
			$_SESSION[$bd_base.'_jerarquia'] = $row['jerarquia'];
			$_SESSION[$bd_base.'_fuente_tipo'] = $row['fuente_tipo'];
			$_SESSION[$bd_base.'_fuente_tamanio'] = $row['fuente_tamanio'];
			$_SESSION[$bd_base.'_color_oscuro'] = $row['color_oscuro'];
			$_SESSION[$bd_base.'_color_medio'] = $row['color_medio'];
			$_SESSION[$bd_base.'_color_claro'] = $row['color_claro'];
	
			if($row['estado']=="ACTIVO")
				{
				$ult_inicio = sistema('ult_inicio');
				$hoy = date('Y-m-d');
				mysqli_query($conf, "UPDATE usuarios SET cont_logueos=(cont_logueos+1) WHERE cedula_usu = $cedula_usu"); 
				
				if($ult_inicio >= $hoy)
					{
					saltar("../login/login3.php?cedula_usu=$cedula_usu",0);
					}
				else	
					{
					saltar("../mod_bd/respaldo_automatico.php?ult_inicio=$ult_inicio&cedula_usu=$cedula_usu",0);
					}	
				}
			else
				{
				mensaje("error","ESTE USUARIO NO SE ENCUENTRA ACTIVO<br>CONSULTE AL ADMINISTRADOR");
				saltar("../login/login.php",2000);
				}
			}
		else
			{
			mensaje("error","LA CLAVE INGRESADA NO ES CORRECTA");
			saltar("../login/login.php?cedula_usu=$cedula_usu",2000);
			}
		}
	else
		{
		mensaje("error","EL USUARIO INGRESADO NO EXISTE");
		saltar("../login/login.php",2000);
		}	
?>   	
    </td>
  </tr>
</table>
      

</body>
</html>