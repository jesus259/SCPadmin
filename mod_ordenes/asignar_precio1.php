<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

$id_req = $_REQUEST['id_req'];
$id_req_det = $_REQUEST['id_req_det'];
$row = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM requisiciones WHERE id_req = $id_req"));
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<!-- INICIO VENTANA MODAL ----------------------------------> 
<link href="../funciones/custombox.min.css" rel="stylesheet">
<script src="../funciones/custombox.min.js"></script>
<script src="../funciones/modal.js"></script>
<!-- FIN VENTANA MODAL ---------------------------------->

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<script type="text/javascript" src="../funciones/funciones.js"></script>
<script language="javascript">

function valida()
	{
	precio = document.getElementById('precio').value;
	precio = precio.replace(/\./g,'');
	precio = precio.replace(/\,/g,'.');
	precio = parseFloat(precio);		
	
	if(precio > 0)
		{
		return confirm("Esta seguro que todos los datos suministrados son correctos?");
		}	
	else
		{
		alert("EL MONTO DEBE SER MAYOR A CERO");
		return false;
		}
	}
</script>
</head>

<body>
<table width="100%" height="100%">
  <tr>
    <td align="center">  
<form action="asignar_precio2.php" method="post" name="formulario" id="formulario"
onSubmit="return valida();">
    <table width="600" class="tabla_formulario">
      <thead><tr>
        <td colspan="2" align="center">ASIGNAR PARTIDA PRESUPUESTARIA Y PRECIO UNITARIO</td>
      </tr></thead>
      <tr>
        <td colspan="2" align="center">&nbsp;</td>
      </tr>
      <tr>
        <td width="124" align="right"><strong>CODIGO</strong></td>
        <td width="464" align="left">
          <input name="cod_partida" type="text" id="cod_partida" maxlength="0" autocomplete="off" required style="width:130px; font-weight:bold"/>
          <input name="seleccionar" type="submit" id="seleccionar" value="SELECCIONAR PARTIDA" onClick="modal.open()"/>
          <input type="hidden" name="id_partida" id="id_partida" required>
          <input name="disponibilidad" type="hidden" id="disponibilidad"/></td>
      </tr>
      <tr>
        <td align="right"><strong>PARTIDA</strong></td>
        <td align="left"><input name="partida" type="text" id="partida" style="width:400px" readonly /></td> 
      </tr>
      <tr>
        <td colspan="2" align="right">&nbsp;</td>
        </tr>
      <tr>
        <td colspan="2" align="center"><strong>PRECIO UNITARIO</strong>          <input name="precio" type="text" class="monto" id="precio" maxlength="20" required autocomplete="off" placeholder="0,00"
          onKeyPress="return solo_numeros(event)" onKeyUp="AmountFormatter(this.id);"></td>
        </tr>
      <tr>
        <td colspan="2" align="center">
          <input type="hidden" name="id_req" id="id_req" value="<?php echo $id_req; ?>">
          &nbsp;
          <input type="hidden" name="id_req_det" id="id_req_det" value="<?php echo $id_req_det; ?>"></td>
      </tr>
      <tfoot><tr>
        <td colspan="2" align="center"><input name="asignar" type="submit"  id="asignar" value="ASIGNAR"/></td>
      </tr></tfoot>
  </table>
</form>
</td>
</tr>
</table>
<!-- INICIO DIV MODAL -->
<div id="modal" style="display: none">
<div style="width: 100%; height: 30px;" align="right">
<img src="../images/iconos/ico_cerrar2.png" width="20" height="20" onClick="Custombox.modal.close()"/></div>
<iframe src="sel_partida.php" style="width: 800px; height: 500px; background-color: #FFF; border-radius: 15px;
    border: 0px solid #000; box-shadow: 0px 0px 10px #999"></iframe>  
</div>
<!-- FINAL DIV MODAL -->
</body>
</html>