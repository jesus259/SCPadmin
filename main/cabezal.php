<?php 
include("../main/conexion.php");
$cedula_usu = $_SESSION[$bd_base.'_cedula_usu'];
$tipo = $_SESSION[$bd_base.'_tipo'];
?>
<table width="100%" height="100%"   >
    <tr>
      <td width="953" align="left"><img src="../images/banner.jpg"height="100" /></td>
      <td width="145" align="center"><a target="marco" href="../mod_usuarios/admin_usu.php?cedula_usu=<?php echo $cedula_usu ?>" style="color: #FFF">
        <?php 
	
			echo "PERIODO: ".sistema('periodo');
			echo "<br><br>";			
			
			echo "<strong>".datos($cedula_usu,'nombre')."</strong><br>";
			echo $tipo;
		 ?>
      </a></td>
      <td width="103" align="center">
      <table width="80px" height="80px"
          style="border-radius: 50%; background: url(<?php url_foto($cedula_usu);?>); background-repeat: no-repeat; background-size: 80px;       
           border: 1px solid #FFF; box-shadow: 0px 0px 5px #FFF">
        <tr>
          <td>&nbsp;</td>
        </tr>
      </table></td>
    </tr>
  </table>
