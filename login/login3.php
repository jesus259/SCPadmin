<?php
include("../main/conexion.php");
include("../funciones/funciones.php");
$cedula_usu = @$_REQUEST['cedula_usu'];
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
		$("body").fadeOut(500, redirectPage);
	
 		function redirectPage() {
			window.location = "../main/";
		}
	}
);
</script>

</head>

<body>
    <table width="100%" height="100%"    >
      <tr>
        <td>
        <form name="formulario">
        <table width="550" height="225"   align="center"
style="border: 1px solid #666666; box-shadow: 2px 2px 5px #999; background-color:#FFF">
          <tr>
            <td>
            <table width="100%" height="225px"    >
              <tr>
                <td height="40" colspan="2" align="center" style="font-size:20px; color:#FFF; background-color: #093"><strong>Bienvenido <?php echo ucwords(strtolower(datos($cedula_usu,'nombre')));?></strong></td>
              </tr>
              <tr>
                <td width="65%" height="133" align="center"><img src="../images/logo_syntec.jpg"  width="318" height="117"></td>
                <td width="35%" align="center" bgcolor="#C4FFC4">
				<table width="160px" height="150px"
          style="border-radius: 50%; background: url(<?php url_foto($cedula_usu);?>); background-repeat: no-repeat; background-size: 160px;       
           border: 1px solid #FFF; box-shadow: 0px 0px 5px #FFF">
        <tr>
          <td>&nbsp;</td>
        </tr>
      </table>	
				
				</td>
              </tr>
            </table></td>	
          </tr>
        </table>
        </form>
     </td>
  </tr>
</table> 
</body>
</html>