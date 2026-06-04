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
function envia(id_partida, cod_partida, partida, disponibilidad){
parent.document.formulario.id_partida.value = id_partida;
parent.document.formulario.cod_partida.value = cod_partida;
parent.document.formulario.partida.value = partida;
parent.document.formulario.disponibilidad.value = disponibilidad;
parent.Custombox.modal.close();
}
</script>
</head>

<body>
<form action="#" method="POST" name="formulario" id="formulario">
  <table width="750" align="center" class="tabla_filtro">
    <thead><tr>
      <td align="center" class="espaciar">FILTRAR POR&nbsp;
        <input name="variable" type="text" id="variable" maxlength="50" autocomplete="off" size="85" autofocus/>
        &nbsp;
        <input name="eliminar" type="submit" id="eliminar" value="FILTRAR"/></td>
      </tr></thead>
  </table>
</form>
<table width="750" align='center' class='tabla_lista'>
  <thead><tr>
    <td width='163'><b>CODIGO</b></td>
    <td width='875'><p align="left"><b>PARTIDA</b></p></td>
    <td width='150'><p align="right"><b>DISPONIBILIDAD</b></p></td>
  </tr></thead>
  <?php

$variable = @$_REQUEST['variable'];

if($variable=="")
	{
	$sql = "SELECT * FROM partidas
			WHERE substring(cod_partida,7,3) != '401'
			ORDER BY partidas.cod_partida ASC";
	}
else
	{
	$sql = "SELECT * FROM partidas
			WHERE substring(cod_partida,7,3) != '401'
			AND (partidas.cod_partida LIKE '%$variable%' OR partidas.partida LIKE '%$variable%')
			ORDER BY partidas.cod_partida ASC";
	}
			
	//echo "CODIGO SQL: ".$sql; 
	$res = mysqli_query($bd,$sql);
				   				   
$cantidad = 0; $total = 0;

while($row=mysqli_fetch_array($res)){
$disponible = modificaciones($row["id_partida"],"DISPONIBLE",'','');
echo "<tbody><tr>
			<td align='center'>
			<a href='#' onclick='envia(\"".$row["id_partida"]."\",\"".$row["cod_partida"]."\",\"".recortar_texto($row["partida"],80)."\",\"".$disponible."\")'>
			<b>".formato_cod_partida($row["cod_partida"])."</b></a></td>
			<td align='left'>".recortar_texto($row["partida"],55)."</td>
			<td align='right'>".moneda($disponible,"SI")."</td>
			</tr></tbody>\n
			";		
		@$total+=$disponible;		
		@$cantidad++;
		};
?>
  <tfoot><tr>
    <td colspan='2'><p align='left'><?php echo "<strong>".$cantidad. " PARTIDAS REGISTRADAS</strong>"?></p></td>
    <td align="right"><strong>TOTAL: Bs. </strong><?php echo moneda($total,"SI")?></td>
  </tr></tfoot>
</table>
</body> 
</html>
<?php timer_fin(); ?>