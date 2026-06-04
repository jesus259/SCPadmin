<?php
include("../main/conexion.php");

@$sql = "SELECT * FROM sistema WHERE 1";
@$sistema = mysqli_fetch_array(mysqli_query($conf,$sql));
@$inactivo = $sistema['inactivo'];;

if(isset($_SESSION['tiempo']))
	{
	$vida_session = time() - $_SESSION['tiempo'];
	if($vida_session > $inactivo)
		{
		session_destroy();
		echo "<script>window.parent.location='../login/index.php'</script>";
		}
	}
 
    $_SESSION['tiempo'] = time();

if(@$_SESSION[$bd_base.'_logueado'] != 'autenticado'){
	echo "<script>window.parent.location='../login/index.php'</script>";
	}

?>