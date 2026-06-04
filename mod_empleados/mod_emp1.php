<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

$rif_cedula = $_REQUEST['rif_cedula'];
$row = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM beneficiarios WHERE rif_cedula = $rif_cedula"));
?>

<html>
<head>
<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<script type="text/javascript" src="../funciones/funciones.js"></script>
<link rel="stylesheet" media="screen" href="../funciones/calendar.css?random=20051112"></link>
<script type="text/javascript" language="javascript" src="../funciones/calendar.js?random=20060118"></script>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<body>
<table width="100%" height="100%">
  <tr>
    <td align="center" valign="middle">
<form action="mod_emp2.php" method="post" name="formulario" id="formulario"
onSubmit="return confirm('ESTA SEGURO DE QUE TODOS LOS DATOS SON CORRECTOS');">
    <table width="500" class="tabla_formulario">
      <thead><tr>
        <td colspan="2" align="center">MODIFICAR EMPLEADO</td>
      </tr></thead>
      <tr>
        <td colspan="2" align="center" class="subtitulo">DATOS  PERSONALES
          <input type="hidden" name="id_beneficiario"
        id="id_beneficiario" value="<?php echo $row['id_beneficiario']?>"></td>
      </tr>
      <tr>
        <td width="219" align="right"><strong>CEDULA
          
          </strong></td>
        <td width="267" align="left">
          <p><strong>
            <select name="identificador" id="identificador" style="height: 23px">
              <option selected><?php echo $row['identificador']; ?></option>
              <option>V</option>
              <option>E</option>
              <option>J</option>
              <option>G</option>
            </select>
          </strong>
            <input name="rif_cedula" type="text" id="rif_cedula" style="width: 75px; text-align: center"
        autocomplete="off" value="<?php echo $row['rif_cedula']; ?>" required
         maxlength="9" onKeyPress="return solo_numeros(event)" />
            <input name="nro_chequeo" type="text" id="nro_chequeo" autocomplete="off" style="width: 30px; text-align: center"
        value="<?php echo $row['nro_chequeo']; ?>" maxlength="1" onKeyPress="return solo_numeros(event)" />
          </p></td>
      </tr>
      <tr>
        <td align="right"><strong>NOMBRES</strong></td> 
        <td><input name="nombres" type="text" id="nombres"
        onKeyPress="return solo_letras(event)" value="<?php echo $row['nombres']?>"
          onBlur="javascript:this.value=this.value.toUpperCase()"
          onChange="javascript:this.value=this.value.toUpperCase()"></td>
      </tr>
      <tr>
        <td align="right"><strong>APELLIDOS</strong></td>
        <td><input name="apellidos" type="text" id="apellidos"
        onKeyPress="return solo_letras(event)" value="<?php echo $row['apellidos']?>"
          onBlur="javascript:this.value=this.value.toUpperCase()"
          onChange="javascript:this.value=this.value.toUpperCase()"></td>
      </tr>
      <tr>
        <td align="right"><strong>SEXO</strong></td>
        <td><select name="sexo" id="sexo"
          onBlur="javascript:this.value=this.value.toUpperCase(); "
          onChange="javascript:this.value=this.value.toUpperCase(); ">
          <option selected=<?php echo $row['sexo'];?>><?php echo $row['sexo'];?></option>
          <option value="MASCULINO">MASCULINO</option>
          <option value="FEMENINO">FEMENINO</option>
        </select></td>
      </tr>
      <tr>
        <td align="right"><strong>FECHA DE NACIMIENTO</strong></td>
        <td><input name="fecha_nac" type="text" id="fecha_nac" value="<?php echo $row['fecha_nac']; ?>" class="fecha"
        readonly="true" onClick="displayCalendar(document.forms[0].fecha_nac,'yyyy-mm-dd',this)"/>
          <img src="../images/calendario.png"  height="15"></td>
      </tr>
      <tr>
        <td align="right"><strong>LUGAR DE NACIMIENTO</strong></td>
        <td><input name="lugar_nac" type="text" id="lugar_nac" maxlength="100" value="<?php echo $row['lugar_nac'];?>"
          onBlur="javascript:this.value=this.value.toUpperCase()"
          onChange="javascript:this.value=this.value.toUpperCase()"></td>
      </tr>
      <tr>
        <td align="right"><strong>ESTADO CIVIL</strong></td>
        <td><select name="est_civil" id="est_civil"
          onBlur="javascript:this.value=this.value.toUpperCase(); "
          onChange="javascript:this.value=this.value.toUpperCase(); ">
          <option selected=<?php echo $row['est_civil'];?>><?php echo $row['est_civil'];?></option>
          <option value="SOLTERO(A)">SOLTERO(A)</option>
          <option value="CASADO(A)">CASADO(A)</option>
          <option value="DIVORCIADO(A)">DIVORCIADO(A)</option>
          <option value="VIUDO(A)">VIUDO(A)</option>
          <option value="EN CONCUBINATO">EN CONCUBINATO</option>
          </select></td>
      </tr>
	  <tr>
        <td align="right"><strong>CARGO A DESEMPEÑAR</strong></td>
        <td><select name="cargo" id="cargo"
          onBlur="javascript:this.value=this.value.toUpperCase(); "
          onChange="javascript:this.value=this.value.toUpperCase(); ">
          <option selected=<?php echo $row['id_cargo'];?>><?php 
		  $Ncargo=$row['id_cargo'];
			$consulta_cargo=$conf->query("SELECT * FROM cargos WHERE id='$Ncargo'");
			$cargo_re=$consulta_cargo->fetch_assoc();
			echo $row_cargo=$cargo_re['cargo'];
		  ?></option>
          <?while($rowcargos=mysqli_fetch_array($cargos)){?>
			<option value="<?echo $rowcargos['cargo']?>"><?echo $rowcargos['cargo']?></option>
		  <?}?>
          </select></td>
      </tr>
	  <tr>
        <td align="right"><strong>Estatus de Contratacion</strong></td>
        <td><select name="contrato" id="contrato"
          onBlur="javascript:this.value=this.value.toUpperCase(); "
          onChange="javascript:this.value=this.value.toUpperCase(); ">
          <option selected=<?php echo $row['contrato'];?>><?php echo $row['contrato'];?></option>
          <option value="CONTRATADO">CONTRATADO</option>
          <option value="FIJO">FIJO</option>
          </select></td>
      </tr>
	  <tr>
        <td align="right"><strong>ANTIGUEDAD</strong></td>
        <td><select name="ant" type="text" id="ant"
          onBlur="javascript:this.value=this.value.toUpperCase();"
          onChange="javascript:this.value=this.value.toUpperCase();"/>
          <option selected=<?php echo $row['antiguedad'];?>><?php echo $row['antiguedad'];?></option>
          <option value="0">0</option>
          <?php
          $consulta_ant = $conf->query("SELECT * FROM antiguedad");
          while($row_ant = mysqli_fetch_array($consulta_ant)){?>
            <option value="<?php echo $row_ant['porcentual']?>"><?php echo $row_ant['anos']." - ".$row_ant['porcentual']."%" ?></option>
          <?php }?>
        </select></td>
      </tr>
	  <tr>
        <td align="right"><strong>HIJOS</strong></td>
        <td><input name="hijos" type="number" id="hijos"  value="<?php echo $row['hijos']; ?>"
          onBlur="javascript:this.value=this.value.toUpperCase();"
          onChange="javascript:this.value=this.value.toUpperCase();"/></td>
      </tr>
	  <tr>
        <td align="right"><strong>ESPECIALIZACION-PROFESION</strong></td>
        <td><select name="prof" id="prof" REQUIRED
          onBlur="javascript:this.value=this.value.toUpperCase(); "
          onChange="javascript:this.value=this.value.toUpperCase(); ">
          <option selected=<?php echo $row['profesion'];?>><?php echo $row['profesion'];?></option>
          <option value="SIN PROFESION">S/ PROFESION</option>
          <option value="PROFESIONAL">PROFESIONAL</option>
          <option value="TECNICO SUPERIOR UNIVERSITARIO">TECNICO SUPERIOR</option>
          <option value="ESPECIALISTA">ESPECIALISTA</option>
          <option value="MAGISTER">MAGISTER</option>
		  <option value="DOCTOR">DOCTOR</option>
          <option value=""></option>
          </select></td>
      </tr>
	  <tr>
        <td align="right"><strong>RANGO DE PROFESIONALIZACION</strong></td>
        <td><select name="rango" id="rango"
          onBlur="javascript:this.value=this.value.toUpperCase(); "
          onChange="javascript:this.value=this.value.toUpperCase(); ">
          <option value="<?php echo $row['rango'];?>" selected=<?php echo $row['rango'];?>><?php 
		  $rango=$row['rango'];
			$consulta_rango=$conf->query("SELECT * FROM rangos WHERE id='$rango'");
			$rango_row=$consulta_rango->fetch_assoc();
			echo $row_rango=$rango_row['tipo'] ." - ".$rango_row['nivel'];
		  ?></option>
          <?while($rowr=mysqli_fetch_array($list_rango)){?>
			<option value="<?echo $rowr['id']?>"><?echo $rowr['tipo']." - ".$rowr['nivel']?></option>
		  <?}?>
          </select></td>
      </tr>
      <tr>
        <td colspan="2" class="subtitulo">INFORMACION  DE CONTACTO</td>
      </tr>
      <tr>
        <td align="right"><strong>TELEFONO 1</strong></td>
        <td><input name="telefono1" type="text" id="telefono1" maxlength="11"
        onKeyPress="return solo_numeros(event)"  value="<?php echo $row['telefono1']; ?>"
           /></td>
      </tr>
      <tr>
        <td align="right"><strong>TELEFONO 2</strong></td>
        <td><input name="telefono2" type="text" id="telefono2" maxlength="11"
        onKeyPress="return solo_numeros(event)"  value="<?php echo $row['telefono2']; ?>"
           /></td>
      </tr>
      <tr>
        <td align="right"><strong>EMAIL</strong></td>
        <td><input name="email" type="text" id="email"  value="<?php echo $row['email']; ?>"
          onBlur="javascript:this.value=this.value.toUpperCase();"
          onChange="javascript:this.value=this.value.toUpperCase();"/></td>
      </tr>
      <tr>
        <td colspan="2" class="subtitulo"><strong>DIRECCION DE HABITACION</strong></td>
      </tr>
      <tr>
        <td colspan="2" align="center" class="espaciar_row"><br>
          <textarea name="direccion" id="textarea" cols="70" rows="5"><?php echo $row['direccion']; ?></textarea>
          <br>
          <br></td>
      </tr>
      <tr>
        <td colspan="2" class="subtitulo">INFORMACION DE CUENTA</td>
      </tr>
      <tr>
        <td align="right"><strong>NUMERO DE CUENTA BDV</strong></td>
        <td align="left"><input name="nro_cuenta_bdv" type="text" id="nro_cuenta_bdv" size="17" maxlength="20"
          onKeyPress="return solo_numeros(event)" value="<?php echo $row['nro_cuenta_bdv']; ?>"/></td>
      </tr>
      <tr>
        <td align="right"><strong>NUMERO DE CUENTA BIC</strong></td>
        <td align="left"><input name="nro_cuenta_bic" type="text" id="nro_cuenta_bic" size="17" maxlength="20"
          onKeyPress="return solo_numeros(event)" value="<?php echo $row['nro_cuenta_bic']; ?>"/></td>
        </tr>
      <tr>
        <td align="right"><strong>ESTADO</strong></td>
        <td align="left"><select name="estado" id="estado">
          <option selected=<?php echo $row['estado']; ?>><?php echo $row['estado']; ?></option>
          <option value="ACTIVO">ACTIVO</option>
          <option value="INACTIVO">INACTIVO</option>
          </select></td>
      </tr>
      <tfoot><tr>
        <td colspan="2" align="center">
          <input name="modificar" type="submit"  id="modificar" value="GUARDAR"/></td>
      </tr></tfoot>
    </table>
</form>
</td>
  </tr>
</table>
</body>
</html>