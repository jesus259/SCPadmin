<?php
header('content-type:text/css');
if(!isset($_SESSION)){session_start();}
$bd_base = $_SESSION['bd_base'];

//TIPOGRAFIA

$fuente_tipo = $_SESSION[$bd_base.'_fuente_tipo'];
$fuente_tamanio = $_SESSION[$bd_base.'_fuente_tamanio'];

if(empty($fuente_tipo)){$fuente_tipo="Tahoma";};
if(empty($fuente_tamanio)){$fuente_tamanio=10;};

$tamanio1 = $fuente_tamanio.'px';
$tamanio2 = ($fuente_tamanio+1).'px';	
$tamanio3 = ($fuente_tamanio+2).'px';
$tamanio4 = ($fuente_tamanio+3).'px';
$tamanio5 = ($fuente_tamanio+4).'px';

//COLORES

$color_claro = $_SESSION[$bd_base.'_color_claro'];
$color_medio = $_SESSION[$bd_base.'_color_medio'];
$color_oscuro = $_SESSION[$bd_base.'_color_oscuro'];

if(empty($color_claro)){$color_claro="#e0e0e0";};
if(empty($color_medio)){$color_medio="#c0c0c0";};
if(empty($color_oscuro)){$color_oscuro="#1f1f1f";};

$color_blanco = '#FFF';
$color_negro = '#000';

?>