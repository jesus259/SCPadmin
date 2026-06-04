<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
$cedula_usu = @$_REQUEST['cedula_usu'];
?>

<html>
<head>
<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>

<body>
 
 <table width="100%" height="100%">
  <tr>
    <td align="center">
    <table width="400px" class="tabla_formulario fondo_claro">
      <thead>
      <tr >
        <td colspan="2"><?php echo datos($cedula_usu,'cedula').", ".datos($cedula_usu,'nombre');?></td>
        </tr>
       </thead>
      <tr>
        <td width="131" rowspan="4" align="center"><?php echo foto($cedula_usu,100,90,1)?></td>
        <td width="359" align="center"><input type="button" name="ver" value="VISUALIZAR"
          onClick="window.location='../mod_usuarios/rep_usu.php?cedula_usu=<?php echo $cedula_usu ?>'"></td>
      </tr>
      <tr>
        <td align="center"><input type="button" name="modificar" value="MODIFICAR DATOS"
          onClick="window.location='../mod_usuarios/mod_usu1.php?cedula_usu=<?php echo $cedula_usu ?>'"></td>
      </tr>
      <tr>
        <td align="center"><input type="button" name="foto" value="ACTUALIZAR FOTO"
        onClick="window.location='../mod_usuarios/act_foto1.php?cedula_usu=<?php echo $cedula_usu ?>'"></td>
      </tr>
      <tr>
        <td align="center"><input type="button" name="perfil" value="PERFIL"
          onClick="window.location='../mod_usuarios/mod_perfil1.php'"></td>
      </tr>
      <tfoot><tr>
        <td colspan="2" align="center"><strong>USTED A INICIADO SESIÓN  <?php echo datos($cedula_usu,'cont_logueos') ?> VECES EN EL AÑO <?php echo sistema('periodo') ?></strong></td>
        </tr></tfoot>
    </table></td>
  </tr>
</table>
</body>
</html>