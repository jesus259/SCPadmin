<html>
<head>
	 	
    <link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
</head>
<body>
<table width="100%" height="100%">
  <tr><td>
   <form name="form1" method="post" action="limpiar_bd2.php" enctype="multipart/form-data"
   onSubmit="return confirm('¿ESTA SEGURO QUE DESEA CONTINUAR? DE PANA, ESTAS SEGURO?? DESPUES NO TE QUEJES!!!')">
     <table width="400px" align="center" class="tabla_formulario">
       <thead><tr>
         <td align="center">REINICIO DE BASE DE DATOS</td>
       </tr></thead>
       <tr><td>&nbsp;</td></tr>
       <tr>
         <td align="center"><strong>ESTA ACCION ELIMINARÁ TODOS LOS DATOS DEL PERIODO ACTUAL<br>
         LOS DATOS NO PODRÁN SER RECUPERADOS</strong></td>
       </tr>
       <tr><td>&nbsp;</td></tr>
       <tfoot><tr>
         <td width="50%" align="center">
           <input type="submit" name="reiniciar" id="reiniciar" value="REINICIAR">
         </td>
       </tr></tfoot>
       </table>
   </form>
 </td></tr></table>
</body>
</html>