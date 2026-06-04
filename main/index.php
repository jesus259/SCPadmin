<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
?>

<html>
<head>
<title>SCP Kune v1.0</title>
<link type="image/ico" rel="icon">

<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<link href="../main/estilo.php" rel="stylesheet" type="text/css">

<script src="../funciones/jquery-1.7.1.min.js" type="text/javascript"></script> <!-- carga jQuery -->

<script src="../funciones/menu_jquery.js" type="text/javascript" ></script>
<link href="estilo_menu.php" rel="stylesheet" type="text/css">
<!-- Fin Menu JQuery -->

<script type="text/javascript">

$(document).ready(function() {
	
    $("body").css("display", "none");
    $("body").fadeIn(500);
    $("a.transition").click(function(event){
        event.preventDefault();
        linkLocation = this.href;
        $("body").fadeOut(500, redirectPage);
    });		
    
	function redirectPage() {
        window.location = linkLocation;
    }
});

function maximizar(){
	var url = document.getElementById('marco').contentWindow.location.href;
	window.open(url);
	}

</script>
</head>

<body style="padding: 0px;">
<table width="100%" height="100%">
  <tr>
    <td height="90px" style="background-color: #FFF" align="center"><img src="../images/logo_syntec.jpg" height="55" /></td>
    <td height="90px" colspan="3" style="background-color: <?php echo $_SESSION[$bd_base.'_color_oscuro'] ?>"><?php include("cabezal.php"); ?></td>
  </tr>
  <tr>
  
  <!-- INICIO MENU NAVEGACION -->

    <td width="5%" valign="top" class="degrade">
	<div id="cssmenu">
		<ul>
         <!--------------------------------------------------------------->   
         <li class="last"><a href="inicio.php" target="marco"><img src="../images/iconos/ico_inicio1.png" class="icono"><span>Inicio</span></a></li>
         <!---------------------------------------------------------------> 
         <?php
		 if($_SESSION[$bd_base.'_tipo']=='ADMINISTRATIVO' OR $_SESSION[$bd_base.'_jerarquia']=='0')
			{  
        ?>
        <li class="has-sub"><a><img src="../images/iconos/ico_presupuesto.png" class="icono"><span>Presupuesto</span></a>
    	  <ul style="display: none;">
            <li class="even">
            <a href="../mod_movimientos/lis_movimientos.php" target="marco">
            <img src="../images/iconos/ico_historico.png" class="icono"><span>Historico</span></a></li>
            <li class="even">
            <a href="../mod_movimientos/reg_movimiento1.php" target="marco">
            <img src="../images/iconos/ico_nuevo_doc.png" class="icono"><span>Registrar Movimiento</span></a></li>
            <li class="even">
            <a href="../mod_movimientos/gen_reporte1.php" target="marco">
            <img src="../images/iconos/ico_txt.png" class="icono"><span>Generar Reporte</span></a></li>
            <li class="even">
            <a href="../mod_partidas/balance.php"target="marco">
            <img src="../images/iconos/ico_presupuesto2.png" class="icono"><span>Balance</span></a></li>
            <li class="even">
            <a href="../mod_partidas/balance_impresion1.php" target="marco">
            <img src="../images/iconos/ico_presupuesto2.png" class="icono"><span>Balance Impresión</span></a></li>
            <li class="even">
            <a href="../mod_partidas/retenciones.php" target="marco">
            <img src="../images/iconos/ico_presupuesto2.png" class="icono"><span>Retenciones</span></a></li>
            <!--
            <li class="even">
            <a href="../mod_partidas/resumen_par.php"target="marco">
            <img src="../images/iconos/ico_presupuesto2.png" class="icono"><span>Resumen Partidas</span></a></li>
            -->
          </ul>
        </li>
        <?php
		 }
		 ?>
        <!--------------------------------------------------------------->
        <?php
		 if($_SESSION[$bd_base.'_tipo']=='ADMINISTRATIVO' OR $_SESSION[$bd_base.'_jerarquia']=='0')
			{
        ?>
        <li class="has-sub"><a><img src="../images/iconos/ico_finanzas.png" class="icono"><span>Finanzas</span></a>
          <ul style="display: none;">
        	<li class="even">
            <a href="../mod_bancos/bancos.php" target="marco">
            <img src="../images/iconos/ico_disponible.png" class="icono"><span>Bancos</span></a></li>
            <li class="even">
            <a href="../mod_bancos/disponibilidad.php" target="marco">
            <img src="../images/iconos/ico_presupuesto2.png" class="icono"><span>Disponibilidad</span></a></li>
            <li class="even">
            <a href="../mod_pagos/lis_pagos.php" target="marco">
            <img src="../images/iconos/ico_pagos.png" class="icono"><span>Lista de pagos</span></a></li>
            <li class="even">
           	<a href="../mod_pagos/gen_libro_diario1.php" target="marco">
            <img src="../images/iconos/ico_presupuesto.png" class="icono"><span>Libro Diario</span></a></li>
            <li class="even">
           	<a href="../mod_pagos/gen_conciliacion1.php" target="marco">
            <img src="../images/iconos/ico_presupuesto2.png" class="icono"><span>Conciliación</span></a></li>
          </ul>
        </li>
        <?php
            }
          ?>

<!---------------------------------------------------------------------------------------------------------------------------->
        <?php
            if($_SESSION[$bd_base.'_tipo']=='ADMINISTRATIVO' OR $_SESSION[$bd_base.'_jerarquia']=='0')
              {	
        ?>
        <li class="has-sub"><a><img src="../images/iconos/ico_nuevo_mov.png" class="icono"><span>Compras / Serv</span></a>
          <ul style="display: none;">
            <li class="even">
            <a href="../mod_requisiciones/reg_req1.php?tipo_req=SERVICIO" target="marco">
            <img src="../images/iconos/ico_nuevo_doc.png" class="icono"><span>Req. de Servicio</span></a></li>
            <li class="even">
            <a href="../mod_requisiciones/reg_req1.php?tipo_req=MATERIAL" target="marco">
            <img src="../images/iconos/ico_nuevo_doc.png" class="icono"><span>Req. de Material</span></a></li>
            <li class="even">
            <a href="../mod_requisiciones/lis_req.php" target="marco">
            <img src="../images/iconos/ico_nuevo_doc.png" class="icono"><span>Listado de Req.</span></a></li>
       		<li class="even">
            <a href="../mod_ordenes/lis_ordenes.php" target="marco">
            <img src="../images/iconos/ico_nuevo_doc.png" class="icono"><span>Listado de Ordenes</span></a></li>
          </ul>
        </li>
          <?php
          }
          ?>
          <!---------------------------------------------------------------------------------------------------------------------------->
          <?php
          if($_SESSION[$bd_base.'_tipo']=='ADMIN' OR $_SESSION[$bd_base.'_tipo']=='ADMINISTRATIVO' OR $_SESSION[$bd_base.'_jerarquia']=='0')
            {	
          ?>
        <li class="has-sub"><a><img src="../images/iconos/ico_impuestos.png" class="icono"><span>Impuestos</span></a>
          <ul style="display: none;">
       		<li class="even">
            <a href="../mod_retenciones/lis_retencion_iva.php" target="marco">
            <img src="../images/iconos/ico_iva.png" class="icono"><span>IVA</span></a></li>
            <li class="even">
            <a href="../mod_retenciones/lis_retencion_islr.php" target="marco">
            <img src="../images/iconos/ico_islr.png" class="icono"><span>ISLR</span></a></li>
            <li class="even">
            <a href="../mod_retenciones/lis_retencion_est_fis.php" target="marco">
            <img src="../images/iconos/ico_impuestos.png" class="icono"><span>Estampillas Fiscales</span></a></li>
			<li class="even">
            <a href="../mod_retenciones/lis_retencion_imp_mun.php" target="marco">
            <img src="../images/iconos/ico_impuestos.png" class="icono"><span>Impuestos Municipales</span></a></li>
          </ul>
        </li>
        <?php
          }
          ?>
        <!---------------------------------------------------------------------------------------------------------------------------->      
        <?php
          if($_SESSION[$bd_base.'_tipo']=='ADMINISTRATIVO' OR $_SESSION[$bd_base.'_tipo']=='RRHH' OR $_SESSION[$bd_base.'_jerarquia']=='0')
            {
            echo "<li class=\"has-sub\"><a><img src='../images/nomina.jpg' class='icono'><span>Nomina</span></a>";
            echo "<ul style=\"display: none;\">";
            echo "<li class=\"even\"><a href=\"../mod_empleados/lis_emp.php\" target=\"marco\"><span>Listado de Empleados</span></a></li>";
            echo "<li class=\"even\"><a href=\"../mod_nomina/Gnomina.php\" target=\"marco\"><span>Generar Nomina</span></a></li>";
            echo "<li class=\"even\"><a href=\"../mod_nomina/Cesta.php\" target=\"marco\"><span>G. Cesta Ticket</span></a></li>";
            echo "<li class=\"even\"><a href=\"../mod_nomina/conf_pago.php\" target=\"marco\"><span>Configuraciones de Pago</span></a></li>";
            echo "<li class=\"even\"><a href=\"../mod_nomina/pagosext1.php\" target=\"marco\"><span>G. txt Pagos EXT.</span></a></li>";
            //echo "<li class=\"even\"><a href=\"../mod_bd/.php\" target=\"marco\"><span>Fideicomisos</span></a></li>";
            echo "<li class=\"even\"><a href=\"../mod_nomina/adicionales.php\" target=\"marco\"><span>Adicionales</span></a></li>";
            echo "<li class=\"even\"><a href=\"../mod_nomina/vacaciones.php\" target=\"marco\"><span>Vacaciones</span></a></li>";
              if($_SESSION[$bd_base.'_tipo']=='ADMINISTRATIVO' OR $_SESSION[$bd_base.'_jerarquia']=='0')
              {
                echo "<li class=\"even\"><a href=\"../mod_nomina/ejecutarN.php\" target=\"marco\"><span>Ejecutar Nomina</span></a></li>";
              }
            echo "</ul>";
            }
          ?>
        <!---------------------------------------------------------------------------------------------------------------------------->      
        <?php
          if($_SESSION[$bd_base.'_tipo']=='ADMINISTRATIVO' OR $_SESSION[$bd_base.'_jerarquia']=='0')
            {
          ?>
          <li class="has-sub"><a><img src="../images/iconos/ico_auxiliares.png" class="icono"><span>Auxiliares</span></a>
    	    <ul style="display: none;">
             <li class="even">
            <a href="../mod_auxiliares/calc_impuestos1.php" target="marco">
            <img src="../images/iconos/ico_impuestos.png" class="icono">
            <span>Calcular Impuestos</span></a></li>
            <!--li class="even">
            <a href="../mod_auxiliares/clasificador<?php echo sistema('periodo') ?>.pdf" target="marco">
            <img src="../images/iconos/ico_pdf.png" class="icono">
            <span>Clasificador <?php echo sistema('periodo') ?></span></a></li>
            <li class="even">
            <a href="../mod_auxiliares/retencionesISLR<?php echo sistema('periodo') ?>.pdf" target="marco">
            <img src="../images/iconos/ico_pdf.png" class="icono">
            <span>Retenciones ISLR <?php echo sistema('periodo') ?></span></a></li-->
   		 	</ul>
         </li>
         <?php
          }
          ?>
          <!---------------------------------------------------------------------------------------------------------------------------->
          <?php
		 if($_SESSION[$bd_base.'_tipo']=='ADMINISTRATIVO' OR $_SESSION[$bd_base.'_jerarquia']=='0')
			{      
          ?>
          <li class="has-sub"><a><img src="../images/iconos/ico_nuevo_mov.png" alt="" class="icono"><span>Generador</span></a>
    	    <ul style="display: none;">
            <li class="even">
            <a href="../mod_gentxt/generar1.php" target="marco">
            <img src="../images/iconos/ico_txt.png" class="icono">
            <span>TXT Empleados</span></a></li>
            <li class="even">
            <a href="../mod_gentxt/generar_pro1.php" target="marco">
            <img src="../images/iconos/ico_txt.png" class="icono">
            <span>TXT Proveedores</span></a></li>
            <li class="even">
            <a href="../mod_retenciones/gen_xml_islr1.php" target="marco">
            <img src="../images/iconos/ico_txt.png" class="icono">
            <span>XML ISLR</span></a></li>
			<li class="even">
            <a href="../mod_partidas/resumen_imp.php" target="marco">
            <img src="../images/iconos/ico_txt.png" class="icono">
            <span>RESUMEN DE IMPUTACION</span></a></li>
   		 	</ul>
         </li>
         <?php
          }
          ?>        
         <!---------------------------------------------------------------------------------------------------------------------------->
          
          <li class="has-sub"><a><img src="../images/iconos/ico_ayuda.png" class="icono"><span>Ayuda</span></a>
    	    <ul style="display: none;">
            <li class="even">
            <a href="../mod_ayuda/conciliaciones.txt" target="marco">
            <img src="../images/iconos/ico_txt.png" class="icono">
            <span>Conciliaciones</span></a></li>
   		 	</ul>
         </li>
         <!---------------------------------------------------------------------------------------------------------------------------->
         <?php
		 if($_SESSION[$bd_base.'_tipo']=='ADMINISTRATIVO' OR $_SESSION[$bd_base.'_jerarquia']=='0')
			{
		  echo "<li class=\"has-sub\"><a><img src=\"../images/iconos/ico_empleados.png\" class=\"icono\"><span>Configurar</span></a>";
		  echo "<ul style=\"display: none;\">"; 
		  echo "<li class=\"even\"><a href=\"../mod_empleados/lis_emp.php\" target=\"marco\"><span>Empleados</span></a></li>";
		  echo "<li class=\"even\"><a href=\"../mod_beneficiarios/lis_ben.php\" target=\"marco\"><span>Beneficiarios</span></a></li>";
		  echo "<li class=\"even\"><a href=\"../mod_partidas/lis_partidas.php\" target=\"marco\"><span>Partidas</span></a></li>";
		  echo "</ul>";
		 }
          ?>
          
         <!-------------------------------------------------------------------------------------------------->
         <?php
		 if($_SESSION[$bd_base.'_tipo']=='ADMINISTRATIVO' OR $_SESSION[$bd_base.'_jerarquia']=='0')
			{
		  echo "<li class=\"has-sub\"><a><img src=\"../images/iconos/ico_config.png\" class=\"icono\"><span>Admin</span></a>";
		  echo "<ul style=\"display: none;\">";

		  echo "<li class=\"even\"><a href=\"../mod_usuarios/lis_usu.php\" target=\"marco\"><span>Usuarios</span></a></li>";
		  echo "<li class=\"even\"><a href=\"../mod_departamentos/lis_departamentos.php\" target=\"marco\"><span>Departamentos</span></a></li>";
		  echo "<li class=\"even\"><a href=\"../main/confjef.php\" target=\"marco\"><span>Datos Superintendente</span></a></li>"; 
		  echo "<li class=\"even\"><a href=\"../mod_bancos/lis_bancos.php\" target=\"marco\"><span>Bancos</span></a></li>";		  
		  echo "<li class=\"even\"><a href=\"../mod_operaciones/lis_operaciones.php\" target=\"marco\"><span>Operaciones</span></a></li>";
		  echo "<li class=\"even\"><a href=\"../mod_empleados/resoluciones.php\" target=\"marco\"><span>Resoluciones</span></a></li>";
		  echo "<li class=\"even\"><a href=\"../main/conf_sistema1.php\" target=\"marco\"><span>Tiempo de sesión</span></a></li>";
		  echo "</ul>";
			}
          ?>

         <!-------------------------------------------------------------------------------------------------->
         <?php
		 
		 if($_SESSION[$bd_base.'_tipo']=='SUPERU' OR $_SESSION[$bd_base.'_jerarquia']=='0') 
			{
		  echo "<li class=\"has-sub\"><a><span>Partidas</span></a>";
		  echo "<ul style=\"display: none;\">";
		  echo "<li class=\"even\"><a href=\"../mod_partidas/reg_asig_inicial1.php\" target=\"marco\"><span>Registrar Asignación Inicial</span></a></li>";
		  echo "<li class=\"even\"><a href=\"../mod_partidas/reg_asig_poa1.php\" target=\"marco\"><span>Carga Presupuesto POA</span></a></li>";
		  echo "<li class=\"even\"><a href=\"../mod_partidas/reg_partidas_ret1.php\" target=\"marco\"><span>Partidas de Retenciones</span></a></li>";
		  echo "<li class=\"even\"><a href=\"../mod_partidas/reg_asignacion1.php\" target=\"marco\"><span>Asignación Presupuestaria</span></a></li>";
		  
		  echo "</ul>";
			}
          ?>

        <!-------------------------------------------------------------------------------------------------->
        <?php
		 if($_SESSION[$bd_base.'_tipo']=='SUPERU' && $_SESSION[$bd_base.'_jerarquia']=='0')
			{
		  echo "<li class=\"has-sub\"><a><span>Base de datos</span></a>";
		  echo "<ul style=\"display: none;\">";
		  echo "<li class=\"even\"><a href=\"../mod_bd/limpiar_bd1.php\" target=\"marco\"><span>Reinicio BD</span></a></li>";
		  echo "<li class=\"even\"><a href=\"../mod_bd/respaldo1.php\" target=\"marco\"><span>Respaldo BD</span></a></li>";
		  echo "<li class=\"even\"><a href=\"../mod_bd/restaurar1.php\" target=\"marco\"><span>Restaurar BD</span></a></li>";
		  echo "<li class=\"even\"><a href=\"../mod_bd/reordenar1.php\" target=\"marco\"><span>Reordenar BD</span></a></li>";
		  echo "<li class=\"even\"><a href=\"../mod_bd/reubicar_id1.php\" target=\"marco\"><span>Reubicar ID Movimiento</span></a></li>";
		  echo "<li class=\"even\"><a href=\"../mod_bd/reconvertir1.php\" target=\"marco\"><span>Reconvertir BD</span></a></li>";
		  echo "<li class=\"even\"><a href=\"../mod_bd/apertura1.php\" target=\"marco\"><span>Crear BD nuevo año</span></a></li>
		  </ul>";
			}
          ?>

         <!------------------------------------------------------------	
         <li class="last"><a href="../mod_ayuda/ayuda.php" target="marco"><img src="../images/iconos/ico_ayuda.png" class="icono"><span>Ayuda</span></a></li>
         ---------------------------------------------------------------->
		 
         <!---------------------------------------------------------------------------------------------------------------------------->		
        <li class="last"><a href="../login/logout.php" class="transition"><img src="../images/iconos/ico_salir1.png" class="icono"><span>Salir</span></a></li>
        <!----------------------------------------------------------------------------------------------------------------------------> 
        </ul>
	</div></td>

  <!-- INICIO MARCO -->

    <td width="99%" align="center" valign="middle" style="padding-right: 5px; padding-top: 5px;">
    <iframe src="../main/inicio.php" name="marco" id="marco" style="border: none; width: 100%; height: 100%"></iframe></td>

  <!-- INICIO MENU HERRAMIENTAS -->
  <td width="35px" valign="top" class="degrade">
   
    <a href="javascript: marco.history.back()" title="Regresar a la ventana anterior">
    <table width="100%"  bgcolor="<?php echo $_SESSION[$bd_base.'_color_oscuro'] ?>" style="margin-top: 1px">
    <tr><td align="center" height="35px" style="border-radius: 0px" class="oscurecer"><p>
    <img src="../images/img_atras.png" height="20"><br></td>
    </tr></table></a>
      
    <a href="javascript: marco.location.reload()" title="Refresca el contenido del marco">
    <table width="100%"  bgcolor="<?php echo $_SESSION[$bd_base.'_color_oscuro'] ?>" style="margin-top: 1px">
    <tr><td align="center" height="35px" style="border-radius: 0px" class="oscurecer"><p>
    <img src="../images/img_refrescar.png" height="30"><br></td>
    </tr></table></a>
     
    <a href="javascript: marco.print()" title="Imprimir el contenido de la ventana">
    <table width="100%"  bgcolor="<?php echo $_SESSION[$bd_base.'_color_oscuro'] ?>" style="margin-top: 1px">
    <tr><td align="center"  height="35px" style="border-radius: 0px" class="oscurecer"><p>
    <img src="../images/img_imp.png" height="20"><br></td>
    </tr></table></a>
      
    <a href="javascript:maximizar()" title="Maximizar el contenido de la ventana">
    <table width="100%" bgcolor="<?php echo $_SESSION[$bd_base.'_color_oscuro'] ?>" style="margin-top: 1px">
    <tr><td align="center"  height="35px" style="border-radius: 0px" class="oscurecer"><p>  
    <img src="../images/iconos/ico_txt.png" height="20"><br></td>
    </tr></table></a>
      
    <a href="index.php" target="_blank" title="Crear nueva instancia del sistema">
    <table width="100%"  bgcolor="<?php echo $_SESSION[$bd_base.'_color_oscuro'] ?>" style="margin-top: 1px">
    <tr><td align="center"  height="35px" style="border-radius: 0px" class="oscurecer"><p>
    <img src="../images/iconos/ico_auxiliares.png" height="25"><br></td>
    </tr></table></a>
    
    </td>
  </tr>
  <tr>
    <td colspan="4" height="30px" align="center" bgcolor="<?php echo $_SESSION[$bd_base.'_color_claro'] ?>">
<?php include("pie_pagina.php");?>
</td>
  </tr>
</table>
</body>
</html>