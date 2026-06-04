<?php
header('content-type:text/css');

//TIPOGRAFIA

$fuente_tipo = 'Tahoma';
$fuente_tamanio=10;
$tamanio1 = $fuente_tamanio.'px';
$tamanio2 = ($fuente_tamanio+1).'px';	
$tamanio3 = ($fuente_tamanio+2).'px';
$tamanio4 = ($fuente_tamanio+3).'px';
$tamanio5 = ($fuente_tamanio+4).'px';

//COLORES

$color_claro = $color_claro="#e0e0e0";
$color_medio = $color_medio="#c0c0c0";
$color_oscuro = $color_oscuro="#1f1f1f";

$color_blanco = '#FFF';
$color_negro = '#000';

//ESTILOS

echo<<<CSS

*	{
	font-family: $fuente_tipo;	
	font-size: $tamanio2;
	}

table
	{
	border-spacing: 0px;
	border-collapse: collapse;
	}
		
hr	{
	color: $color_negro;
	background-color: $color_oscuro;
	height: 1px;
	border: 0px;
	}
	
.titulo {
		border: 1px $color_negro solid;
		background-color: $color_medio;
		font-size: $tamanio5;
		font-weight: bold;
		}
		
.subtitulo {
		border: 1px $color_negro solid;
		padding: 5px;
		}	

/* TABLA CABEZAL  ------------------------------------------------------------------------ */

.tabla_cabezal{

}

/* TABLA LISTA ------------------------------------------------------------------------ */

.tabla_lista{
	border: 1px solid #000;
}

.tabla_lista thead tr{
	height: 25px;
	background-color: $color_medio;
	}

.tabla_lista thead td{
	font-size: $tamanio3;
	font-weight: bold;
	text-align: center;
	}

.tabla_lista tbody tr{
	height: 20px;
	}

.tabla_lista tbody tr:hover {	
	background-color: $color_claro;
	}

.tabla_lista tbody td{
	border-bottom: 1px $color_medio solid;
	padding: 2px;
	padding-left: 5px;
	padding-right: 5px;
	}

.tabla_lista tfoot tr{
	background-color: $color_claro;
	}

.tabla_lista tfoot td{
	font-weight: bold;
	padding: 4px;
	}
	
/* TABLA FIRMA ------------------------------------------------------------------------ */

.tabla_firma td{
	border: 1px $color_negro solid; 
	padding: 5px;
	}
	

CSS;

/////////////////////////////////////////////////////////////////////

?>