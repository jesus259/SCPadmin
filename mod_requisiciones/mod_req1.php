<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

$id_req = @$_REQUEST['id_req'];

$sql = "SELECT * FROM requisiciones, departamentos
		WHERE requisiciones.id_departamento = departamentos.id_departamento 
		AND requisiciones.id_req = $id_req";

$row = mysqli_fetch_array(mysqli_query($bd,$sql));
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<script type="text/javascript" src="../funciones/funciones.js"></script>
<link rel="stylesheet" media="screen" href="../funciones/calendar.css?random=20051112"></link>
<script type="text/javascript" language="javascript" src="../funciones/calendar.js?random=20060118"></script>

<script language="javascript">
function ContarCaracteres(field, count, max) {
if (field.value.length > max)
field.value = field.value.substring(0, max);
else
count.value = max - field.value.length;
}
</script>
</head>

<body onLoad="ContarCaracteres(formulario.concepto,formulario.contador,500)">
<table width="100%" height="100%">
  <tr>
    <td align="center">  
<form action="mod_req2.php" method="post" name="formulario" id="formulario"
onSubmit="return confirm('Esta seguro que todos los datos suministrados son correctos?')">
    <table width="500" class="tabla_formulario">
      <thead><tr>
        <td align="center">MODIFICAR REQUISICION DE 
          <?php	echo $row['tipo_req'];	?>
          <input type="hidden" name="id_req" id="id_req" value="<?php echo $id_req; ?>"></td>
      </tr></thead>
     <tbody><tr>
        <td align="center" class="espaciar_row"><strong>FECHA DE SOLICITUD</strong><strong>
          <input name="fecha_req" type="text" class="fecha" id="fecha_req"
        readonly="true" onClick="displayCalendar(document.forms[0].fecha_req,'yyyy-mm-dd',this)" value="<?php echo $row['fecha_req'] ?>"/>
          </strong><strong><img src="../images/calendario.png"  height="15"></strong></td>
      </tr>
      <tr>
        <td class="subtitulo">UNIDAD SOLICITANTE</td>
      </tr>
      <tr>
        <td align="center" class="espaciar_row"><?php
			$sql = mysqli_query($bd,"SELECT * FROM departamentos ORDER BY departamento");
			echo "<SELECT name='id_departamento' required>";
			echo "<option value='".$row['id_departamento']."' selected>".$row['departamento']."</option>";
			while ($departamento=mysqli_fetch_object($sql))
				{
				echo "<option value='$departamento->id_departamento'>$departamento->departamento ($departamento->referencia)</option>";
				}
			echo "</SELECT>";
			?></td> 
        </tr>
      <tr>
        <td class="subtitulo"><strong>DESCRIPCCION</strong></td>
      </tr>
      <tr>
        <td align="center"><br>
          <textarea name="concepto" id="concepto" cols="70" rows="7" placeholder="ESCRIBA AQUI..."
         	           
       		onkeydown="ContarCaracteres(this.form.concepto,this.form.contador,500);"
      		onkeyup="ContarCaracteres(this.form.concepto,this.form.contador,500); "><?php echo $row['concepto']; ?></textarea>
          <br>
          <font color="#999999"> Caracteres restantes
            <input readonly type="text" name="contador" size="3" maxlength="3" value="500" style="border:none; font-family: Arial; font-size: 8pt; color: #999999">
          </font></td>
      </tr></tbody>
      <tfoot><tr>
        <td align="center">
          <input name="boton_limpiar" type="reset"  id="boton_limpiar" value="LIMPIAR"/>
          &nbsp;
          <input name="modificar" type="submit"  id="modificar" value="MODIFICAR"/></td>
      </tr></tfoot>
    </table>
</form>
</td>
</tr>
</table>
</body>
</html>