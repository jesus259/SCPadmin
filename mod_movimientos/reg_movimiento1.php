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
<form action="reg_movimiento2.php" method="post" name="formulario" id="formulario"
onSubmit="return confirm('Esta seguro que todos los datos suministrados son correctos?')">
    <table width="600" class="tabla_formulario">
      <thead><tr>
        <td colspan="2" align="center">REGISTRO DE NUEVO MOVIMIENTO PRESUPUESTARIO</td>
      </tr></thead>
      <tbody>
      <tr>
        <td colspan="2" align="center" class="espaciar_row"><strong>FECHA DE MOVIMIENTO</strong>
          <input name="fecha_movimiento" type="text" id="fecha_movimiento" class="fecha"
        readonly="true" onClick="displayCalendar(document.forms[0].fecha_movimiento,'yyyy-mm-dd',this)" value="<?php echo fecha_hoy() ?>"/>
        <img src="../images/calendario.png"  height="15"></td>
        </tr>
      <tr>
        <td colspan="2" class="subtitulo">INFORMACION DEL DOCUMENTO SOLICITANTE</td>
      </tr>
      <tr>	
        <td colspan="2"></td>
        </tr>
      <tr class="espaciar_row">
        <td colspan="2" align="center"><strong>FECHA </strong><strong>
          <input name="fecha_oficio" type="text" id="fecha_oficio" class="fecha"
        readonly="true" onClick="displayCalendar(document.forms[0].fecha_oficio,'yyyy-mm-dd',this)" value="<?php echo fecha_hoy() ?>"/>
          <img src="../images/calendario.png"  height="15"></strong></td>
        </tr>
      <tr>
        <td colspan="2" align="center"><?php select_departamento(); ?></td> 
      </tr>
      <tr class="espaciar_row">
        <td colspan="2" align="center"><strong>TIPO&nbsp;&nbsp;
          <select name="tipo_doc" id="tipo_doc">
            <option value="OFICIO" selected>OFICIO</option>
            <option value="SERVICIO">ORDEN DE SERVICIO</option>
            <option value="COMPRA">ORDEN DE COMPRA</option>
            </select>&nbsp;&nbsp;
          NUMERO&nbsp;&nbsp;
          <input name="nro_oficio" type="text" id="nro_oficio" style="text-align:center"
        onKeyPress="return solo_numeros(event)" maxlength="4" size="5"
           >&nbsp;&nbsp;/&nbsp;<?php echo sistema('periodo'); ?></strong></td>
        </tr>
      <tr>
        <td colspan="2"></td>
      </tr>
      <tr>
        <td colspan="2" class="subtitulo">TIPO DE MOVIMIENTO</td>
      </tr>
      <tr class="espaciar_row">
        <td colspan="2" align="center">
			<?php				
				echo "<SELECT name='id_operacion' required>";
				echo "<option value='' selected>SELECCIONE UN TIPO DE MOVIMIENTO...</option>";
				$sql = "SELECT * FROM movimientos WHERE id_operacion = 1";				
				$res = mysqli_query($bd,$sql);
				
				if(mysqli_num_rows($res)==0)
					{
					$sql_operaciones = "SELECT * FROM operaciones ORDER BY operacion";
					}
				else{
					$sql_operaciones = "SELECT * FROM operaciones WHERE operacion <> 'ASIGNACION' ORDER BY operacion";
					}

				$res_operaciones = mysqli_query($bd,$sql_operaciones);
				while($operacion=mysqli_fetch_object($res_operaciones))
					{
					echo "<option value='$operacion->id_operacion'>$operacion->operacion</option>";
					}
				echo "</SELECT>";
			?></td>
      </tr>
      <tr>
        <td colspan="2" class="subtitulo">BENEFICIARIO</td>
      </tr>
      <tr class="espaciar_row">
        <td colspan="2" align="center">
          <!-- INICIO SELECTOR DE BENEFICIARIOS -->

          <SELECT name='id_beneficiario' required>
            <option value='' selected>SELECCIONE UN BENEFICIARIO...</option>     
          <?php
            opciones_beneficiarios('ENTIDAD', 'ENTIDAD');
            opciones_beneficiarios('EMPLEADO', 'EMPLEADOS');
            opciones_beneficiarios('PROVEEDOR', 'PROVEEDORES');
            opciones_beneficiarios('GOBIERNO', 'GOBIERNO');
          ?>
	      </SELECT></td>
      </tr>
      <tr>
        <td colspan="2" class="subtitulo">CONCEPTO</td>
      </tr>
      <tr>
        <td colspan="2" align="center"><br>
          <textarea name="concepto" id="concepto" cols="80" rows="3" placeholder="ESCRIBA AQUI..."
                      
        onkeydown="ContarCaracteres(this.form.concepto,this.form.contador,300);"
        onkeyup="ContarCaracteres(this.form.concepto,this.form.contador,300); "></textarea>
          <br>
          <font color="#999999"> Caracteres restantes
            <input readonly type="text" name="contador" size="3" maxlength="3" value="300" style="border:none; font-family: Arial; font-size: 8pt; color: #999999">
            </font></td>
      </tr>
      </tbody>
      <tfoot><td colspan="2" align="center">
          <input name="boton_limpiar" type="reset" id="boton_limpiar" value="LIMPIAR"/>
          &nbsp;
          <input name="registrar" type="submit"  id="registrar" value="REGISTRAR"/></td>
      </tr></tfoot>
    </table>
</form>
</td>
</tr>
</table>
</body>
</html>