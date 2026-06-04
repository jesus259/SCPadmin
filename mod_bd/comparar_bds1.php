<?php
include("../main/conexion.php");
include("../funciones/funciones.php");
?>

<html>
<head>
	 	
    <link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
</head>
<body><br>
<table width="100%" height="100%"><tr><td>
   <form name="form1" method="post" action="comparar_bds2.php">
     <table width="500px"  align="center">
       <tr>
         <td height="58" colspan="2" align="center"><h1><strong>COMPARACION DE BASES DE DATOS</strong></h1></td>
       </tr>
       <tr>
         <td height="130" colspan="2" align="center"><p><strong>BASE DE DATOS REFERENCIA </strong><strong> <br>
           <?php
				$sql ="SHOW DATABASES";
				$res = mysqli_query($conf,$sql); //Busca todas las tablas mysql
				echo "<SELECT name='bd_referencia' required style='width: 130px;'>";
				while($row=mysqli_fetch_array($res))
					{
					echo "<option value='".$row[0]."'>".$row[0]."</option>";
					}
				echo "</SELECT>";
	?>
           </strong><br>
         </p>
           <p><strong>BASE DE DATOS A COMPARAR<br>
             </strong>
             <?php
				$sql ="SHOW DATABASES";
				$res = mysqli_query($conf,$sql); //Busca todas las tablas mysql
				echo "<SELECT name='bd_comparacion' required style='width: 130px;'>";
				while($row=mysqli_fetch_array($res))
					{
					echo "<option value='".$row[0]."'>".$row[0]."</option>";
					}
				echo "</SELECT>";
	?>
           </p></td>
       </tr>
       <tr>
         <td width="50%" height="54" colspan="2" align="center"><p>
           <input type="submit" name="button" id="button" value="Comparar">
         </p></td>
       </tr>
       </table>
   </form>
   </td></tr></table>
</body>
</html>