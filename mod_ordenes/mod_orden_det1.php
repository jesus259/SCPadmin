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
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<script type="text/javascript" src="../funciones/funciones.js"></script>
</head>

<body>
<table width="100%" height="100%">
  <tr>
    <td>
<form action="mod_orden_det2.php" method="post" name="formulario" id="formulario" onSubmit="return confirm('ESTA SEGURO DE QUE TODOS LOS DATOS SON CORRECTOS')">
    <table width="400" align="center" class="tabla_formulario">
      <thead><tr>
        <td colspan="2" align="center">MODIFICAR DETALLE DE REQUISICION
          <input type="hidden" name="id_req_det" id="id_req_det" value="<?php echo $id_req_det?>">
          <input type="hidden" name="id_req" id="id_req" value="<?php echo $id_req?>"></td>
      </tr></thead>
      <tr class="subtitulo">
        <td colspan="2" align="center"><strong>DESCRIPCION</strong></td>
      </tr>
      <tr class="espaciar">
        <td colspan="2" align="center"><br>
          <textarea name="item" id="item" cols="55" rows="3" autocomplete="off" required><?php echo $row['item'] ?></textarea>
          </td>
      </tr>
      <tr>
        <td width="50%" align="right"><strong>UNIDAD</strong></td>
        <td width="50%" align="left"><strong>
          <input name="unidad" type="text" id="unidad" class="monto"
            onKeyPress="return solo_letras(event)" autocomplete="off" required value="<?php echo $row['unidad'] ?>"/>
          </strong></td>
      </tr>
      <tr>
        <td align="right"><strong>CANTIDAD </strong></td>
        <td align="left">
        <input name="cantidad" type="text" id="cantidad" maxlength="20" required autocomplete="off" placeholder="0"
        autofocus class="monto" onKeyPress="return solo_numeros(event)" value="<?php echo $row['cantidad'] ?>"></td>
        </tr>
      <tr>
        <td align="right"><strong>PRECIO UNITARIO</strong></td>
        <td align="left">
          <input name="precio" type="text" id="precio" maxlength="20" required autocomplete="off" 
        placeholder="0,00" class="monto" onKeyPress="return solo_numeros(event)"
        onKeyUp="AmountFormatter(this.id);" value="<?php echo formato_moneda($row['precio'],"ITALIANO") ?>"></td     
      ></tr>        
            <tr>
              <td colspan="2" align="center" height="10px"></td>
            </tr>
          <tfoot>
            <tr>
              <td colspan="2" align="center"><input name="modificar" type="submit"  id="modificar" value="GUARDAR"/></td>
            </tr>
          </tfoot>
    </table>
</form>
</td>
  </tr>
</table>

</body>
</html>