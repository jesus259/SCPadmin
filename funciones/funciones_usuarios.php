<?php

// FUNCIONES USUARIO -------------------------------------------------------------------------------------------------------------------------------

function ver_cedula($cedula){ 
if(ereg("^[0-9]{5,8}$", $cedula)) { 
      echo "El numero de cedula $ced es valido<br>"; 
      return true; 
   } else { 
       echo "El numero de cedula $ced no es valido<br>"; 
      return false; 
   } 
}

function usuario($cedula_usu){
	global $conf;
	$sql = "SELECT * FROM usuarios WHERE cedula_usu = '$cedula_usu'";
	$res = mysqli_query($conf,$sql);
	$usuario = mysqli_fetch_array($res);
	echo $usuario['nac']."-".$usuario['cedula_usu'].", </strong>";
	echo $usuario['nombre1']." ".$usuario['nombre2']." ";
	echo $usuario['apellido1']." ".$usuario['apellido2'];
	echo "<input name='cedula_ben' type='hidden' id='cedula' value='$cedula_ben'>";
}

function datos($cedula,$variable){
	global $conf;
	$row = mysqli_fetch_array(mysqli_query($conf,"SELECT * FROM usuarios WHERE cedula_usu = '$cedula'"));
	switch($variable)
		{
		case 'cedula': $retorno = $row['nac']."-".$row['cedula_usu'];break;		
		case 'nombre': $retorno = $row['nombre1']." ".$row['nombre2']." ".$row['apellido1']." ".$row['apellido2']; break;
		case 'tipo': $retorno = $row['tipo']; break;
		case 'cont_logueos': $retorno = $row['cont_logueos']; break;
		}
return @$retorno;
}

function foto($cedula,$alto,$ancho,$borde){
	global  $conf;
	$row = mysqli_fetch_array(mysqli_query($conf,"SELECT * FROM usuarios WHERE cedula_usu = '$cedula'"));
	$carpeta = "entidad/usuarios";

	if($row['foto']=='')
		{
		if($row['sexo'] == 'MASCULINO')
			{echo "<img src='../images/usuario_mas.jpg' border='".$borde."' height='".$alto."'>";}
		if($row['sexo'] == 'FEMENINO')
			{echo "<img src='../images/usuario_fem.jpg' border='".$borde."' height='".$alto."'>";}	
		}
	else
	{echo "<img src='../$carpeta/".$row['foto']."' border='".$borde."' height='".$alto."' width='".$ancho."'>";}
} 

function url_foto($cedula){
	global $conf;
	$row = mysqli_fetch_array(mysqli_query($conf,"SELECT * FROM usuarios WHERE cedula_usu = '$cedula'"));
	$carpeta = "entidad/usuarios";

	if($row['foto']=='')
		{
		if($row['sexo'] == 'MASCULINO')
			{echo "../images/usuario_mas.jpg";}
		if($row['sexo'] == 'FEMENINO')
			{echo "../images/usuario_fem.jpg";}	
		}
	else
	{echo "../$carpeta/".$row['foto'];}
} 

?>