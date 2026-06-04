<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

$id_movimiento = @$_REQUEST['id_movimiento'];
$sql = "SELECT * FROM movimientos, departamentos, operaciones, beneficiarios
		WHERE movimientos.id_departamento = departamentos.id_departamento
		AND movimientos.id_operacion = operaciones.id_operacion
		AND movimientos.id_beneficiario = beneficiarios.id_beneficiario
		AND movimientos.id_movimiento = $id_movimiento";
		
$movimiento = mysqli_fetch_array(mysqli_query($bd,$sql));
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<script type="text/javascript" src="../funciones/funciones.js"></script>
<link rel="stylesheet" media="screen" href="../funciones/calendar.css?random=20051112"></link>
<script type="text/javascript" language="javascript" src="../funciones/calendar.js?random=20060118"></script>

</head>

<body onLoad="ContarCaracteres(formulario.concepto,this.formulario.contador,300)">
<table width="100%" height="100%"   >
  <tr>
    <td align="center"> 
<form action="edi_movimiento2.php" method="post" name="formulario" id="formulario"
onSubmit="return confirm('Esta seguro que todos los datos suministrados son correctos?')">
    <table width="600" class="tabla_formulario">
      <thead><tr>
        <td colspan="2" align="center"><strong>EDITAR MOVIMIENTO</strong></td>
      </tr></thead>
      <tbody>
      <tr>
        <td colspan="2" class="subtitulo">INFORMACION DE OFICIO SOLICITANTE</td>
      </tr>
      <tr>
        <td colspan="2" height="15"></td>
      </tr>
      <tr>
        <td width="238" align="right"><strong>FECHA DE OFICIO</strong></td>
        <td width="350"><input name="fecha_oficio" type="text" id="fecha_oficio" class="fecha"
        required maxlength="0" autocomplete="off" value="<?php echo $movimiento['fecha_oficio'] ?>"
        onClick="displayCalendar(document.forms[0].fecha_oficio,'yyyy-mm-dd',this)"
         />        <img src="../images/calendario.png"  height="15"></td>
      </tr>
      <tr>
        <td colspan="2" align="center"><strong>DEPARTAMENTO </strong>          <?php
				$sql = mysqli_query($bd,"SELECT * FROM departamentos ORDER BY departamento");
				echo "<SELECT name='id_departamento' required>";
				echo "<option value='".$movimiento['id_departamento']."' selected>".$movimiento['departamento']." (".$movimiento['referencia'].")</option>";
				while ($departamento=mysqli_fetch_object($sql))
					{
					echo "<option value='$departamento->id_departamento'>$departamento->departamento ($departamento->referencia)</option>";
					}
				echo "</SELECT>";
			?></td> 
      </tr>
      <tr>
        <td align="right"><strong>NUMERO DE OFICIO</strong></td>
        <td><input name="nro_oficio" type="text" id="nro_oficio" value="<?php echo $movimiento['nro_oficio'] ?>"
        onKeyPress="return solo_numeros(event)" maxlength="4" size="5" style="text-align:center"
           ><strong> / <?php echo sistema('periodo'); ?></strong></td>
      </tr>
      <tr>
        <td colspan="2" height="15"></td>
      </tr>
      <tr>
        <td colspan="2" class="subtitulo">DATOS DEL MOVIMIENTO PRESUPUESTARIO</td>
      </tr>
      <tr>
        <td colspan="2" height="15"></td>
      </tr>
      <tr>
        <td align="right"><strong>ID DE MOVIMIENTO</strong></td>
        <td align="left"><input name="nuevo_id_movimiento" type="text" id="nuevo_id_movimiento" style="text-align:center"
        value="<?php echo $movimiento['id_movimiento'] ?>" onKeyPress="return solo_numeros(event)" maxlength="4" size="5">&nbsp;&nbsp; 
        <font color="#999999"><strong>(NO PUEDEN EXISTIR CON EL MISMO ID)</strong></font></td>
      </tr>
      <tr>
        <td align="right"><strong>FECHA DE MOVIMIENTO</strong></td>
        <td align="left"><input name="fecha_movimiento" type="text" id="fecha_movimiento" class="fecha"
        required maxlength="0" autocomplete="off" value="<?php echo $movimiento['fecha_movimiento'] ?>"
        onClick="displayCalendar(document.forms[0].fecha_movimiento,'yyyy-mm-dd',this)"
         />
          <strong><img src="../images/calendario.png" alt=""  height="15"></strong></td>
      </tr>
      <tr>
        <td align="right"><strong>TIPO Y NUMERO DE MOVIMIENTO</strong></td>
        <td align="left"><?php
				$sql = mysqli_query($bd,"SELECT * FROM operaciones ORDER BY operacion");
				echo "<SELECT name='id_operacion' required>";
				echo "<option value='".$movimiento['id_operacion']."' selected>".$movimiento['operacion']."</option>";
				while ($operacion=mysqli_fetch_object($sql))
					{
					echo "<option value='$operacion->id_operacion'>$operacion->operacion</option>";
					}
				echo "</SELECT>";
			?> <strong>NRO</strong>
<input name="nro_movimiento" type="text" id="nro_movimiento" style="text-align:center"
        value="<?php echo $movimiento['nro_movimiento'] ?>" onKeyPress="return solo_numeros(event)" maxlength="4" size="5"
           ></td>
      </tr>
      <tr>
        <td align="right"><strong>ESTADO DEL MOVIMIENTO</strong></td>
        <td align="left">
        <select name="estado_mov" id="estado_mov">
          <option value="<?php echo $movimiento['estado_mov']; ?>" selected><?php echo $movimiento['estado_mov']; ?></option>
          <option value="ABIERTA">ABIERTA</option>
          <option value="CERRADA">CERRADA</option>
          <option value="ANULADA">ANULADA</option>
        </select></td>
      </tr>
      <tr>
        <td colspan="2" height="15"></td>
      </tr>
      <tr>
        <td colspan="2" class="subtitulo">BENEFICIARIO</td>
      </tr>
      <tr>
        <td colspan="2" align="center" height="50">
	<?php
    $sql = mysqli_query($bd,"SELECT * FROM beneficiarios ORDER BY nombres");
    echo "<SELECT name='id_beneficiario' required>";
    echo "<option value='".$movimiento['id_beneficiario']."' selected>".$movimiento['nombres']." ".$movimiento['apellidos']." (".beneficiario($movimiento['id_beneficiario'],'rif_cedula').")</option>";
    while ($beneficiario=mysqli_fetch_object($sql))
        {
        $rif_cedula = beneficiario($beneficiario->id_beneficiario,'rif_cedula');
        echo "<option value='$beneficiario->id_beneficiario'>$beneficiario->nombres $beneficiario->apellidos ($rif_cedula)</option>";
        }
    echo "</SELECT>";
?>
            </td>
      </tr>
      <tr>
        <td colspan="2" class="subtitulo">CONCEPTO</td>
      </tr>
      <tr>
        <td height="92" colspan="2" align="center"><textarea name="concepto" id="concepto" cols="80" rows="3" placeholder="ESCRIBA AQUI..."
                      
        onkeydown="ContarCaracteres(this.form.concepto,this.form.contador,300);"
        onkeyup="ContarCaracteres(this.form.concepto,this.form.contador,300); "><?php echo $movimiento['concepto'] ?></textarea>
          <br>
          <font color="#999999"> Caracteres restantes
            <input readonly type="text" name="contador" size="3" maxlength="3" value="300" style="border:none; font-family: Arial; font-size: 8pt; color: #999999">
            </font></td>
      </tr>
      </tbody>
      <tfoot><tr>
        <td colspan="2" align="center">
        <input name="modificar" type="submit"  id="registrar" value="MODIFICAR"/>
        <input type="hidden" name="id_movimiento" id="id_movimiento" value="<?php echo $id_movimiento ?>"></td>
      </tr></tfoot>
    </table>
</form>
</td>
</tr>
</table>
</body>
</html>