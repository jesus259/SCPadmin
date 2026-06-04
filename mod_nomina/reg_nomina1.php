<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<script type="text/javascript" src="../funciones/funciones.js"></script>
<link rel="stylesheet" media="screen" href="../funciones/calendar.css?random=20051112"></link>
<script type="text/javascript" language="javascript" src="../funciones/calendar.js?random=20060118"></script>

</head>

<body>
<table width="100%" height="100%">
  <tr>
    <td align="center">
<form action="reg_nomina2.php" method="post" name="formulario" id="formulario" enctype="multipart/form-data"
onSubmit="return confirm('Esta seguro que todos los datos suministrados son correctos?')">
    <table width="600px" class="tabla_formulario">
      <thead>
     	<tr>
        <td colspan="2"><strong>REGISTRO DE NUEVO MOVIMIENTO</strong></td>
        </tr>
      </thead>
      <tbody>
      <tr>
        <td width="50%">&nbsp;</td>
        <td>&nbsp;</td>
        </tr>
      <tr>
        <td align="right"><strong>FECHA DE MOVIMIENTO</strong></td>
        <td><input name="fecha_movimiento" type="text" id="fecha_movimiento" class="fecha"
        required maxlength="0" autocomplete="off" value="<?php echo fecha_hoy() ?>"
        onClick="displayCalendar(document.forms[0].fecha_movimiento,'yyyy-mm-dd',this)"/> <img src="../images/calendario.png"height="15"></td>
      </tr>
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        </tr>
      <tr>
        <td colspan="2" class="formulario_subtitulo"><strong>INFORMACION DE OFICIO</strong></td>
        </tr>
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td align="right"><strong>FECHA DE OFICIO</strong></td>
        <td><input name="fecha_oficio" type="text" id="fecha_oficio" class="fecha"
        required maxlength="0" autocomplete="off" value=""
        onClick="displayCalendar(document.forms[0].fecha_oficio,'yyyy-mm-dd',this)"/> <img src="../images/calendario.png"  height="15"></td>
      </tr>
      <tr>
        <td align="right"><strong>NUMERO DE OFICIO</strong></td>
        <td><input name="nro_oficio" type="text" id="nro_oficio"
        onKeyPress="return solo_numeros(event)" maxlength="4" size="5">
          <strong> / <?php echo sistema('periodo'); ?></strong></td>
      </tr>
      <tr>
        <td colspan="2" align="center"><?php
				$res = mysqli_query($bd,"SELECT * FROM departamentos ORDER BY departamento");
				echo "<SELECT name='id_departamento' required>";
				echo "<option value='' selected>SELECCIONE UN DEPARTAMENTO...</option>";
				while ($departamento=mysqli_fetch_object($res))
					{
					echo "<option value='$departamento->id_departamento'>$departamento->departamento ($departamento->referencia)</option>";
					}
				echo "</SELECT>";
			?></td>
        </tr>
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td colspan="2" class="formulario_subtitulo"><strong>CONCEPTO</strong></td>
        </tr>
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td colspan="2" align="center">
        <textarea name="concepto" id="concepto" cols="80" rows="3" placeholder="ESCRIBA AQUI..." style="width: 90%"
       onkeydown="ContarCaracteres(this.form.concepto,this.form.contador,300);"
        onkeyup="ContarCaracteres(this.form.concepto,this.form.contador,300); "></textarea>
          <br>
          <font color="#999999"> Caracteres restantes
          <input readonly type="text" name="contador" size="3" maxlength="3" value="300" style="border:none; font-family: Arial; font-size: 8pt; color: #999999">
          </font></td>
        </tr>
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td colspan="2" class="formulario_subtitulo"><strong>CARGAR TXT</strong></td>
        </tr>
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td colspan="2" align="center"><input id="txt" name="txt" size="30" type="file" accept="text/txt"/></td>
        </tr>
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      </tbody>
      <tfoot>
      <tr>      
        <td colspan="2" class="formulario_pie">
        <input name="boton_limpiar" type="reset" id="boton_limpiar" value="LIMPIAR"/>
&nbsp;
<input name="registrar" type="submit" id="registrar" value="REGISTRAR"/></td>
        </tr>
       </tfoot>
    </table>
</form>
</td>
</tr>
</table>
</body>
</html>