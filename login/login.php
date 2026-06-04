<?php
include("../main/conexion.php");
$cedula_usu = @$_REQUEST['cedula_usu'];
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<link type="image/ico" rel="icon" href="../images/logo.ico">
<link type="text/css" rel="stylesheet" href="../main/estilo.php"/>
<script type="text/javascript" src="../funciones/funciones.js"></script>
<script src="../funciones/jquery-1.7.1.min.js" type="text/javascript"></script> <!-- carga jQuery -->
<script type="text/javascript">
$(document).ready(function() {
	
    $("body").css("display", "none");
    $("body").fadeIn(500);
	
	//Redireccion por envio de formulario
	
	function enviarFormulario() {
         document.getElementById("formulario").submit();
    } 
	
    $("form").submit(function(event){
        event.preventDefault();
        $("body").fadeOut(500,enviarFormulario);
    });
	
	//Redireccion por Link
	
	function redirectPage() {
        window.location = linkLocation;
    }
	
	$("a.transition").click(function(event){
        event.preventDefault();
        linkLocation = this.href;
        $("body").fadeOut(500, redirectPage);
    });		
    

});
</script>

</head>

<body>
<table width="100%" height="100%">
  <tr>
    <td>    
    <form action="login2.php" method="post" name="formulario" id="formulario" onSubmit="return longitud('cedula_rec',6,8)">
    <table width="550" height="225" align="center"
    style="border: 1px solid #666666; box-shadow: 2px 2px 5px #999; background-color:#FFF">
	    <tr>
	      <td>
	        <table width="100%" height="100%">
	          <tr>
	            <td height="40" colspan="2" align="center" style="font-size:20px; color:#FFF; background-color:#000"><strong>Sistema de Control Presupuestario Kune-SCP</strong></td>
	            </tr>
	          <tr>
	            <td width="65%" rowspan="6" align="center">
                <img src="../images/logo_syntec.jpg"  width="318" height="117"></td>
	            <td height="" align="center" bgcolor="#EFEFEF">&nbsp;</td>
	            </tr>
	          <tr>
	            <td width="35%" height="35" align="center" bgcolor="#EFEFEF">
               <SELECT name="periodo" required
               style="width: 150px; height: 25px; font-size:13px; padding-left: 40px;">
	              <?php
				$sql = "SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME LIKE '%".$prefijo."20%' ORDER BY SCHEMA_NAME DESC";
				$res = mysqli_query($conf,$sql); //Busca todas las tablas mysql	
				while($row=mysqli_fetch_array($res))
					{
					$periodo = $row[0];
					$periodo = explode( '_', $periodo);
					$periodo = $periodo[2];
					echo "<option value='".$periodo."'>AÑO ".$periodo."</option>";
					}
				?>
				</SELECT>
			</td>
	            </tr>
	          <tr>
	            <td height="35" align="center" bgcolor="#EFEFEF">
	              <input name="cedula_usu" id="cedula_usu" type="input" maxlength="8" placeholder="Usuario"        
                  style="text-align:center; width: 150px; height: 25px; font-size:13px"
                autocomplete="off" required value="<?php echo $cedula_usu ?>" autofocus onKeyPress="return solo_numeros(event)"/></td>
              </tr>
	          <tr>
	            <td height="40" align="center" bgcolor="#EFEFEF">
	              <input name="clave" id="clave" type="password" maxlength="20" placeholder="Clave"
                  style="text-align:center; width: 150px; height: 25px; font-size:13px"
                 autocomplete="off" required/></td>
	            </tr>
	          <tr>
	            <td height="35" align="center" bgcolor="#EFEFEF">
                <input name="ingresar" type="submit"  id="ingresar" value="ENTRAR" onClick=""
                style="width:150px; height: 25px; font-size:13px"/></td>
	            </tr>
	            <tr>
	            <td  align="center" bgcolor="#EFEFEF">
	              <a href="rec_clave1.php" class="transition" style="color:#999">Recuperar Clave</a></td>
	            </tr>
	          </table>         
    </td>
  </tr>
</table></form>
	  </td>
        </tr>
      </table>
</body>
</html>
