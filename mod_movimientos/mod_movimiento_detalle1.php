<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

$id_movimiento = @$_REQUEST['id_movimiento'];
$total_movimiento = total_movimiento($id_movimiento);
$id_detalle = @$_REQUEST['id_detalle'];

$row = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM movimientos_detalles, partidas
		WHERE movimientos_detalles.id_partida = partidas.id_partida
		AND movimientos_detalles.id_detalle = $id_detalle"));
		
$monto = formato_moneda(abs($row['monto']),"ITALIANO");
?>

<html>
<head>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<script type="text/javascript" src="../funciones/funciones.js"></script>
<script src="funciones_moneda.js"></script>

<body>
<table width="100%" height="100%">
  <tr>
    <td>
<form action="mod_movimiento_detalle2.php" method="post" name="formulario" id="formulario" onSubmit="return confirm('ESTA SEGURO DE QUE TODOS LOS DATOS SON CORRECTOS')">
    <table width="450" align="center" class="tabla_formulario">
      <thead><tr>
        <td colspan="2" align="center">MODIFICAR DETALLE DE PARTIDA</td>
      </tr></thead>
      <tr>
        <td colspan="2" align="center">
          <input type="hidden" name="id_movimiento" id="id_movimiento" value="<?php echo $id_movimiento?>">&nbsp;
          <input type="hidden" name="id_detalle" id="id_detalle" value="<?php echo $id_detalle?>">
          &nbsp;
          </td>
        </tr>
      <tr>
        <td width="124" align="right"><strong>CODIGO</strong></td>
        <td width="314" align="left"><?php echo formato_cod_partida(cod_partida($row["id_partida"])); ?></td>
        </tr>
      <tr>
        <td align="right"><strong>ACTIVIDAD</strong></td>
        <td align="left"><?php echo dato_departamento('cod_actividad',formato_cod_partida(cod_partida($row["id_partida"]),'act'),'departamento'); ?></td>
      </tr>
      <tr>
        <td align="right"><strong>DESCRIPCION</strong><br></td>
        <td align="left"><?php echo $row['partida']?></td>
      </tr>
      <tr>
        <td colspan="2" align="center">&nbsp;</td>
      </tr>
      <tr>
        <td colspan="2" align="center"><strong>MONTO</strong>
          <input name="monto" id="monto" type="text" class="monto" autocomplete="off" placeholder="0.00" required autofocus
          onKeyPress="return solo_numeros(event)" onKeyUp="AmountFormatter(this.id);" 
          value="<?php echo $monto ?>">
</td>
        </tr>
      <tr>
        <td colspan="2" align="right">&nbsp;</td>
      </tr>
      <tfoot><tr>
        <td colspan="2" align="center"><input name="modificar" type="submit"  id="modificar" value="GUARDAR"/></td>
        </tr></tfoot>
    </table>
</form>
</td>
  </tr>
</table>

</body>
</html>