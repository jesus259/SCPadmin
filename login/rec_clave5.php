<?php
include("../main/conexion.php");
include("../funciones/funciones.php");

$cedula_usu = $_REQUEST['cedula_usu'];
$sql = "SELECT * FROM usuarios WHERE cedula_usu = $cedula_usu";
$res = mysqli_query($conf,$sql);
$row = mysqli_fetch_array($res);	

?>

<html>
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<link href="../main/estilo.php" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="../funciones/funciones.js"></script>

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
    <td>
    <form name="formulario" action="rec_clave6.php" method='POST'
    onSubmit="return (valida() && confirm("Esta seguro que todos los datos suministrados son correctos?"))">
    <table width="500" align="center" class="tabla_formulario">
        <thead><tr>
            <td colspan="3" align="center"><strong><?php echo datos($cedula_usu,'cedula').", ".datos($cedula_usu,'nombre'); ?></strong></td>
        </tr></thead>
        <tr>
            <td colspan="3">&nbsp;</td>
        </tr>
        <tr>
            <td width='236' align='right'><strong>USUARIO</strong></td>
            <td colspan="2"><input name='cedula_usu' type='text' id='cedula_usu' readonly
             value="<?php echo $row['cedula_usu'] ?>"/></td>
        </tr>
        <tr>
            <td align='right'><strong>CLAVE NUEVA</strong></td>
            <td width="97"><input name='clave1' type='password' id='clave1' required onKeyUp="check_password(document.forms.formulario.clave1.value)"/>
            </td>
            <td width="155"><div id="pwd_bar" style="width: 50px"></div><span id="pwd_meter"></span>  
          <!-- pwd_meter is where the strength word appears, like "weak" -->                      
          <!-- pwd_log is the section that debug information appears if you set DEBUG=1 above --></td>
        </tr>
        <tr>
            <td align='right'><strong>REPITA NUEVA CLAVE</strong></td>
            <td colspan="2"><input name='clave2' type='password' id='clave2' required/>
            </td>
        </tr>
        <tr>
            <td align='right'><strong>PREGUNTA SECRETA</strong></td>
            <td colspan="2"><input name='pregunta' type='text' id='pregunta' required
            onBlur='javascript:this.value=this.value.toUpperCase()' value="<?php echo $row['pregunta'] ?>" />
            </td>
        </tr>
        <tr>
            <td align='right'><strong>RESPUESTA</strong></td>
            <td colspan="2"><input name='respuesta' type='text' id='respuesta' required
            onBlur='javascript:this.value=this.value.toUpperCase()' value="<?php echo $row['respuesta'] ?>"/>
            </td>
        <tr>
            <td colspan='3'>&nbsp;</td>
        </tr>
        <tfoot><tr><td colspan="3" align="center">
          <input type="button" name="volver" id="volver"  value="VOLVER"
        onClick="window.location='rec_clave1.php'">
          <input name='enviar' type='submit'  id='enviar' value='ENVIAR'/></td>
        </tr></tfoot>
        </table>
    </form>
   </td>
  </tr>
</table>
</body>
</html>