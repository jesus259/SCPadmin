<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
timer_inicio();
?>

<html>
<head>
<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<link rel="stylesheet" media="screen" href="../funciones/calendar.css?random=20051112"></link>
<script type="text/javascript" language="javascript" src="../funciones/calendar.js?random=20060118"></script>
<script src="../funciones/funciones.js"></script>
<script src="funciones_moneda.js"></script>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<body>
<form action="generar2.php" method="post" name="formulario" id="formulario" onSubmit="return confirm('Esta seguro que los montos son correctos')" target="new" >

  <table width="850"   align="center" class="tabla_filtro">
   <thead><tr><td colspan="3">GENERAR ARCHIVO TXT</td></tr></thead>
    <tbody>
    <tr>
      <td width="375" class="espaciar">
      <strong>
FORMATO DE ARCHIVO TXT 
<select name="formato" id="formato" required>
  <option value="" selected>SELECCIONE</option>
  <option value="formato_bdv.php">BANCO DE VENEZUELA</option>
  <option value="formato_bic.php">BANCO BICENTENARIO</option>
  <option value="formato_delsur.php">BANCO DEL SUR (FIDEICOMISO)</option>
</select>
      </strong></td>
      <td width="307" align="center"><strong>FECHA VALOR&nbsp;&nbsp;&nbsp;
          <input name="fecha_emision" type="text" class="fecha" id="fecha_emision" required
         maxlength="0" onClick="displayCalendar(document.forms[0].fecha_emision,'yyyy-mm-dd',this)" autocomplete="off"
         value="<?php echo date("Y-m-d"); ?>"/>&nbsp; 
          <img src="../images/calendario.png"  height="15">
      </strong></td>
      <td width="106" align="left" class="espaciar">
      <input name="generar" type="submit"  id="generar" value="GENERAR TXT"/></td>
    </tr></tbody>
  </table>
<br>
<table width="850"  align='center' class='tabla_lista'>
  <thead><tr>
    <td>CEDULA</td>
    <td>NOMBRES Y APELLIDOS</td>
    <td>CUENTA BDV</td>
    <td>CUENTA BIC</td>
    <td>ESTADO</td>
    <td>MONTO</td>
  </tr></thead>
  <?php
$sql = "SELECT * FROM beneficiarios WHERE tipo = 'EMPLEADO' AND estado = 'ACTIVO' ORDER BY nombres ASC";
$res = mysqli_query($bd,$sql);

$cantidad = 0;

while($datos_emp=mysqli_fetch_array($res)){
echo "<tbody><tr height='20'>
			<td align='center'>
			<input name='cedula".$cantidad."' id='cedula".$cantidad."' type='hidden' value='".$datos_emp["rif_cedula"]."'><b>
			".beneficiario($datos_emp["id_beneficiario"],'rif_cedula')."</b></td>
			<td align='center'>".$datos_emp["nombres"]." ".$datos_emp["apellidos"]."</td>
			<td align='center'>".formato_nro_cuenta($datos_emp["nro_cuenta_bdv"])."</a></td>
			<td align='center'>".formato_nro_cuenta($datos_emp["nro_cuenta_bic"])."</a></td>
			<td align='center'>".$datos_emp["estado"]."</a></td>
			<td align='right'>
			<input name='monto".$cantidad."' id='monto".$cantidad."' type='text' maxlength='20' autocomplete='off' value='0,00'
                style='width:120px; text-align: right' onKeyPress='return solo_numeros(event)' onKeyUp='AmountFormatter(this.id)'>
			</td> 
			</tr></tbody>\n
			";	
		$cantidad++;
		};
?>
  <tfoot><tr>
    <td colspan='6'><strong>EXISTEN <?php echo $cantidad?> EMPLEADOS REGISTRADOS</strong></td>
    </tr></tfoot>
</table>
 </form>

</body> 
</html>
<?php timer_fin(); ?>