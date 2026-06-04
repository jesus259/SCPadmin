<?php

function dato_departamento($campo_busqueda, $valor, $campo_retorno)
{
	global $bd;
	$retorno = "<font color='red'>ACTIVIDAD NO ASIGNADA A DEPARTAMENTO</font>";
	$sql = "SELECT * FROM departamentos WHERE $campo_busqueda = $valor";
	if($row=mysqli_fetch_array(mysqli_query($bd,$sql)))
		{
		$retorno = $row[$campo_retorno];
		}		
	return $retorno;
}

function departamento($id_departamento,$campo)
{
	global $bd;
	$row = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM departamentos WHERE id_departamento = $id_departamento"));
	$retorno = $row[$campo];
	return $retorno;
}
	
function select_departamento()
{
	global $bd;
	$sql = mysqli_query($bd,"SELECT * FROM departamentos ORDER BY cod_actividad");
	echo "<SELECT name='id_departamento'>";
	echo "<option value='' selected></option>";
	while ($departamento=mysqli_fetch_object($sql))
		{
		echo "<option value='$departamento->id_departamento'>$departamento->cod_actividad - $departamento->departamento ($departamento->referencia)</option>";
		}
	echo "</SELECT>";		
}

?>