<?php
include("../main/conexion.php");
include("../funciones/funciones.php");

function coincide_tabla($tabla_referencia, $bd_comparacion)
	{
	global $conf;
	//Buscar coincidencia en tabla comparacion
	@$coincide=0;
	$sql_tabla_comparacion = "SHOW TABLES FROM $bd_comparacion";
	$res_tabla_comparacion = mysqli_query($conf,$sql_tabla_comparacion); 
	
	while($tabla_comparacion=mysqli_fetch_array($res_tabla_comparacion))
		{if($tabla_referencia == $tabla_comparacion[0]){$coincide++;}}
						
	return $coincide;
	}

?>

<html>
<head>
	 	
    <link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
</head>
<body><br>

   <table width="95%"  align="center">
     <tr>
       <td valign="top" width="50%">
		<?php
		$bd_referencia = $_REQUEST['bd_referencia'];
		$bd_comparacion = $_REQUEST['bd_comparacion'];
		$coincide_tabla = "";
		$coincide_campo = "";
		echo "<strong>TABLA DE REFERENCIA</strong>: ".$bd_referencia;
		?>
		<hr>
       <?php				
		//Muestra tabla de referencia 			
		$sql_tabla_referencia ="SHOW TABLES FROM $bd_referencia";
		$res_tabla_referencia = mysqli_query($conf,$sql_tabla_referencia); 
		while($tabla_referencia=mysqli_fetch_array($res_tabla_referencia))
			{
			$tabla_referencia = $tabla_referencia[0];
			
			$coincide_tabla = coincide_tabla($tabla_referencia, $bd_comparacion);
			
			if($coincide_tabla>0)
					{$estilo_tabla=" style='color: green' ";}
				else
					{$estilo_tabla=" style='color: red' ";}
			
			//Muestra informacion de tabla referencia
			echo "<table width='600px'   
				 style='border: 1px solid #000; border-collapse: collapse'>";
			echo "<tr bgcolor='#E0E0E0'><td colspan='6' $estilo_tabla><strong>$tabla_referencia</strong></td></tr>"; //Nombre de tabla
			echo "<tr bgcolor='#E0E0E0'>";
			echo "<td width='100px' style='border: 1px solid #000'><strong>Campo</strong></td>";
			echo "<td width='100px' style='border: 1px solid #000'><strong>Tipo</strong></td>";
			echo "<td width='100px' style='border: 1px solid #000'><strong>Nulo</strong></td>";
			echo "<td width='100px' style='border: 1px solid #000'><strong>Llave</strong></td>";
			echo "<td width='100px' style='border: 1px solid #000'><strong>Defecto</strong></td>";
			echo "<td width='100px' style='border: 1px solid #000'><strong>Extra</strong></td>";
			echo "</tr>";
			
			//Muestra informacion de los campos de referencia
			mysqli_query($conf,"USE $bd_referencia;");
			$sql_campo_referencia = "DESCRIBE $tabla_referencia;";
			$res_campo_referencia = mysqli_query($conf,$sql_campo_referencia);
			
			while($campo_referencia=mysqli_fetch_array($res_campo_referencia))
				{
				if($coincide_tabla>0)
					{
					$campo_referencia0 = $campo_referencia[0];
					$campo_referencia1 = $campo_referencia[1];
					$campo_referencia2 = $campo_referencia[2];
					$campo_referencia3 = $campo_referencia[3];
					$campo_referencia4 = $campo_referencia[4];
					$campo_referencia5 = $campo_referencia[5];
					
					$estilo_campo0 = "; color: red";
					$estilo_campo1 = "; color: red";
					$estilo_campo2 = "; color: red";
					$estilo_campo3 = "; color: red";
					$estilo_campo4 = "; color: red";
					$estilo_campo5 = "; color: red";
					
					mysqli_query($conf,"USE $bd_comparacion;");
					$sql_campo_comparacion = "DESCRIBE $tabla_referencia;";
					$res_campo_comparacion = mysqli_query($conf,$sql_campo_comparacion);
					
					while($campo_comparacion=mysqli_fetch_array($res_campo_comparacion))
						{
						if($campo_referencia0 == $campo_comparacion[0]){$estilo_campo0 = "; color: green";}
						if($campo_referencia1 == $campo_comparacion[1]){$estilo_campo1 = "; color: green";}
						if($campo_referencia2 == $campo_comparacion[2]){$estilo_campo2 = "; color: green";}
						if($campo_referencia3 == $campo_comparacion[3]){$estilo_campo3 = "; color: green";}
						if($campo_referencia4 == $campo_comparacion[4]){$estilo_campo4 = "; color: green";}
						if($campo_referencia5 == $campo_comparacion[5]){$estilo_campo5 = "; color: green";}
						}
					}				
					
				echo "<tr>";
				echo "<td width='100px' style='border: 1px solid #000 $estilo_campo0'>".$campo_referencia[0]."</td>";
				echo "<td width='100px' style='border: 1px solid #000 $estilo_campo1'>".$campo_referencia[1]."</td>";
				echo "<td width='100px' style='border: 1px solid #000 $estilo_campo2'>".$campo_referencia[2]."</td>";
				echo "<td width='100px' style='border: 1px solid #000 $estilo_campo3'>".$campo_referencia[3]."</td>";
				echo "<td width='100px' style='border: 1px solid #000 $estilo_campo4'>".$campo_referencia[4]."</td>";
				echo "<td width='100px' style='border: 1px solid #000 $estilo_campo5'>".$campo_referencia[5]."</td>";
				echo "</tr>";
				}
			
			echo "</table><br>";
		
			$sql_rel_ref =  "SELECT CONCAT(TABLE_NAME, '.', column_name) AS 'claves_foranea',
								CONCAT(referenced_table_name, '.', referenced_column_name)
								AS 'referencia' FROM
								information_schema.key_column_usage
								WHERE
								referenced_table_name IS NOT NULL
								AND CONSTRAINT_SCHEMA = '$bd_referencia'
								AND TABLE_NAME = '$tabla_referencia'";
								
			$res_rel_ref = mysqli_query($conf,$sql_rel_ref);
			while($rel_referencia=mysqli_fetch_array($res_rel_ref))
				{
				$relacion_referencia = "<strong>CLAVE FORANERA </strong>".$rel_referencia[0]."<strong> REFERENCIA</strong> ".$rel_referencia[1];
				
				$sql_rel_comp=  "SELECT CONCAT(TABLE_NAME, '.', column_name) AS 'claves_foranea',
								CONCAT(referenced_table_name, '.', referenced_column_name)
								AS 'referencia' FROM
								information_schema.key_column_usage
								WHERE
								referenced_table_name IS NOT NULL
								AND CONSTRAINT_SCHEMA = '$bd_comparacion'
								AND TABLE_NAME = '$tabla_referencia'";
							
				$res_rel_comp = mysqli_query($conf,$sql_rel_comp);
				$estilo_relacion = "color: red";
				while($rel_comparacion=mysqli_fetch_array($res_rel_comp))
					{
					$relacion_comparacion = "<strong>CLAVE FORANERA </strong>".$rel_comparacion[0]."<strong> REFERENCIA</strong> ".$rel_comparacion[1];
					if($relacion_referencia == $relacion_comparacion)
						{
						$estilo_relacion = "color: green";
						}
					}
					
				echo "<span style='$estilo_relacion'>".$relacion_referencia."</span><br>";
				}	
			echo "<br>";
			}
			
		?></td>
       <td td valign="top">
	     <?php
		$bd_referencia = $_REQUEST['bd_comparacion'];
		$bd_comparacion = $_REQUEST['bd_referencia'];
		$coincide_tabla = "";	
		$coincide_campo = "";
		echo "<strong>TABLA DE COMPARACION</strong>: ".$bd_referencia;
		?>

	     <hr>
	     <?php				
		//Muestra tabla de referencia 			
		$sql_tabla_referencia ="SHOW TABLES FROM $bd_referencia";
		$res_tabla_referencia = mysqli_query($conf,$sql_tabla_referencia); 
		while($tabla_referencia=mysqli_fetch_array($res_tabla_referencia))
			{
			$tabla_referencia = $tabla_referencia[0];
			
			$coincide_tabla = coincide_tabla($tabla_referencia, $bd_comparacion);
			
			if($coincide_tabla>0)
					{$estilo_tabla=" style='color: green' ";}
				else
					{$estilo_tabla=" style='color: red' ";}
			
			//Muestra informacion de tabla referencia
			echo "<table width='600px'   
				 style='border: 1px solid #000; border-collapse: collapse'>";
			echo "<tr bgcolor='#E0E0E0'><td colspan='6' $estilo_tabla><strong>$tabla_referencia</strong></td></tr>"; //Nombre de tabla
			echo "<tr bgcolor='#E0E0E0'>";
			echo "<td width='100px' style='border: 1px solid #000'><strong>Campo</strong></td>";
			echo "<td width='100px' style='border: 1px solid #000'><strong>Tipo</strong></td>";
			echo "<td width='100px' style='border: 1px solid #000'><strong>Nulo</strong></td>";
			echo "<td width='100px' style='border: 1px solid #000'><strong>Llave</strong></td>";
			echo "<td width='100px' style='border: 1px solid #000'><strong>Defecto</strong></td>";
			echo "<td width='100px' style='border: 1px solid #000'><strong>Extra</strong></td>";
			echo "</tr>";
			
			//Muestra informacion de los campos de referencia
			mysqli_query($conf,"USE $bd_referencia;");
			$sql_campo_referencia = "DESCRIBE $tabla_referencia;";
			$res_campo_referencia = mysqli_query($conf,$sql_campo_referencia);
			
			while($campo_referencia=mysqli_fetch_array($res_campo_referencia))
				{
				if($coincide_tabla>0)
					{
					$campo_referencia0 = $campo_referencia[0];
					$campo_referencia1 = $campo_referencia[1];
					$campo_referencia2 = $campo_referencia[2];
					$campo_referencia3 = $campo_referencia[3];
					$campo_referencia4 = $campo_referencia[4];
					$campo_referencia5 = $campo_referencia[5];
					
					$estilo_campo0 = "; color: red";
					$estilo_campo1 = "; color: red";
					$estilo_campo2 = "; color: red";
					$estilo_campo3 = "; color: red";
					$estilo_campo4 = "; color: red";
					$estilo_campo5 = "; color: red";
					
					mysqli_query($conf,"USE $bd_comparacion;");
					$sql_campo_comparacion = "DESCRIBE $tabla_referencia;";
					$res_campo_comparacion = mysqli_query($conf,$sql_campo_comparacion);
					
					while($campo_comparacion=mysqli_fetch_array($res_campo_comparacion))
						{
						if($campo_referencia0 == $campo_comparacion[0]){$estilo_campo0 = "; color: green";}
						if($campo_referencia1 == $campo_comparacion[1]){$estilo_campo1 = "; color: green";}
						if($campo_referencia2 == $campo_comparacion[2]){$estilo_campo2 = "; color: green";}
						if($campo_referencia3 == $campo_comparacion[3]){$estilo_campo3 = "; color: green";}
						if($campo_referencia4 == $campo_comparacion[4]){$estilo_campo4 = "; color: green";}
						if($campo_referencia5 == $campo_comparacion[5]){$estilo_campo5 = "; color: green";}
						}
					}				
					
				echo "<tr>";
				echo "<td width='100px' style='border: 1px solid #000 $estilo_campo0'>".$campo_referencia[0]."</td>";
				echo "<td width='100px' style='border: 1px solid #000 $estilo_campo1'>".$campo_referencia[1]."</td>";
				echo "<td width='100px' style='border: 1px solid #000 $estilo_campo2'>".$campo_referencia[2]."</td>";
				echo "<td width='100px' style='border: 1px solid #000 $estilo_campo3'>".$campo_referencia[3]."</td>";
				echo "<td width='100px' style='border: 1px solid #000 $estilo_campo4'>".$campo_referencia[4]."</td>";
				echo "<td width='100px' style='border: 1px solid #000 $estilo_campo5'>".$campo_referencia[5]."</td>";
				echo "</tr>";
				}
			
			echo "</table><br>";
		
			$sql_rel_ref =  "SELECT CONCAT(TABLE_NAME, '.', column_name) AS 'claves_foranea',
								CONCAT(referenced_table_name, '.', referenced_column_name)
								AS 'referencia' FROM
								information_schema.key_column_usage
								WHERE
								referenced_table_name IS NOT NULL
								AND CONSTRAINT_SCHEMA = '$bd_referencia'
								AND TABLE_NAME = '$tabla_referencia'";
								
			$res_rel_ref = mysqli_query($conf,$sql_rel_ref);
			while($rel_referencia=mysqli_fetch_array($res_rel_ref))
				{
				$relacion_referencia = "<strong>CLAVE FORANERA </strong>".$rel_referencia[0]."<strong> REFERENCIA</strong> ".$rel_referencia[1];
				
				$sql_rel_comp=  "SELECT CONCAT(TABLE_NAME, '.', column_name) AS 'claves_foranea',
								CONCAT(referenced_table_name, '.', referenced_column_name)
								AS 'referencia' FROM
								information_schema.key_column_usage
								WHERE
								referenced_table_name IS NOT NULL
								AND CONSTRAINT_SCHEMA = '$bd_comparacion'
								AND TABLE_NAME = '$tabla_referencia'";
							
				$res_rel_comp = mysqli_query($conf,$sql_rel_comp);
				$estilo_relacion = "color: red";
				while($rel_comparacion=mysqli_fetch_array($res_rel_comp))
					{
					$relacion_comparacion = "<strong>CLAVE FORANERA </strong>".$rel_comparacion[0]."<strong> REFERENCIA</strong> ".$rel_comparacion[1];
					if($relacion_referencia == $relacion_comparacion)
						{
						$estilo_relacion = "color: green";
						}
					}
					
				echo "<span style='$estilo_relacion'>".$relacion_referencia."</span><br>";
				}	
			echo "<br>";
			}
			
		?></td>
       </tr>
  </table>


</body>
</html>