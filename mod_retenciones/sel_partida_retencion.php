<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
timer_inicio();
?>
<html>
<head>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

<script language="javascript">
function envia(id_partida, cod_partida, partida, por_retencion){
opener.document.formulario.id_partida.value = id_partida;
opener.document.formulario.cod_partida.value = cod_partida;
opener.document.formulario.partida.value = partida;
opener.document.formulario.por_retencion.value = por_retencion;
close();
}
</script>
</head>

<body>
<form action="#" method="POST" name="formulario" id="formulario">
  <table width="750" align="center" class="tabla_filtro">
    <thead><tr>
      <td align="center" class="espaciar">FILTRAR POR&nbsp;
        <input name="variable" type="text" id="variable" maxlength="50" autocomplete="off" size="85"/>
        &nbsp;
        <input name="eliminar" type="submit"  id="eliminar" value="FILTRAR"/></td>
      </tr></thead>
    </table>
</form>
<table width="750" align='center' class='tabla_lista'>
  <thead><tr>
    <td width='163'><b>CODIGO</b></td>
    <td width='875'><p align="left"><b>PARTIDA</b></p></td>
    <td width='150'><p align="right"><b>% RETENCION</b></p></td>
  </tr></thead>
  <?php

$variable = @$_REQUEST['variable'];

if($variable=='')
	{
	$sql = "SELECT * FROM partidas WHERE tipo = 'RETENCION' ORDER BY id_partida ASC";
	}
else
	{
	$sql = "SELECT * FROM partidas
			WHERE tipo = 'RETENCION'
			AND cod_partida LIKE '%$variable%'
			OR partida LIKE '%$variable%'
			ORDER BY id_partida ASC";
	}

	$res = mysqli_query($bd,$sql);
				   				   
$cantidad = 0; $total = 0;

while($row=mysqli_fetch_array($res)){
echo "<tbody><tr>
			<td align='center'>
			<a href='#'		
			onclick='envia(
			\"".$row["id_partida"]."\",
			\"".$row["cod_partida"]."\",
			\"".recortar_texto($row["partida"],80)."\",
			\"".$row["por_retencion"]."\"			
			)'>			
			<b>".formato_cod_partida($row["cod_partida"])."</b></a></td>
			<td align='left'>".recortar_texto($row["partida"],55)."</td>
			<td align='right'>".$row["por_retencion"]."</td>
			</tr></body>\n
			";		
		@$total+=$row["asignacion"];		
		@$cantidad++;
		};
?>
  <tfoot><tr>
    <td colspan='2'><?php echo "<strong>".$cantidad. " REGISTROS</strong>"?></td>
    <td align="right">&nbsp;</td>
  </tr></tfoot>
</table>
</body> 
</html>
<?php timer_fin(); ?>