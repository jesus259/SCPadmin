<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<script type="text/javascript" src="../funciones/funciones.js"></script>

<script>
function redondear(valor){
valor = parseFloat(valor);
valor = parseFloat(valor).toFixed(2);
//valor = Math.round(valor*100)/100;
return valor;
}

function formato_americano(monto){
monto = monto.replace(/\./g,'');
monto = monto.replace(/\,/g,'.');
monto = parseFloat(monto);
return monto;
}

function calcularo(){
	var base = formato_americano(document.getElementById('base').value);
	var por_iva = formato_americano(document.getElementById('por_iva').value); 
	var exento = formato_americano(document.getElementById('exento').value)
	
	//BASE2
	document.getElementById('base2').value = document.getElementById('base').value;
	AmountFormatter('base2');
	
	//EXENTO2
	document.getElementById('exento2').value = document.getElementById('exento').value;
	AmountFormatter('exento2');
	
	//IVA
	var iva = redondear((base-exento)*(por_iva/100));
	document.getElementById('iva').value = iva;
	AmountFormatter('iva');
	
	//SUBTOTAL
	var subtotal = redondear(parseFloat(base) + parseFloat(exento) + parseFloat(iva));
	document.getElementById('subtotal').value = subtotal;
	AmountFormatter('subtotal');
	
	//RETENCION IVA
	var por_ret_iva = formato_americano(document.getElementById('por_ret_iva').value);
	var ret_iva = redondear(iva*(por_ret_iva/100));
	document.getElementById('ret_iva').value = ret_iva;
	AmountFormatter('ret_iva')

	//RETENCION ISLR
	var por_ret_islr = formato_americano(document.getElementById('por_ret_islr').value);
	var ret_islr = redondear((base)*(por_ret_islr/100));
	document.getElementById('ret_islr').value = ret_islr;
	AmountFormatter('ret_islr');

	//RETENCION EST FIS
	var por_ret_est = formato_americano(document.getElementById('por_ret_est').value);
	var ret_est = redondear((base)*(por_ret_est/100));
	document.getElementById('ret_est').value = ret_est;
	AmountFormatter('ret_est');
	
	//TOTAL RETENCIONES
	var total_ret = redondear(parseFloat(ret_iva) + parseFloat(ret_islr) + parseFloat(ret_est));
	document.getElementById('total_ret').value = total_ret;
	AmountFormatter('total_ret');
	
	//TOTAL
	var total = redondear(parseFloat(subtotal) - parseFloat(total_ret));
	document.getElementById('total').value = total;
	AmountFormatter('total');
	}

function otros(){
	/*
	
	
	//TOTAL DE FACTURA
	var total_factura = redondear(parseFloat(base) + parseFloat(iva));
	document.getElementById('total_factura').value = total_factura; 
	
	//TOTAL DE RETENCIONES
	var total_ret = redondear(parseFloat(ret_iva) + parseFloat(ret_islr) + parseFloat(ret_est));
	document.getElementById('total_ret').value = total_ret; 
	
	//TOTAL DE ORDEN DE PAGO
	var total = redondear(parseFloat(total_factura) - parseFloat(total_ret));
	document.getElementById('total').value = total; 
	
	
	/*
	AmountFormatter('total_factura');
	AmountFormatter('ret_iva');
	AmountFormatter('ret_islr');
	AmountFormatter('ret_est');
	AmountFormatter('total_ret');
	AmountFormatter('total');
	
	iva = parseFloat(iva).toFixed(2);
	iva = new Intl.NumberFormat("es-ES").format(iva);
*/
	}

</script>

</head>

<body>
<table width="100%" height="100%">
  <tr>
    <td width="86%" align="center">
        <table width="650" border="0">
          <tr>
            <td colspan="3" align="center"><h1>CALCULADORA DE IMPUESTOS</h1></td>
          </tr>
          <tr>
            <td colspan="3" align="center">&nbsp;</td>
          </tr>
          <tr>
            <td width="293" align="center">
            
            <table width="300" class="tabla_formulario">
              <thead>             
              <tr>
                <td colspan="2" align="center"><strong>CONFIGURACION</strong></td>
              </tr>
               </thead>
              <tr>
                <td colspan="2" align="right">&nbsp;</td>
              </tr>
              <tr>
                <td width="25%" align="right"><strong>BASE</strong></td>
                <td width="25%" align="left"><strong>
                  <input name="base" type="text" id="base" class="monto" maxlength="20" required autocomplete="off" placeholder="0,00"
          onKeyPress="return solo_numeros(event)" onKeyUp="AmountFormatter(this.id)">
                </strong></td>
              </tr>
              <tr>
                <td align="right"><strong>EXENTO</strong></td>
                <td align="left"><strong>
                  <input name="exento" type="text" id="exento" class="monto" maxlength="20" required autocomplete="off" placeholder="0,00"
        onKeyPress="return solo_numeros(event)" onKeyUp="AmountFormatter(this.id)" value="0,00">
                </strong></td>
              </tr>
              <tr>
                <td align="right"><strong>PORCENTAJE IVA </strong></td>
                <td align="left"><strong>
                  <select name="por_iva" id="por_iva" required>
                    <option value="0" selected>NO CALCULAR</option>
                    <option value="16">16%</option>
                  </select>
                </strong></td>
              </tr>
              <tr>
                <td align="right">&nbsp;</td>
                <td align="left">&nbsp;</td>
              </tr>
              <tr>
                <td align="right"><strong>RET IVA </strong></td>
                <td align="left"><strong>
                  <select name="por_ret_iva" id="por_ret_iva" required>
                    <option value="0" selected>NO CALCULAR</option>
                    <option value="75">75%</option>
                  </select>
                </strong></td>
              </tr>
              <tr>
                <td align="right"><strong>RET ISLR </strong></td>
                <td align="left"><strong>
                  <select name="por_ret_islr" id="por_ret_islr" required >
                    <option value="0" selected>NO CALCULAR</option>
                    <option value="2">JURIDICO (2%)</option>
                    <option value="3">NATURAL (3%)</option>
                  </select>
                </strong></td>
              </tr>
              <tr>
                <td align="right"><strong>RET EST. FIS. </strong></td>
                <td align="left"><select name="por_ret_est" id="por_ret_est" required>
                  <option value="0" selected>NO CALCULAR</option>
                  <option value="1">1%</option>
                </select></td>
              </tr>
              <tr>
                <td align="right">&nbsp;</td>
                <td align="right">&nbsp;</td>
              </tr>
              <tr>
                <td height="55" colspan="2" align="center" bgcolor="#CCCCCC"><input name="calcular" type="button" id="calcular" value="CALCULAR" onClick="calcularo()"></td>
              </tr>
              <tfoot>
              </tfoot>
            </table></td>
            <td width="10">&nbsp;</td>
            <td width="283" align="center"><table width="300" class="tabla_formulario">
              <thead>              
              <tr>
                <td colspan="2" align="center"><strong>CALCULOS</strong></td>
              </tr></thead>
              <tr>
                <td colspan="2" align="right" height="10px"></td>
              </tr>
              <tr>
                <td align="right"><strong>BASE</strong></td>
                <td align="left"><strong>
                  <input name="base2" type="text" id="base2" class="monto" maxlength="20"  placeholder="0,00" readonly>
                </strong></td>
              </tr>
              <tr>
                <td align="right"><strong>EXENTO</strong></td>
                <td align="left"><strong>
                  <input name="exento2" type="text" id="exento2" class="monto" maxlength="20"  placeholder="0,00" readonly>
                </strong></td>
              </tr>
              <tr>
                <td align="right"><strong>IVA</strong></td>
                <td align="left"><strong>
                  <input name="iva" type="text" id="iva" class="monto" maxlength="20"  placeholder="0,00" readonly>
                </strong></td>
              </tr>
              <tr>
                <td align="right"><strong>SUB-TOTAL</strong></td>
                <td align="left"><strong>
                  <input name="subtotal" type="text" id="subtotal" class="monto" maxlength="20"  placeholder="0,00" readonly style="color:#093">
                </strong></td>
              </tr>
              <tr>
                <td align="right"><strong>RET IVA </strong></td>
                <td align="left"><strong>
                  <input name="ret_iva" type="text" id="ret_iva" class="monto" maxlength="20"  placeholder="0,00" readonly style="color:#C00">
                </strong></td>
              </tr>
              <tr>
                <td align="right"><strong>RET ISLR </strong></td>
                <td align="left"><strong>
                  <input name="ret_islr" type="text" id="ret_islr" class="monto" maxlength="20"  placeholder="0,00" readonly style="color:#C00">
                </strong></td>
              </tr>
              <tr>
                <td align="right"><strong>RET EST. FIS. </strong></td>
                <td align="left"><strong>
                  <input name="ret_est" type="text" id="ret_est" class="monto" maxlength="20"  placeholder="0,00" readonly style="color:#C00">
                </strong></td>
              </tr>
              <tr>
                <td align="right"><strong>RETENCIONES</strong></td>
                <td align="left"><strong>
                  <input name="total_ret" type="text" id="total_ret" class="monto" maxlength="20"  placeholder="0,00" readonly style="color:#C00">
                </strong></td>
              </tr>
              <tr>
                <td width="25%" align="right"><strong>TOTAL</strong></td>
                <td width="25%" align="left"><strong>
                  <input name="total" type="text" id="total" class="monto" maxlength="20"  placeholder="0,00" readonly style="color:#093">
                </strong></td>
              </tr>
              <tr>
                <td colspan="2" align="center" height="10px"></td>
              </tr>
              <tfoot>
              </tfoot>
            </table></td>
          </tr>
        </table>
</td>
  </tr>
</table>
</body>
</html>