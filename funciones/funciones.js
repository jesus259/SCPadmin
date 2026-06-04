function fecha_hoy(){
n =  new Date();
y = n.getFullYear(); //Año
m = n.getMonth() + 1; //Mes
d = n.getDate(); //Día
var retorno = d + "/" + m + "/" + y;
return retorno;
}


//FUNCION VALIDAR MONTO----------------------------------------------------------------------------------
function formato_americano(monto){
	monto = monto.replace(/\./g,'');
	monto = monto.replace(/\,/g,'.');
	monto = parseFloat(monto);
	return monto;
}

//FUNCION VALIDAR MONTO----------------------------------------------------------------------------------
function validar_monto(campo, minimo, maximo)
{
	valor = document.getElementById(campo).value;
	
	if((valor<minimo)||(valor>maximo))
		{
		alert("El monto debe estar entre " + minimo + " y " + maximo);
		document.getElementById(campo).focus();
		return false;
		}
	else{
		return true;
		}
}

//FUNCION MINIMO ----------------------------------------------------------------------------------

function longitud(campo, minimo)
{	
	valor = document.getElementById(campo).value;
	
	if(valor.length<minimo)
		{
		alert("El campo " + campo + " debe tener al menos " + minimo + " digitos");
		document.getElementById(campo).focus();
		return false;
		}
	else{
		return true;
		}
}

//FUNCION VALIDAR CEDULA ----------------------------------------------------------------------------------

function val_cedula(valor, campo)
{	
	if(valor.length!==0)
	{
		if(valor>500000 && valor <99999999)
			{document.getElementById(campo).style.backgroundColor = '#CAFFCA'}
		else
			{document.getElementById(campo).style.backgroundColor = '#FCC'}
	}
	else
	{document.getElementById(campo).style.style.backgroundColor = ''}
}

//FUNCION VALIDAR ALFANUMERICO ----------------------------------------------------------------------------------

function val_alfanumerico(valor, campo)
{
	var _alfa = /(^([0-9]|[A-Z]|Á|É|Í|Ó|Ú|Ü|Ñ|[a-z]|á|é|í|ó|ú|ü|ñ|\s|\.|-)+|^)$/
	if(valor.length!==0)
	{
		if(_alfa.test(valor))
			{document.getElementById(campo).style.backgroundColor = '#CAFFCA'}
		else
			{document.getElementById(campo).style.backgroundColor = '#FCC'}
	}
	else
	{document.getElementById(campo).style.backgroundColor = ''}
}

//FUNCION VALIDAR LETRAS ----------------------------------------------------------------------------------

function val_letras(valor, campo)
{
	var _letras = /[A-Z]|Á|É|Í|Ó|Ú|Ü|Ñ|[a-z]|á|é|í|ó|ú|ü|ñ|\s|/
		
	if(valor.length!==0)
	{
		if(_letras.test(valor))
			{document.getElementById(campo).style.backgroundColor = '#CAFFCA'}
		else
			{document.getElementById(campo).style.backgroundColor = '#FCC'}
	}
	else
	{document.getElementById(campo).style.backgroundColor = ''}
}

//FUNCION VALIDAR NUMEROS ----------------------------------------------------------------------------------

function val_numeros(valor, campo)
{	
	if(valor.length!==0)
	{
		if(valor>-1 && valor <9999999999999)
			{document.getElementById(campo).style.backgroundColor = '#CAFFCA'}
		else
			{document.getElementById(campo).style.backgroundColor = '#FCC'}
	}
	else
	{document.getElementById(campo).style.backgroundColor = ''}
}

//FUNCION VALIDAR TELEFONO ----------------------------------------------------------------------------------

function val_telefono(valor, campo)
{
	if(valor.length!==0)
	{
		if(valor>1000000000 && valor <9999999999)
			{document.getElementById(campo).style.backgroundColor = '#CAFFCA'}
		else
			{document.getElementById(campo).style.backgroundColor = '#FCC'}
	}
	else
	{document.getElementById(campo).style.backgroundColor = ''}
}

//FUNCION VALIDAR EMAIL ----------------------------------------------------------------------------------
							      	
function val_email(valor, campo)
{
	var _email = /(^(.+\@.+\..+)|^)$/
	if(valor.length!==0)
	{
		if(_email.test(valor))
			{document.getElementById(campo).style.backgroundColor = '#CAFFCA'}
		else
			{document.getElementById(campo).style.backgroundColor = '#FCC'}
	}
	else
	{document.getElementById(campo).style.backgroundColor = ''}
}

//FUNCION VALIDAR FECHA ----------------------------------------------------------------------------------

function val_fecha(valor, campo)
{	
	if(valor.length!==0)
	{
		if(valor.length!==0)
			{document.getElementById(campo).style.backgroundColor = '#CAFFCA'}
		else
			{document.getElementById(campo).style.backgroundColor = '#FCC'}
	}
	else
	{document.getElementById(campo).style.backgroundColor = '#CAFFCA'}
}

//FUNCION VALIDAR MONTO ----------------------------------------------------------------------------------

function val_monto(valor, campo)
{	
	if(valor.length!==0)
	{
		if(valor>=0 && valor <9999)
			{document.getElementById(campo).style.backgroundColor = '#CAFFCA'}
		else
			{document.getElementById(campo).style.backgroundColor = '#FCC'}
	}
	else
	{document.getElementById(campo).style.backgroundColor = ''}
}

//FUNCION SOLO LETRAS ----------------------------------------------------------------------------------

function solo_letras(e) {
   tecla = e.which || e.keyCode;
   patron =/[A-Z]|Á|É|Í|Ó|Ú|Ü|Ñ|[a-z]|á|é|í|ó|ú|ü|ñ|\s/;
   te = String.fromCharCode(tecla);
   return (patron.test(te) || tecla == 9 || tecla == 8); 
} 

//FUNCION SOLO NUMEROS ----------------------------------------------------------------------------------

function solo_numeros(e) {
    tecla = (document.all) ? e.keyCode : e.which;
    if (tecla==8) return true;
	patron = /[0-9]/; // Solo acepta números
    te = String.fromCharCode(tecla);
    return patron.test(te);
} 


//FUNCION SOLO NUMEROS ----------------------------------------------------------------------------------

function solo_montos(e) {
    tecla = (document.all) ? e.keyCode : e.which;
    if (tecla==8 || tecla==46 || tecla==45) return true;
	patron = /[0-9]/; // Solo acepta números
    te = String.fromCharCode(tecla);
    return patron.test(te);
}

//FUNCION VALIDAR MENU ----------------------------------------------------------------------------------

function val_menu(valor, campo)
{	
	if(valor!=='SELECCIONE')
		{document.getElementById(campo).style.backgroundColor = '#CAFFCA'}
	else
		{document.getElementById(campo).style.backgroundColor = '#FCC'}	
}

//FUNCION CONFIRMAR ----------------------------------------------------------------------------------

function confirmar(frm, pregunta)
{ 
	val_formulario(frm);

	if (confirm(pregunta))
	{ 
    	document.frm.submit() 
	}
//return true;
} 

//INICIO CONTAR CARACTERES ----------------------------------------------------------------------------------

function ContarCaracteres(field, count, max) {
if (field.value.length > max)
field.value = field.value.substring(0, max);
else
count.value = max - field.value.length;
}

//FIN CONTAR CARACTERES ----------------------------------------------------------------------------------

function mayor18(Fecha){
	fecha = new Date(Fecha)
	hoy = new Date()
	ed = parseInt((hoy -fecha)/365/24/60/60/1000)
	if (ed < 18) {
		alert("DEBE TENER MAS DE 18 AÑOS");
		Fecha.focus();
		return false;
	}
	return true;
}

function validar_Email(email) {
    expr = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
    if ( !expr.test(email) )
		{
		alert("La dirección de correo " + email + " es incorrecta.");
		return false;
		}
	else
		{
		return true;
		}
}

function na_alert() {
	alert("Opción no disponible");
}

//*************
//Convierte un campo input tipo 'text' a tipo 'password' (creado para el Keyboard).
//Parametros:
//input: campo input
//*************
function toTypePasswordVK(input){
	var IE = navigator.appName=="Microsoft Internet Explorer";
	if(input.getAttribute('type') == "text"){
		var posicion = navigator.appVersion.toLowerCase().lastIndexOf("msie");
		var version = parseInt(navigator.appVersion.toLowerCase().substring(posicion+5, posicion+7));
		if(IE && version < 10) {
			var clone = input.cloneNode(false);
			clone.setAttribute('type', "password");
			input.parentNode.replaceChild(clone, input);
			clone.focus();
			establerCursorPosicion(clone.value.length, clone);
		}else{
			input.type = "password";
		}
	}
}

//************* 
//	Inserta en el campo input el caracter asociado al evento ocurrido.
//	Parámetros:
//		input: campo input
//		e: evento
//*************
function insertValue(input,e){
	var value = input.value;
	var tecla = (document.all) ? e.keyCode : e.which;
	var val = String.fromCharCode(tecla);
	if(validateAlphanumericSpaces(e)){
		if(value != "" && value != null){
			input.value = value+val;
		}else{
			input.value = val;
		}
	}
}

//*************
//Situa el cursor en la posicion indicada dentro del campo.
//Parametros:
//input: campo input
//e: evento
//*************
function establerCursorPosicion(pos, elemento){ 
	if(typeof document.selection != 'undefined' && document.selection){        //método IE
		var tex=elemento.value;
		elemento.value='';
		elemento.focus();
		var str = document.selection.createRange();
		elemento.value=tex;
		str.move("character", pos);
		str.moveEnd("character", 0);
		str.select();
	}
	else if(typeof elemento.selectionStart != 'undefined'){                    //método estándar
		elemento.setSelectionRange(pos,pos);                        
	}
}

function closeWin() { window.top.close(); }

// ************* 
// Abre un PopUp modal tomando como orgien un URL dado.
// Parámetros:
//   width: ancho de la ventana
//   height: Alto de la ventana
//   sURL: URL completo
// *************
function openModalPopUpFromURL(width, height, sURL){
	var IE = navigator.appName=="Microsoft Internet Explorer";
	var NS = navigator.appName=="Netscape";
	var bVer = parseInt(navigator.appVersion);
	var left, top, params='';

	if (bVer >= 4) {
		left = ( (screen.width-width) >>1 );
		top = ( (screen.height-height) >>1 );
	} else {
		left = ( (800-width) >>1 );
		top = ( (600-height) >>1 );
	}

	if(IE)height+=45;

	if (IE) params += ";dialogTop:" + top + ";dialogLeft:" + left;
	else if (NS) params += ",screenX=" + left + ",screenY=" + top;

	if (IE) window.showModalDialog(sURL, window, 'toolbar:no;scroll:no;resizable:no;dialogWidth:' + width + 'px;dialogHeight:' +height +'px'+params);
	else window.open(sURL, '_blank', 'toolbar=no,scrollbars=auto,resizable=no,modal=yes,width=' + width + ',height=' + height + params);
}

//************* 
//Remplaza todas las ocurrencias de un caracter en un string
//Parámetros:
//text: cadena en la cual se buscara los valores a reemplazar
//busca: valor a reemplazar
//reemplaza: nuevo valor
//*************
function replaceAll( text, busca, reemplaza ){
	while (text.toString().indexOf(busca) != -1){
		text = text.toString().replace(busca,reemplaza);
	}
	return text;
}

function FormatoCI(n) {
	n = String(n);
	var RgX = /^(.*\s)?([-+\u00A3\u20AC]?\d+)(\d{3}\b)/;
	return n == (n = n.replace(RgX, "$1$2.$3")) ? n : FormatoCI(n);
}

function AmountFormatter(arg) {
	var campo = document.getElementById(arg);
	var amount = campo.value;
	var entero;
	var decimal;

	amount = replaceAll(amount, '.', '');
	amount = replaceAll(amount, ',', '');

	if(amount.length > 2) {
		entero = FormatoCI(parseFloat(amount.substring(0, amount.length-2)));
		decimal =  eval(amount.substring(amount.length-2, amount.length));

		if(decimal < 10) {
			decimal = "0" + decimal;
		}

		campo.value = entero + "," + decimal;
	}

	else {
		if(amount.length<2) {
			amount = "0" + amount;
		}

		if(amount==="0") {
             amount = "00";
        }

		campo.value =  "0,"+ amount;
	}
}


//************** OTRAS FUNCIONES *******************//

//************** Funcion para permitir que se ingresen solo numeros y comas *******************//
//*********************************************************************************************//
function acceptNumAndComma(event) {
	// NOTA: Backspace = 8, Enter = 13, '0' = 48, '9' = 57 , ',' = 44
	event = event || window.event;
	return (event.keyCode <= 13 || (event.keyCode >= 48 && event.keyCode <= 57) || event.keyCode==44);
}

//************** Funcion para permitir que se ingresen solo numeros y punto *******************//
//*********************************************************************************************//
function acceptNumAndDot(event) {
	// NOTA: Backspace = 8, Enter = 13, '0' = 48, '9' = 57 , '.' = 44
	event = event || window.event;
	return (event.keyCode <= 13 || (event.keyCode >= 48 && event.keyCode <= 57) || event.keyCode==46);
}

//****************** Funcion para permitir que se ingresen solo numeros ***********************//
//*********************************************************************************************//
function acceptOnlyNum(event) {
	//NOTA: Backspace = 8, Enter = 13, '0' = 48, '9' = 57
	event = event || window.event;
	return (event.keyCode <= 13 || (event.keyCode >= 48 && event.keyCode <= 57));
}

/********************************Funcion que solo permite ingresar letras y espacios en blanco***************/
/************************************************************************************************************/
function justAllowLettersAndBlanks(e){
    key = e.keyCode || e.which;
    tecla = String.fromCharCode(key).toLowerCase();
    letras = " abcdefghijklmnñopqrstuvwxyz";
    especiales = "8-37-39-46";

    tecla_especial = false
    for(var i in especiales){
         if(key == especiales[i]){
             tecla_especial = true;
             break;
         }
     }

     if(letras.indexOf(tecla)==-1 && !tecla_especial){
         return false;
     }
}

/********************************Funcion que solo permite ingresar letras, numeros y espacios en blanco******/
/************************************************************************************************************/
function justAllowLettersNumsAndBlanks(e){
    key = e.keyCode || e.which;
    tecla = String.fromCharCode(key).toLowerCase();
    letras = " abcdefghijklmnñopqrstuvwxyz0123456789";
    especiales = "8-37-39-46";

    tecla_especial = false
    for(var i in especiales){
         if(key == especiales[i]){
             tecla_especial = true;
             break;
         }
     }

     if(letras.indexOf(tecla)==-1 && !tecla_especial){
         return false;
     }
}