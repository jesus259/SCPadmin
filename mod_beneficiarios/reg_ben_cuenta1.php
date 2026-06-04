<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
timer_inicio();
@$id_beneficiario = $_REQUEST['id_beneficiario'];
?>
<html>
<head>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<script type="text/javascript" src="../funciones/funciones.js"></script>
<script>
function valida_cuenta(){
	var nro_cuenta = document.getElementById('nro_cuenta').value;
	var cod_banco = document.getElementById('cod_banco').value;
	if(nro_cuenta.length==20)
		{
		if(nro_cuenta.substr(0,4)==cod_banco)
			{
			return true;
			}
		else{
			alert('El codigo del banco no coincide con el numero de cuenta!');
			return false;
			}
		}
	else{
		alert('El número de cuenta debe tener 20 digitos!');
		return false;
		}	
	}
</script>


<body>
  <table width="100%" height="100%">
  <tr>
    <td align="center">
<form action="reg_ben_cuenta2.php" method="post" name="formulario" id="formulario" onSubmit="return valida_cuenta()">
    <table width="500" class="tabla_formulario">
      <thead><tr>
        <td colspan="2" align="center">REGISTRAR CUENTA BANCARIA
          <input type="hidden" name="id_beneficiario" id="id_beneficiario" value="<?php echo $id_beneficiario; ?>"></td>
      </tr></thead>	
      <tr>
        <td colspan="2" align="center">&nbsp;</td>
        </tr>
      <tr>
        <td align="right"><strong>BANCO</strong></td>
        <td align="lfet"><?php
			// SELECT DE BANCOS ------------------------------------------------------------------------------------------
			echo "<select name='cod_banco' id='cod_banco' required>";
			echo "<option value=''>SELECCIONE...</option>";
			
			// SQL DE BANCOS
			$sql = mysqli_query($bd,"SELECT * FROM beneficiarios_bancos ORDER BY banco ASC");
			
			// RELLENADO DE FILAS				
			while($banco=mysqli_fetch_object($sql))
				{
				echo "<option value='$banco->cod_banco'>$banco->banco</option>";
				}
			echo "</SELECT>";
			//FIN DE SELECT BANCOS  ------------------------------------------------------------------------------------------
			?></td>
      </tr>
      <tr>
        <td width="155" align="right"><strong>TIPO DE CUENTA</strong></td>
        <td width="233" align="lfet"><select name="tipo_cuenta" id="tipo_cuenta" required>
          <option value="">SELECCIONE...</option>
          <option value="CORRIENTE">CORRIENTE</option>
          <option value="AHORRO">AHORRO</option>
          </select></td> 
      </tr>
      <tr>
        <td align="right"><strong>NUMERO DE CUENTA</strong></td>
        <td><input name="nro_cuenta" type="text" id="nro_cuenta" onKeyPress="return solo_numeros(event)" size="30"
        required maxlength="20" autocomplete="off"></td>
      </tr>
      <tr>
        <td colspan="2">&nbsp;</td>
      </tr>
      <tfoot><tr>
        <td colspan="2" align="center">
          <input name="boton_registrar" type="submit" id="boton_registrar" value="REGISTRAR"/>
          </td>
      </tr></tfoot>
    </table>
    </form>
	</td>
  </tr>
</table>

</body>
</html>