<?php
include("estilo_config.php");

//ESTILOS

echo<<<CSS

@media print {
  .no-print {
    display: none !important;
    visibility: hidden !important;
  }
}
/* INICIO ESTILO GENERAL */

* {
font-family: $fuente_tipo;
/* font-family:Tahoma, Geneva, sans-serif; */
}

a {
	font-size: $tamanio2;
	color: $color_negro;
	font-weight:bold;
}

a:link {	color: $color_negro; font-weight:bold; text-decoration: none;}
a:visited {	color: $color_negro; font-weight:bold; text-decoration: none;}
a:hover {	color: $color_negro; font-weight:bold; text-decoration: underline;}
a:active {	color: $color_negro; font-weight:bold; text-decoration: none;}

body
	{
	font-family: $fuente_tipo;
	margin: 0px;
	padding: 5px;
	}

body,th,tr,td,textarea
	{	
	font-size: $tamanio2;
	font-weight: normal;
	}
		
table
	{
	border-spacing: 0px;
	}

.container {
    display: flex; /* Utiliza Flexbox para alinear los divs */
    justify-content: space-between; /* Espacio entre los divs */
    width: 100%; /* Ancho completo del contenedor */
}

.box {
    flex: 1; /* Cada div ocupa el mismo espacio */
    margin: 10px; /* Espacio entre los divs */
    padding: 20px; /* Espacio interno */
    background-color: #8080801c; /* Color de fondo */
    color: black; /* Color del texto */
    text-align: center; /* Centra el texto */
    border-radius: 5px; /* Bordes redondeados */
}
.membrete {
    width:70% ; /* Cada div ocupa el mismo espacio */
    margin: 10px; /* Espacio entre los divs */
    padding: 20px; /* Espacio interno */
    background-color: #8080801c; /* Color de fondo */
    color: black; /* Color del texto */
    text-align: center; /* Centra el texto */
    border-radius: 5px; /* Bordes redondeados */
	font-size: small;
	font-weight: bold;
}
.imagenes{
	width: 30%/* Cada div ocupa el mismo espacio */
    margin: 10px; /* Espacio entre los divs */
    padding: 20px; /* Espacio interno */
    background-color: #8080801c; /* Color de fondo */
    color: black; /* Color del texto */
    text-align: center; /* Centra el texto */
    border-radius: 5px; /* Bordes redondeados */
}
	
table td
	{
	padding: 0px;
	}
	
input[type="text"]{
	font-size: $tamanio2;
	text-transform:uppercase;
	padding: 3px;
	}	
	
input[type="reset"], input[type="submit"], input[type="button"]{
	font-size: $tamanio2;
	text-transform:uppercase;
	padding: 3px;
	}	
	
input, select, text-area,{
	border: 1px solid $color_oscuro;
	}

select{
	font-size: $tamanio2;
	text-transform:uppercase;
	padding: 2px;
	}

/* SCROLL BAR -------------------------------------------------------------------------------------------- */

::-webkit-scrollbar{
	width: 10px;
	background: $color_claro;
	border-color: 1px solid #FFF;
	border-radius: 5px;	
	}

::-webkit-scrollbar-track{
	-webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3);
	background-color: $color_claro;
	border-radius: 5px;
	}

::-webkit-scrollbar-thumb
	{
	background: $color_oscuro;
	border-radius: 5px;
	color: 1px solid #FFF;
	}

/* FIN SCROLL BAR -------------------------------------------------------------------------------------------- */

.contenedor
	{
	width: 600px;
	height: 800px;
	overflow: auto; 
	}

.hr{
	color: $color_oscuro;
	background-color: $color_oscuro;
	height: 2px;
	border: 0px;
	}

.fondo_claro{
	background-color: $color_claro;
	}

.fondo_medio{
	background-color: $color_medio !important;
	}
	
.bordes td{
	border-spacing: 0px;
	padding: 2px;
	border: 1px $color_oscuro solid;
	}
	
.bordes {
	border-collapse: collapse;
	}

.espaciar{
	padding-left: 15px;
	padding-right: 15px;
	padding-top: 10px;
	padding-bottom: 10px;
	}
	
.espaciar_row{
	height: 50px !important;
	}
	
.fecha{
	text-align: center;
	width: 100px;
	}

.monto{ 
	width:110px;
	text-align: right;
	}
		
.oscurecer:hover{
	background-color: $color_medio;
	}
	
.contador{
	border: 0px;
	width: 30px;
	color: #999;
	}

.degrade{
	/* Permalink - use to edit and share this gradient: http://colorzilla.com/gradient-editor/#66b6fc+0,ffffff+100 */
	background: $color_medio; /* Old browsers */
	background: -moz-linear-gradient(top, $color_medio 0%, #ffffff 100%); /* FF3.6+ */
	background: -webkit-gradient(linear, left top, left bottom, color-stop(0%,$color_medio), color-stop(100%,#ffffff)); /* Chrome,Safari4+ */
	background: -webkit-linear-gradient(top, $color_medio 0%,#ffffff 100%); /* Chrome10+,Safari5.1+ */
	background: -o-linear-gradient(top, $color_medio 0%,#ffffff 100%); /* Opera 11.10+ */
	background: -ms-linear-gradient(top, $color_medio 0%,#ffffff 100%); /* IE10+ */
	background: linear-gradient(to bottom, $color_medio 0%,#ffffff 100%); /* W3C */
	filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='$color_medio', endColorstr='#ffffff',GradientType=0 ); /* IE6-9 */
	}

.degrade_oscuro{
	/* Permalink - use to edit and share this gradient: http://colorzilla.com/gradient-editor/#66b6fc+0,ffffff+100 */
	background: $color_oscuro; /* Old browsers */
	background: -moz-linear-gradient(top, $color_oscuro 0%, #ffffff 100%); /* FF3.6+ */
	background: -webkit-gradient(linear, left top, left bottom, color-stop(0%,$color_oscuro), color-stop(100%,#ffffff)); /* Chrome,Safari4+ */
	background: -webkit-linear-gradient(top, $color_oscuro 0%,#ffffff 100%); /* Chrome10+,Safari5.1+ */
	background: -o-linear-gradient(top, $color_oscuro 0%,#ffffff 100%); /* Opera 11.10+ */
	background: -ms-linear-gradient(top, $color_oscuro 0%,#ffffff 100%); /* IE10+ */
	background: linear-gradient(to bottom, $color_oscuro 0%,#ffffff 100%); /* W3C */
	filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='$color_oscuro', endColorstr='#ffffff',GradientType=0 ); /* IE6-9 */
	}

/* INCIO ESTILO TABLA_FORMULARIO -------------------------------------------------------------------------------- */ 
.tabla_formulario{
	border-collapse: collapse;
	border: 1px $color_oscuro solid;
}

.tabla_formulario thead tr{
	height: 27px;
	background-color: $color_oscuro;
}

.tabla_formulario thead td{
	font-size: $tamanio3;
	text-align: center;
	font-weight:bold;
	color: $color_blanco;
}

.tabla_formulario tbody tr{
}

.tabla_formulario tbody td{
	padding: 5px;
}

.subtitulo{
	height: 27px;
	background-color: $color_medio;
	text-align: center;
	font-weight:bold;
	border: 2px solid $color_claro
	color: $color_oscuro;
}

.tabla_formulario tfoot tr{
	height: 27px;
	background-color: $color_medio;
	border: 1px solid $color_oscuro;	
}

.tabla_formulario tfoot td{
}


/* INCIO ESTILO TABLA_FILTRO -------------------------------------------------------------------------------- */ 
.tabla_filtro{
	border-collapse: collapse;
	border: 1px $color_oscuro solid;
}

.tabla_filtro thead tr{
	height: 27px;
	background-color: $color_oscuro;
}

.tabla_filtro thead td{
	font-size: $tamanio3;
	text-align: center;
	font-weight:bold;
	color: $color_blanco;
}

.tabla_filtro tbody tr{
}

.tabla_filtro tbody td{
	height: 25px;
	background-color: $color_claro;
}

.tabla_filtro tfoot tr{
}

.tabla_filtro tfoot td{
}

/* INCIO ESTILO TABLA_LISTA -------------------------------------------------------------------------------- */ 
.tabla_lista{
	border-collapse: collapse;
	border: 1px $color_oscuro solid;	
}

.tabla_lista thead tr{
	height: 25px;
	background-color: $color_medio;
}

.tabla_lista thead td{
	padding: 3px;
	font-size: $tamanio3;
	font-weight: bold;
	text-align: center;
}

.tabla_lista tbody tr{
}

.tabla_lista tbody tr:hover {	
	background-color: $color_claro;
	}

.tabla_lista tbody td{
	border-bottom: 1px $color_medio solid;
	padding: 2px;
}

.tabla_lista tfoot tr{
	height: 20px;
	background-color: $color_claro;
}

.tabla_lista tfoot td{
	font-size: $tamanio2;
	padding-left: 10px;
	padding-right: 2px;
}

/* ESTILOS PARA BORRAR */
	
.borde{
	border-collapse: collapse;
	border: 1px solid $color_oscuro;
	}

.bordes_externos{
	border-collapse: collapse;
	border-left: 1px $color_oscuro solid;
	border-right: 1px $color_oscuro solid;
	}

CSS;

/////////////////////////////////////////////////////////////////////

?>