<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

$id_req = @$_REQUEST['id_req'];
$id_req_det = @$_REQUEST['id_req_det'];
$row = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM requisiciones_detalles WHERE id_req_det = $id_req_det"));
?>

<html>
<head>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>
<script type="text/javascript" src="../funciones/funciones.js"></script>

<body>
<table width="100%" height="100%">
  <tr>
    <td>
<form action="mod_req_det2.php" method="post" name="formulario" id="formulario" onSubmit="return confirm('ESTA SEGURO DE QUE TODOS LOS DATOS SON CORRECTOS')">
    <table width="400"  align="center" class="tabla_formulario">
      <thead><tr>
        <td align="center"><strong>MODIFICAR DETALLEDE REQUISICION
          <input type="hidden" name="id_req" id="id_req" value="<?php echo $id_req?>">
          &nbsp;
          <input type="hidden" name="id_req_det" id="id_req_det" value="<?php echo $id_req_det?>">
        </strong></td>
      </tr></thead>
      <tbody>
      <tr>
        <td align="center" class="subtitulo">DESCRIPCION</td>
      </tr>
      <tr>
        <td align="center"><label for="textarea"></label>
          <br>
          <textarea name="item" id="item" cols="55" rows="5" autocomplete="off" required><?php echo $row['item'] ?></textarea>
          </td>
      </tr>	
      <tr>
        <td align="center" class="espaciar_row"><strong>UNIDAD</strong><strong>
          <input name="unidad" type="text" id="unidad" style="width:110px"
            onKeyPress="return solo_letras(event)" autocomplete="off" required value="<?php echo $row['unidad'] ?>"/>&nbsp;</STRONG>
          <strong> CANTIDAD </strong>
          <input name="cantidad" type="text" id="cantidad" maxlength="20" required autocomplete="off" placeholder="0" autofocus
                style="width:110px; text-align: right" onKeyPress="return solo_numeros(event)" 
                value="<?php echo $row['cantidad'] ?>">
         <input name="modificar" type="submit"  id="modificar" value="GUARDAR"/></td>
        </tr></tfoot>
    </table>
</form>
</td>
  </tr>
</table>

</body>
</html>