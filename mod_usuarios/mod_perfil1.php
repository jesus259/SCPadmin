<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

$fuente_tipo = $_SESSION[$bd_base."_fuente_tipo"];
$fuente_tamanio = $_SESSION[$bd_base."_fuente_tamanio"];
$color_oscuro = $_SESSION[$bd_base."_color_oscuro"];
$color_claro = $_SESSION[$bd_base."_color_claro"];
$color_medio = $_SESSION[$bd_base."_color_medio"];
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
  <form action="mod_perfil2.php" method="post" name="formulario" id="formulario" onSubmit="return val_formulario(this); return false">
  <table width="400" align="center" class="tabla_formulario fondo_claro">
    <thead><tr>
      <td colspan="2" align="center">MODIFICAR PERFIL</td>
    </tr></thead>
    <tr>
      <td colspan="2">&nbsp;</td>
    </tr>
    <tr>
      <td align="right"><strong>FUENTE</strong></td>
      <td>
        <select name="fuente_tipo" id="fuente_tipo">
          <option value="<?php echo $fuente_tipo;?>" selected><?php echo $fuente_tipo;?></option>
          <option value="Tahoma">Tahoma</option>
          <option value="Arial">Arial</option>
          <option value="Verdana">Verdana</option>
          <option value="Times New Roman">Times New Roman</option>
        </select></td>
    </tr>
    <tr>
      <td align="right"><strong>TAMAÑO</strong></td>
      <td><select name="fuente_tamanio" id="fuente_tamanio">
        <option value="<?php echo $fuente_tamanio;?>" selected><?php echo $fuente_tamanio;?></option>
        <option value="8">8</option>
        <option value="9">9</option>
        <option value="10">10</option>
        <option value="11">11</option>
        <option value="12">12</option>
      </select></td>
    </tr>
    <tr>
      <td width="197" align="right"><strong>COLOR OSCURO</strong></td>
      <td width="195">
        <input type="color" name="color_oscuro" id="color_oscuro_nuevo" value="<?php echo $color_oscuro;?>"></td>
    </tr>
    <tr>
      <td align="right"><strong>COLOR MEDIO</strong></td>
      <td><input type="color" name="color_medio" id="color_medio_nuevo" value="<?php echo $color_medio;?>"></td>
    </tr>
    <tr>
      <td align="right"><strong>COLOR CLARO</strong></td>
      <td><input type="color" name="color_claro" id="color_claro_nuevo" value="<?php echo $color_claro;?>"></td>
    </tr>
    <tr>
      <td colspan="2" align="right">&nbsp;</td>
    </tr>

    <tfoot><tr>
      <td colspan="2" align="center">
      <input type="button" name="ver" id="ver" value="REESTABLECER"
          onClick="window.location='mod_perfil_reset.php'">
          &nbsp;&nbsp;
          <input name="cambiar" type="submit"  id="cambiar" value="CAMBIAR"/></td>
    </tr></tfoot>
  </table>
</form>
    
    </td>
  </tr>
</table>

</body>
</html>