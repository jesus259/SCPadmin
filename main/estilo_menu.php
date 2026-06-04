<?php
include("estilo_config.php");

echo <<<MENUCSS

@charset 'UTF-8';

/* Base Styles */
#cssmenu,
#cssmenu ul,
#cssmenu li,
#cssmenu a {
  font-family: $fuente_tipo, serif;
  font-size: $tamanio2;
  line-height: 1;  
  font-weight: normal;
  text-decoration: none;
  margin: 0;
  padding: 0;
  border: 0;
  list-style: none;  
  position: relative;
}
#cssmenu a {
  line-height: 1.3;
  padding-top: 6px;
  padding-bottom: 6px;
  padding-left: 8px;
}
#cssmenu {
  width: 170px;
  margin-top: 0px;
  position: static;

}
#cssmenu > ul > li {
  cursor: pointer;
  background: $color_oscuro;
  border-bottom: 1px solid $color_blanco;
}
#cssmenu > ul > li:last-child {
  border-bottom: 1px solid $color_claro;
}
#cssmenu > ul > li > a {
  font-size: $tamanio3;
  display: block;
  color: $color_blanco;
  text-shadow: 0;
  //background: $color_oscuro;  
}

#cssmenu > ul > li > a > img {
width:30px; /* 16px */
margin-top: 0px;  /* -4px */
padding-right: 7px; /* 7px */
vertical-align: middle; 
}

#cssmenu > ul > li > a:hover {
  text-decoration: none;
  font-weight: bold;
}
#cssmenu > ul > li.active {
  border-bottom: none;
}
#cssmenu > ul > li.active > a {
  background: $color_medio;
  font-weight: bold;
  color: $color_negro;
  //text-shadow: 0 1px 1px $color_medio;
}
#cssmenu > ul > li.has-sub > a:after {
  content: '';
  position: absolute;
  top: 10px;
  right: 10px;
  border: 5px solid transparent;
  border-left: 5px solid $color_blanco;
}
#cssmenu > ul > li.has-sub.active > a:after {
  right: 14px;
  top: 12px;
  border: 5px solid transparent;
  border-top: 5px solid $color_negro;
}

/* ESTILO SUB-MENU --------------------------------------------------------------------------- */

#cssmenu ul ul {
  padding: 0;
  display: none;
}

#cssmenu ul ul a {
  background: $color_claro;
  display: block;
  color: $color_oscuro;
}

#cssmenu ul ul li a img{
width:16px; /* 16px */
margin-top: -4px;  /* -4px */
padding-right: 7px; /* 7px */
vertical-align: middle; 
}

#cssmenu ul ul li {
  border-bottom: 1px solid $color_medio;
}
#cssmenu ul ul li.odd a {
  background: $color_claro;
}

#cssmenu ul ul li a:hover {
  font-weight: bold;
}

#cssmenu ul ul li:last-child {
  border: none;
}

.icono2 {
width:30px; /* 16px */
margin-top: 0px;  /* -4px */
padding-right: 7px; /* 7px */
vertical-align: middle; 
}

MENUCSS;
?>