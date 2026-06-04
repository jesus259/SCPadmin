<html>
<head>
<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

<script type="text/javascript" src="../funciones/funciones.js"></script>
<script>
function valida()
	{
	if(document.getElementById('act').value.length < 2)
		{
		alert("LA ACTIVIDAD DEBE TENER DOS DIGITOS");
		return false;}
	else{
		if(document.getElementById('par').value.length < 3)
			{alert("LA PARTIDA DEBE TENER TRES DIGITOS");
			return false;}
		else
			{
			if(document.getElementById('gen').value.length < 2)
				{alert("LA GENERAL DEBE TENER DOS DIGITOS");
				return false;}
			else
				{
				if(document.getElementById('esp').value.length < 2)
					{alert("LA ESPECIFICA DEBE TENER DOS DIGITOS");
					return false;}
				else
					{
					if(document.getElementById('sub').value.length < 2)
						{alert("LA SUB-ESPECIFICA DEBE TENER DOS DIGITOS");
						return false;}
					else
						{return true;}
					}
				}
			}
		}



	
	if(document.getElementById('gen').length < 2){return false};
	if(document.getElementById('esp').length < 2){return false};
	if(document.getElementById('sub').length < 2){return false};	
	}
</script>
</head>

<body>
  <table width="100%" height="100%">
  <tr>
    <td align="center">
<form action="reg_partida2.php" method="post" name="formulario" id="formulario" onSubmit="return valida()">
    <table width="350" class="tabla_formulario">
      <thead><tr>
        <td align="center">REGISTRAR PARTIDA</td>
      </tr></thead>
      <tr>
        <td align="center"><table>
          <tr>
            <td align="left">&nbsp;</td>
            <td rowspan="2" align="left"><table width="100%"   >
              <tr>
                <td width="20"><strong>ACT</strong></td>
                <td><strong>PAR</strong></td>
                <td width="30"><strong>GEN</strong></td>
                <td width="30"><strong>ESP</strong></td>
                <td width="30"><strong>SUB</strong></td>
                </tr>
              <tr>
                <td><strong>
                  <input name="act" id="act" type="text" maxlength="2" required onKeyPress="return solo_numeros(event)" autocomplete="off" style="text-align:center; width: 30px"/>
                  </strong></td>
                <td><strong>
                  <input name="par" id="par" type="text" maxlength="3" required onKeyPress="return solo_numeros(event)" autocomplete="off" style="text-align:center; width: 30px"/>
                  </strong></td>
                <td><strong>
                  <input name="gen" id="gen" type="text" maxlength="2" required onKeyPress="return solo_numeros(event)" autocomplete="off" style="text-align:center; width: 30px"/>
                  </strong></td>
                <td><strong>
                  <input name="esp" id="esp" type="text" maxlength="2" required onKeyPress="return solo_numeros(event)" autocomplete="off" style="text-align:center; width: 30px"/>
                  </strong></td>
                <td><strong>
                  <input name="sub" id="sub" type="text" maxlength="2" required onKeyPress="return solo_numeros(event)" autocomplete="off" style="text-align:center; width: 30px"/>
                  </strong></td>
                </tr>
              </table></td>
            </tr>
          <tr>
            <td align="left"><strong>CODIGO</strong></td>
            </tr>
          </table></td>
      </tr>
      <tr class="subtitulo">
        <td align="center"><strong>DESCRIPCION</strong></td>
      </tr>
      <tr>
        <td align="center"><br>
          <textarea name="partida" id="partida" cols="45" rows="5" style="resize: none" required    
        onkeydown="ContarCaracteres(this.form.partida,this.form.contador,500);"
        onkeyup="ContarCaracteres(this.form.partida,this.form.contador,500);"></textarea>
          <br>
          <font color="#999999">Caracteres restantes
            <input readonly type="text" name="contador" size="3" maxlength="3" value="500" style="border:none; font-family: Arial; font-size: 8pt; color: #999999">
            </font></td>
      </tr>
      <tfoot><tr>
        <td align="center">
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