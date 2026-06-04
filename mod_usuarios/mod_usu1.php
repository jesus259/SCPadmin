<?php
include("../login/logueado.php");

$cedula_usu = @$_REQUEST['cedula_usu'];
$usuario = mysqli_fetch_array(mysqli_query($conf,"SELECT * FROM usuarios WHERE cedula_usu = '$cedula_usu'"));
?>

<html>
<head>
<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<script type="text/javascript" src="../funciones/funciones.js"></script>
<link rel="stylesheet" media="screen" href="../funciones/calendar.css?random=20051112"></link>
<script type="text/javascript" language="javascript" src="../funciones/calendar.js?random=20060118"></script>

<body onLoad="ContarCaracteres(formulario.observaciones,formulario.contador,200)">
<table width="100%" height="100%">
  <tr>
    <td>    
<form action="mod_usu2.php" method="post" name="formulario" id="formulario"
onSubmit="return confirm('Esta seguro que todos los datos suministrados son correctos?')">
    <table width="500" align="center" class="tabla_formulario">
     <thead><tr>
        <td colspan="2" align="center">MODIFICAR INFORMACION DEL USUARIO</td>
      </tr></thead>
      <tbody>
      <tr>
        <td width="194" align="right"><strong>CEDULA</strong></td>
        <td align="left">
          <?php
		echo "<strong>$usuario[nac]-$usuario[cedula_usu]</strong>";
		echo "<input name='nac' type='text' id='nac' value='$usuario[nac]' style='display:none'>";
		echo "<input name='cedula_usu' type='text' id='cedula_usu' value='$usuario[cedula_usu]' style='display:none'>";
		?>
          </span></td>
      </tr>
      <tr>
        <td align="right"><strong>PRIMER NOMBRE</strong></td> 
        <td><input name="nombre1" type="text" id="nombre1"  value="<?php echo $usuario['nombre1'] ?>" required
          onKeyPress="return solo_letras(event)"  >
        *</td>
      </tr>
      <tr>
        <td align="right"><strong>SEGUNDO NOMBRE</strong></td>
        <td><input name="nombre2" type="text" id="nombre2"  value="<?php echo $usuario['nombre2'] ?>"
          onKeyPress="return solo_letras(event)"  ></td>
      </tr>
      <tr>
        <td align="right"><strong>PRIMER APELLIDO</strong></td>
        <td><input name="apellido1" type="text" id="apellido1" value="<?php echo $usuario['apellido1'] ?>" required
          onKeyPress="return solo_letras(event)"  >
        *</td>
      </tr>
      <tr>
        <td align="right"><strong>SEGUNDO APELLIDO</strong></td>
        <td><input name="apellido2" type="text" id="apellido2" value="<?php echo $usuario['apellido2'] ?>"
          onKeyPress="return solo_letras(event)"  ></td>
      </tr>
      <tr>
        <td align="right"><strong>FECHA DE NACIMIENTO</strong></td>
        <td><input name="fec_nac" type="text" id="fec_nac" value="<?php echo $usuario['fec_nac'] ?>" readonly required
          onClick="displayCalendar(document.forms[0].fec_nac,'yyyy-mm-dd',this)"
           />
        *</td>
      </tr>
      <tr>
        <td align="right"><strong>ESTADO</strong></td>
        <td><select name="estado_nac" id="estado_nac" required
        	 >
          <option value="<?php echo $usuario['estado_nac'] ?>" selected><?php echo $usuario['estado_nac'] ?></option>
          <option value="">--------------</option>
          <option value="AMAZONAS">AMAZONAS</option>
          <option value="ANZOATEGUI">ANZOATEGUI</option>
          <option value="APURE">APURE</option>
          <option value="ARAGUA">ARAGUA</option>
          <option value="BARINAS">BARINAS</option>
          <option value="BOLIVAR">BOLIVAR</option>
          <option value="CARABOBO">CARABOBO</option>
          <option value="COJEDES">COJEDES</option>
          <option value="DELTA AMACURO">DELTA AMACURO</option>
          <option value="DISTRITO CAPITAL">DISTRITO CAPITAL</option>
          <option value="FALCON">FALCON</option>
          <option value="GUARICO">GUARICO</option>
          <option value="LARA">LARA</option>
          <option value="MERIDA">MERIDA</option>
          <option value="MIRANDA">MIRANDA</option>
          <option value="MONAGAS">MONAGAS</option>
          <option value="NUEVA ESPARTA">NUEVA ESPARTA</option>
          <option value="PORTUGUESA">PORTUGUESA</option>
          <option value="SUCRE">SUCRE</option>
          <option value="TACHIRA">TACHIRA</option>
          <option value="TRUJILLO">TRUJILLO</option>
          <option value="VARGAS">VARGAS</option>
          <option value="YARACUY">YARACUY</option>
          <option value="ZULIA">ZULIA</option>
          <option value="EXTRANJERO">EXTRANJERO</option>
        </select>
        *</td>
      </tr>
      <tr>
        <td align="right"><strong>CIUDAD</strong></td>
        <td><input name="ciudad_nac" type="text" id="ciudad_nac" value="<?php echo $usuario['ciudad_nac'] ?>" required
          onKeyPress="return solo_letras(event)"  >
        *</td>
      </tr>
      <tr>
        <td align="right"><strong>SEXO</strong></td>
        <td><select name="sexo" required  >
          <option value="<?php	echo $usuario['sexo'] ?>" selected><?php echo $usuario['sexo'] ?></option>
          <option value="">--------------</option>
          <option value="MASCULINO">MASCULINO</option>
          <option value="FEMENINO">FEMENINO</option>
        </select>
        *</td>
      </tr>
      <tr>
        <td align="right"><strong>ESTADO CIVIL</strong></td>
        <td><p>
          <select name="est_civil"  >
            <option value="<?php echo $usuario['est_civil'] ?>" selected><?php	echo $usuario['est_civil']?></option>
            <option value="">------------------------</option>
            <option value="SOLTERO(A)">SOLTERO(A)</option>
            <option value="CASADO(A)">CASADO(A)</option>
            <option value="DIVORCIADO(A)">DIVORCIADO(A)</option>
            <option value="VIUDO(A)">VIUDO(A)</option>
            <option value="EN CONCUBINATO">EN CONCUBINATO</option>
            </select>
          *</p></td>
      </tr>
      <tr>
        <td colspan="2" class="subtitulo">INFORMACION  DE CONTACTO</td>
      </tr>
      <tr>
        <td align="right"><strong>TELEFONO CELULAR</strong></td>
        <td><input name="tel_cel" type="text" id="tel_cel" maxlength="11" value="<?php echo $usuario['tel_cel'] ?>" required
        onKeyPress="return solo_numeros(event)"  />
          *</td>
      </tr>
      <tr>
        <td align="right"><strong>TELEFONO DE HABITACION</strong></td>
        <td><input name="tel_hab" type="text" id="tel_hab" maxlength="11" value="<?php echo $usuario['tel_hab'] ?>"
        onKeyPress="return solo_numeros(event)"  /></td>
      </tr>
      <tr>
        <td align="right"><strong>EMAIL</strong></td>
        <td><input name="email" type="text" id="email" value="<?php echo $usuario['email'] ?>"
           /></td>
      </tr>
      <tr>
        <td colspan="2" class="subtitulo">INFORMACION DE HABITACION</td>
      </tr>
      <tr>
        <td align="right"><strong>URBANIZACION</strong></td>
        <td><input name="urb" type="text" id="urb" value="<?php echo $usuario['urb'] ?>" required
          onBlur=";" onChange=";"/>
          *</td>
      </tr>
      <tr>
        <td align="right"><strong>SECTOR</strong></td>
        <td><input name="sector" type="text" id="sector" value="<?php echo $usuario['sector'] ?>" required
          onBlur=";" onChange=";"/>
        *</td>
      </tr>
      <tr>
        <td align="right"><strong>CALLE</strong></td>
        <td><input name="calle" type="text" id="calle" value="<?php echo $usuario['calle'] ?>" required
          onBlur=";" onChange=";"/>
        *</td>
      </tr>
      <tr>
        <td align="right"><strong>CASA</strong></td>
        <td><input name="casa" type="text" id="casa" value="<?php echo $usuario['casa'] ?>" required
          onBlur=";" onChange=";"/>
          *</td>
      </tr>
      <tr>
        <td colspan="2" class="subtitulo">INFORMACION USUARIO</td>
      </tr>
      <tr>
        <td align="right"><strong>CLAVE</strong></td>
        <td><input name="clave1" type="password" id="clave1" value="<?php echo $usuario['clave']; ?>" required    
        	 />
          *</td>
      </tr>
      <tr>
        <td align="right"><strong>REPETIR CLAVE</strong></td>
        <td><input name="clave2" type="password" id="clave2" value="<?php echo $usuario['clave']; ?>" required   
        	 />
          *</td>
      </tr>
      <tr>
        <td align="right"><strong>TIPO </strong></td>
        <td><select name="tipo" id="tipo"  >
          <option value="<?php	echo $usuario['tipo'] ?>" selected><?php echo $usuario['tipo'] ?></option>
          <option value="">--------------</option>
          <option value="ADMINISTRATIVO">ADMINISTRATIVO</option>
          <option value="RRHH">RRHH</option>
        </select>
          *</td>
      </tr>
      <tr>
        <td align="right"><strong>ESTADO </strong></td>
        <td><select name="estado" id="estado"
           >
          <option value="<?php	echo $usuario['estado'] ?>" selected><?php echo $usuario['estado'] ?></option>
          <option value="">--------------</option>
          <option value="ACTIVO">ACTIVO</option>
          <option value="INACTIVO">INACTIVO</option>
        </select>
          *</td>
      </tr>
      <tr>
        <td align="right"><strong>PREGUNTA </strong></td>
        <td><input name="pregunta" type="text" id="pregunta" value="<?php echo $usuario['pregunta']; ?>" required/>
          *</td>
      </tr>
      <tr>
        <td align="right"><strong>RESPUESTA</strong></td>
        <td><input name="respuesta" type="text" id="respuesta" value="<?php echo $usuario['respuesta']; ?>" required/>
          *</td>
      </tr>
      <tr>
        <td colspan="2" class="subtitulo">OBSERVACIONES</td>
      </tr>
      <tr>
        <td colspan="2" align="center"><br>
          <textarea name="observaciones" id="observaciones" cols="60" rows="5" style="font-family:Arial; font-size:8pt"
        onkeydown="ContarCaracteres(this.form.observaciones,this.form.contador,200); "
        onkeyup="ContarCaracteres(this.form.observaciones,this.form.contador,200); "
        
        ><?php echo $usuario['observaciones'] ?></textarea>
          <br>
          <font color="#999999"> Caracteres restantes
            <input readonly type="text" name="contador" maxlength="3" value="200" class="contador">
            </font></td>
      </tr>
      </tbody>
      <tfoot><tr>
        <td colspan="2" align="center">
        <input type="button" name="volver" id="volver" value="VOLVER" onClick="window.history.back()">
        &nbsp;&nbsp;
        <input name="modificar" type="submit" id="modificar" value="MODIFICAR"/></td>
        </tr></tfoot>
    </table>
</form>

</td>
  </tr>
</table>
</body>
</html>