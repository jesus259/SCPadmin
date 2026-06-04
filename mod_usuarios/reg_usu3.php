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

<script language="javascript" type="text/javascript">
	function valida(){
		if(document.getElementById("clave1").value.length <= 7){
			alert('Ingrese un minimo de 8 caracateres');
			return false;
		}
		
		if(document.getElementById("clave1").value != document.getElementById("clave2").value){
			alert('Ambas claves deben ser exactamente iguales');
			return false;
			}
	}
	
	function check_password(pwd)
	{
    var span_log = document.getElementById("pwd_log");		// Where the debug info appears
    var span_bar = document.getElementById("pwd_bar");		// Where the colored strength bar appears
    var span_meter = document.getElementById("pwd_meter");	// Where the strength word appears

    var floatEntropy;		// Maximum possible combinations of password characters
    var intBase = 0;		// Total number of characters in the character sets used in the password
    var intPwdLen;		// length of the password
    var strUnique="";		// Sort of unique characters used, I count no more than 2 of each
    var intUniqueLen=0;		// Length of "unique" character string, allowing 2 of each character max
    var intStrength = 0;	// Calculated password strangth
    var x;			// General counter

    var barWidth;		// Current width and color of the bar
    var barColor;

    var DEBUG=0;    		// Set to 1 for debug output


    intPwdLen = pwd.length;	// Length of typed password

    // Entropy space determined by number of possible combinations
    // of character sets, 26 each for upper an lower case letters,
    // 10 for digits, 33 for special characters.

    // Lowercase letters - there are 26 possibilities

    if (pwd.match(/[a-z]/))
    {
        intBase = intBase + 26;
    }

    // Uppercase = 26

    if (pwd.match(/[A-Z]/))
    {
        intBase = intBase + 26;
    }

    // Digits = 10

    if (pwd.match(/[0-9]/))
    {
        intBase = intBase + 10;
    }

    // Special characters = 33

    if (pwd.match(/[\W_]/))
    {
        intBase = intBase + 33;
    }

    // Strip out duplicate bytes (allow 2 only) to avoid passwords like aaaaaaaaaaaaaaaaaa or 123123123123
    // Don't use regex because special characters mess it up

    for (x = 0; x < intPwdLen; x++)
    {
        var intMatches = 0;
        for (var i = x+1; i < intPwdLen; i++)
        {
            if (pwd.charAt(x) == pwd.charAt(i))
                intMatches = intMatches + 1;
        }
        if (intMatches < 2)
            strUnique = strUnique + pwd.charAt(x);
    }
    strUniqueLen = strUnique.length;

    // Entropy for only unique bytes in password

    floatEntropy = Math.pow(intBase, strUniqueLen);

    // Calculate pwd strength as the exponent of entropy

    x = floatEntropy;
    while (x >= 10) {
        intStrength = intStrength + 1;
        x = x / 10;
    }

    // Scale from 0 - 50, max strength is 50

    if (intStrength > 30) intStrength = 30;

    // Convert strength into words and colors.
    // If you want to evaluate strength differently
    // you can change this section.

    if (intStrength == 0) strDesc = "";
    else if (intStrength <= 1) 
    {
        strDesc = "BAJO";
        barColor = "Red";
    }
    else if (intStrength <= 5) 
    {
        strDesc = "POCO";
        barColor = "Orange";
    }
    else if (intStrength <= 10) 
    {
        strDesc = "MEDIO";
        barColor = "yellow";
    }
    else if (intStrength <= 15) 
    {
        strDesc = "ALTO";
        barColor = "GreenYellow";
    }
    else if (intStrength > 15) 
    {
        strDesc = "MUY ALTO";
        barColor = "Green";
    }

    // Output debug/information text

    if (DEBUG)
	span_log.innerHTML = "<br>Length is " + intPwdLen + ". "
    	+ "<br>Unique string is " + strUnique + " with length " + strUniqueLen + "."
        + "<br>Base is " + intBase + ". " + "<br>Entropy is " 
        + floatEntropy.toExponential() + ". "
        + "<br>Password strength is " + intStrength + "."
        + "<br>Password is " + pwd + "."
        ;

    // Show strength meter bar

    barWidth = intStrength * 4;     // Scale up to 200px width

    span_bar.innerHTML = "";
    span_bar.style.width=barWidth + "px";
    span_bar.style.height="8px";
    span_bar.style.border="1px solid gray";
    span_bar.style.backgroundColor=barColor;
    span_bar.style.margin="0px";
    span_bar.style.padding="0px";

    // Show the strength word

    span_meter.innerHTML = strDesc + "&nbsp;";

    // Return password strengh

    if (intPwdLen > 0)
        return(intStrength);
}
</script>
</head>

<body>
<table width="100%" height="100%">
  <tr>
    <td align="center">
<form action="reg_usu4.php" method="post" name="formulario" id="formulario"
onSubmit="return (valida() && confirm('Esta seguro que todos los datos suministrados son correctos?'))">
    <table width="500" class="tabla_formulario fondo_claro">
    <thead><tr>
        <td colspan="3" align="center">REGISTRO DE NUEVO PERSONAL</td>
    </tr></thead>
	<tr>
        <td width="173" align="right"><strong>CEDULA</strong></td>
        <td colspan="2" align="left">
          <?php
		$nac = $_REQUEST['nac'];
        $cedula_usu = $_REQUEST['cedula_usu'];
		echo "<strong>$nac-$cedula_usu</strong>";
		echo "<input name='nac' type='text' id='nac' value='$nac' style='display:none'>";
		echo "<input name='cedula_usu' type='text' id='cedula' value='$cedula_usu' style='display:none'>";
		?>
        </span></td>
      </tr>
      <tr>
        <td align="right"><strong>PRIMER NOMBRE</strong></td> 
        <td colspan="2"><input name="nombre1" type="text" id="nombre1" onKeyPress="return solo_letras(event)" required
           >
          *</td>
      </tr>
      <tr>
        <td align="right"><strong>SEGUNDO NOMBRE</strong></td>
        <td colspan="2"><input name="nombre2" type="text" id="nombre2" onKeyPress="return solo_letras(event)"
           ></td>
      </tr>
      <tr>
        <td align="right"><strong>PRIMER APELLIDO</strong></td>
        <td colspan="2"><input name="apellido1" type="text" id="apellido1" onKeyPress="return solo_letras(event)" required
           >
          *</td>
      </tr>
      <tr>
        <td align="right"><strong>SEGUNDO APELLIDO</strong></td>
        <td colspan="2"><input name="apellido2" type="text" id="apellido2" onKeyPress="return solo_letras(event)"
         ></td>
      </tr>
      <tr>
        <td align="right"><strong>FECHA DE NACIMIENTO</strong></td>
        <td colspan="2"><input name="fec_nac" type="text" id="fec_nac" required maxlength="0" autocomplete="off"
        onClick="displayCalendar(document.forms[0].fec_nac,'yyyy-mm-dd',this)"
         />
          *</td>
      </tr>
      <tr>
        <td align="right"><strong>ESTADO DE NACIMIENTO</strong></td>
        <td colspan="2"><select name="estado_nac" id="estado_nac" required
           >
			<option value="" selected>SELECCIONE</option>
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
        <td align="right"><strong>CIUDAD DE NACIMIENTO</strong></td>
        <td colspan="2"><input name="ciudad_nac" type="text" id="ciudad_nac" onKeyPress="return solo_letras(event)" required
           >
          *</td>
      </tr>
      <tr>
        <td align="right"><strong>SEXO</strong></td>
        <td colspan="2"><select name="sexo" id="sexo" required
           >
          <option value="" selected>SELECCIONE</option>
          <option value="MASCULINO">MASCULINO</option>
          <option value="FEMENINO">FEMENINO</option>
        </select>
          *</td>
      </tr>
      <tr>
        <td align="right"><strong>ESTADO CIVIL</strong></td>
        <td colspan="2"><select name="est_civil" id="est_civil" required
           >
          <option value="" selected>SELECCIONE</option>
          <option value="SOLTERO(A)">SOLTERO(A)</option>
          <option value="CASADO(A)">CASADO(A)</option>
          <option value="DIVORCIADO(A)">DIVORCIADO(A)</option>
          <option value="VIUDO(A)">VIUDO(A)</option>
          <option value="EN CONCUBINATO">EN CONCUBINATO</option>
          </select>
          *</td>
      </tr>
      <tr>
        <td colspan="3" class="subtitulo">INFORMACION  DE CONTACTO</td>
      </tr>
      <tr>
        <td align="right"><strong>TELEFONO CELULAR</strong></td>
        <td colspan="2"><input name="tel_cel" type="text" id="tel_cel" maxlength="11" onKeyPress="return solo_numeros(event)" required
           />
          *</td>
      </tr>
      <tr>
        <td align="right"><strong>TELEFONO DE HABITACION</strong></td>
        <td colspan="2"><input name="tel_hab" type="text" id="tel_hab" maxlength="11" onKeyPress="return solo_numeros(event)"
           /></td>
      </tr>
      <tr>
        <td align="right"><strong>EMAIL</strong></td>
        <td colspan="2"><input name="email" type="text" id="email"
           /></td>
      </tr>
      <tr>
        <td colspan="3" class="subtitulo">INFORMACION DE HABITACION</td>
      </tr>
      <tr>
        <td align="right"><strong>URBANIZACION</strong></td>
        <td colspan="2"><input name="urb" type="text" id="urb" required
          onBlur=";" onChange=";"/>          
          *</td>
      </tr>
      <tr>
        <td align="right"><strong>SECTOR</strong></td>
        <td colspan="2"><input name="sector" type="text" id="sector" required 
        onBlur=";" onChange=";"/>
          *</td>
      </tr>
      <tr>
        <td align="right"><strong>CALLE</strong></td>
        <td colspan="2"><input name="calle" type="text" id="calle" required
          onBlur=";" onChange=";"/>
          *</td>
      </tr>
      <tr>
        <td align="right"><strong>CASA</strong></td>
        <td colspan="2"><input name="casa" type="text" id="casa" required
          onBlur=";" onChange=";"/>
          *</td>
      </tr>
      <tr>
        <td colspan="3" class="subtitulo">INFORMACION USUARIO</td>
      </tr>
      <tr>
        <td align="right"><strong>CLAVE</strong></td>
        <td width="118"><input name="clave1" type="password" id="clave1" required onKeyUp="check_password(document.forms.formulario.clave1.value)"    
        	 />
        *
		</td>
        <td width="97"><!-- pwd_bar is where the colored strength bar appears -->
          <div id="pwd_bar" style="width: 50px"></div>
<!-- pwd_meter is where the strength word appears, like "weak" -->
                  
          <!-- pwd_log is the section that debug information appears if you set DEBUG=1 above --></td>
      </tr>
      <tr>
        <td align="right"><strong>REPETIR CLAVE</strong></td>
        <td colspan="2"><input name="clave2" type="password" id="clave2" required onKeyUp="check_password(document.forms.formulario.clave1.value)"/>
        *</td>
      </tr>
      <tr>
        <td colspan="3" align="center">
        </td>
        </tr>
      <tr>
        <td align="right"><strong>TIPO </strong></td>
        <td colspan="2"><select name="tipo" id="tipo" required
           >
          <option value="" selected>SELECCIONE</option>
          <option value="ADMINISTRATIVO">ADMINISTRATIVO</option>
          <option value="RRHH">RRHH</option>
          </select>
          *</td>
      </tr>
      <tr>
        <td align="right"><strong>ESTADO </strong></td>
        <td colspan="2"><select name="estado" id="estado"
           >
          <option value="ACTIVO" selected>ACTIVO</option>
          <option value="INACTIVO">INACTIVO</option>
        </select>
          *</td>
      </tr>
      <tr>
        <td align="right"><strong>PREGUNTA </strong></td>
        <td colspan="2"><input name="pregunta" type="text" id="pregunta" required
           />
          *</td>
      </tr>
      <tr>
        <td align="right"><strong>RESPUESTA</strong></td>
        <td colspan="2"><input name="respuesta" type="text" id="respuesta" required
           />
        *</td>
      </tr>
      <tr>
        <td colspan="3" class="subtitulo">OBSERVACIONES</td>
      </tr>
      <tr>
        <td colspan="3" align="center">
          <br>
          <textarea name="observaciones" id="observaciones" cols="60" rows="5"
        onkeydown="ContarCaracteres(this.form.observaciones,this.form.contador,200); "
        onkeyup="ContarCaracteres(this.form.observaciones,this.form.contador,200); "
         >SIN OBSERVACIONES</textarea>
          <br>
          <font color="#999999"> Caracteres restantes
            <input readonly type="text" name="contador" size="3" maxlength="3" value="200" style="border:none; font-family: Arial; font-size: 8pt; color: #999999">
          </font></td>
      </tr>
      <tfoot><tr>
        <td colspan="3" align="center">
          <input name="boton_limpiar" type="reset" id="boton_limpiar" value="LIMPIAR"/>
          &nbsp;
          <input name="registrar" type="submit" id="registrar" value="REGISTRAR"/></td>
      </tr></tfoot>
    </table>
</form>
</td>
</tr>
</table>
</body>
</html>