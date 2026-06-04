<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

@$id_banco = $_REQUEST['id_banco'];
@$mes = $_REQUEST['mes'];
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<script type="text/javascript" src="../funciones/funciones.js"></script>
</head>

<body>
<table width="100%" height="100%">
  <tr>
    <td>  
<form action="gen_conciliacion4.php" method="post" name="formulario" id="formulario"
onSubmit="return confirm('Esta seguro que los parametros suministrados son correctos?')">
    <table width="300" align="center" class="tabla_formulario">
      <thead><tr>
        <td width="642" align="center"><strong>CONCILIACION BANCARIA
          <input type="hidden" name="mes" id="mes" value="<?php echo $mes; ?>">
          <input type="hidden" name="id_banco" id="id_banco" value="<?php echo $id_banco; ?>">
          </strong></td>
      </tr></thead>
      <tr class="espaciar_row">
        <td align="center"><strong>SALDO SEGUN BANCO</strong>&nbsp;
          <input name="saldo_banco" type="text" id="saldo_banco" maxlength="20" required autocomplete="off" placeholder="0,00"
           style="width:100px; text-align: right" onKeyPress="return solo_numeros(event)" onKeyUp="AmountFormatter(this.id);"></td>
      </tr>
      <tfoot><tr>
        <td align="center">
          <input name="generar" type="submit"  id="generar" value="GENERAR"/></td>
      </tr></tfoot>
    </table>
</form></td>
</tr>
</table>
</body>
</html>