<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
timer_inicio();
$array_banco = datos_banco("banco","BANCO DE VENEZUELA");
?>

<html>
<head>


<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<link rel="stylesheet" media="screen" href="../funciones/calendar.css?random=20051112"></link>
<script type="text/javascript" language="javascript" src="../funciones/calendar.js?random=20060118"></script>
<script src="../funciones/funciones.js"></script>
<script src="funciones_moneda.js"></script>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>
<script>
function habilitar_monto(campo_id){
	//var hoy = new Date();
	//var fecha_hoy = hoy.getDate() + '-' + ( hoy.getMonth() + 1 ) + '-' + hoy.getFullYear();
	//alert(fecha_hoy);

	var id = campo_id.substr(13,5);
	var campo_monto = 'monto'+id;
	var fecha_emision = document.getElementById('fecha_emision').value;
	var fecha_valor = 'fecha_valor'+id;
	var valor = document.getElementById(campo_id).value;
	if(valor==""){
		document.getElementById(fecha_valor).value = "";
		document.getElementById(fecha_valor).disabled = true;
		document.getElementById(campo_monto).value = "";
		document.getElementById(campo_monto).disabled = true;
		}
	else{
		document.getElementById(fecha_valor).value = fecha_emision;
		document.getElementById(fecha_valor).disabled = false;
		document.getElementById(campo_monto).value = "0,00";
		document.getElementById(campo_monto).disabled = false;		
		}
	}
</script>

<body>
<form action="generar_pro2.php" target="new" method="post" name="formulario" id="formulario" onSubmit="return confirm('Esta seguro que los montos son correctos')">

  <table width="950px" align="center" class="tabla_filtro">
   <thead><tr>
     <td colspan="4">GENERAR ARCHIVO  PARA PAGO DE PROVEEDORES POR BANCO DE VENEZUELA</td></tr></thead>
    <tbody>
    <tr>
      <td width="247" class="espaciar"><strong>FECHA EMISION&nbsp;&nbsp;&nbsp;
          <input name="fecha_emision" type="text" class="fecha" id="fecha_emision" required
         maxlength="0" onClick="displayCalendar(document.forms[0].fecha_emision,'yyyy-mm-dd',this)" autocomplete="off"
         value="<?php echo date("Y-m-d"); ?>"/>
        &nbsp; <img src="../images/calendario.png"  height="15"> </strong></td>
      <td width="226" class="espaciar"><strong>LOTE NUMERO  &nbsp;
          <input name="prov_nro_lote" type="text" id="prov_nro_lote" required style="width: 80px; text-align: right;"
          onKeyPress="return solo_numeros(event)" autocomplete="off" value="<?php echo $array_banco['prov_nro_lote']+1; ?>"/>
      </strong></td>
      <td width="332" align="center"><strong>NOTA: </strong>SOLO SE MOSTRARAN LOS BENEFICIARIOS QUE TENGAN CUENTAS BANCARIAS ASOCIADAS</td>
      <td width="125" align="right" class="espaciar">
      <input name="generar" type="submit"  id="generar" value="GENERAR"/></td>
    </tr></tbody>
  </table>
<br>
<table width="950px" align='center' class='tabla_lista'>
  <thead><tr>
    <td width="100px">RIF</td>
    <td width="300px"><p align="left">RAZON SOCIAL</p></td>
    <td><p align="left">CUENTA BANCARIA</p></td>
    <td>FECHA VALOR</td>
    <td>MONTO</td>
  </tr></thead>
  <?php
$sql = "SELECT * FROM beneficiarios WHERE tipo = 'PROVEEDOR' ORDER BY nombres ASC";
$res = mysqli_query($bd,$sql);

$contador = 0;

while($datos_emp=mysqli_fetch_array($res)){
	
$sql_ben_cuenta = 	"SELECT beneficiarios_cuentas.id_ben_banco,
							beneficiarios_bancos.banco,
							beneficiarios_cuentas.nro_cuenta,
							beneficiarios_cuentas.id_ben_cuenta
					FROM beneficiarios_bancos, beneficiarios_cuentas
					WHERE beneficiarios_bancos.id_ben_banco = beneficiarios_cuentas.id_ben_banco
					AND beneficiarios_cuentas.id_beneficiario = ".$datos_emp["id_beneficiario"];	
							
$res_ben_cuenta = mysqli_query($bd,$sql_ben_cuenta);
if(mysqli_num_rows($res_ben_cuenta)!=0)
{			
		$contador++;
		echo "<tbody>
		<tr height='20'>
			<td align='center'>
			<input name='rif_cedula".$contador."' id='rif_cedula".$contador."' type='hidden' value='".$datos_emp["rif_cedula"]."'><b>
			".beneficiario($datos_emp["id_beneficiario"],'rif_cedula')."</b></td>
			<td align='left'>".$datos_emp["nombres"]."</td>
			<td align='center'>";
	
		echo "<select name='id_ben_cuenta$contador' id='id_ben_cuenta$contador' onchange='habilitar_monto(this.id)' style='width: 350px'>";
		echo "<option value=''></option>";
		
			while($ben_cuenta=mysqli_fetch_object($res_ben_cuenta))
				{				
				echo "<option value='$ben_cuenta->id_ben_cuenta'>".formato_nro_cuenta($ben_cuenta->nro_cuenta)." | $ben_cuenta->banco</option>";
				}
			echo "</SELECT>";	
			//echo $sql_ben_cuenta;
						
			echo "
		<td align='left'>			
			<input name='fecha_valor$contador' type='text' class='fecha' id='fecha_valor$contador' required disabled
			 maxlength='0' onClick=\"displayCalendar(document.forms[0].fecha_valor$contador,'yyyy-mm-dd',this)\" autocomplete='off'
			 value=''>
		 </td>
		 </td>
			<td align='right'>
			<input name='monto".$contador."' id='monto".$contador."' type='text' maxlength='20' autocomplete='off' value='' disabled
			style='width:120px; text-align: right' onKeyPress='return solo_numeros(event)' onKeyUp='AmountFormatter(this.id)'>
			</td> 
		</tr></tbody>\n
			";	
	};
}
?>
  <tfoot><tr>
    <td colspan='5'><strong><?php echo $contador?> PROVEEDORES</strong>
    	<input type="hidden" name="contador" value="<?php echo $contador?>"></td>
    </tr></tfoot>
</table>
 </form>

</body> 
</html>
<?php timer_fin(); ?>