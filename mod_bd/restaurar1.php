<html>
<head>
	 	
    <link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
</head>
<body>
<table width="100%" height="100%">
  <tr><td>
   <form name="form1" method="post" action="restaurar2.php" enctype="multipart/form-data">
     <table width="400px" align="center" class="tabla_formulario">
       <thead><tr>
         <td align="center">RESTAURAR BASE DE DATOS</td>
       </tr></thead>
       <tr><td>&nbsp;</td></tr>
       <tr>
         <td align="center"><input id="archivo_sql" name="archivo_sql" size="30" type="file" accept=".sql"/></td>
       </tr>
       <tr><td>&nbsp;</td></tr>
       <tfoot><tr>
         <td width="50%" align="center">
           <input type="submit" name="restaurar" id="restaurar" value="RESTAURAR">
         </td>
       </tr></tfoot>
       </table>
   </form>
 </td></tr></table>
</body>
</html>