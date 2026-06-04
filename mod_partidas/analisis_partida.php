<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
timer_inicio();
$cont= 0;
$cantidad = 0;
$suma_movimientos = 0;
@$id_partida = @$_REQUEST['id_partida'];
?>

<html>
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<link rel="stylesheet" media="screen" href="../funciones/calendar.css?random=20051112"></link>
<script type="text/javascript" language="javascript" src="../funciones/calendar.js?random=20060118"></script>
<script type="text/javascript" src="../funciones/funciones.js"></script>
</head>

<script language="javascript">

function val_fechas()
	{	
	if(document.getElementById('fecha1').value > document.getElementById('fecha2').value)
		{
		alert("LA FECHA FINAL DEBE SER MAYOR A LA FECHA INICIAL");
		return false;
		}
	}

</script>

<body>

<form action="analisis_partida.php" method="POST" name="formulario" onSubmit="return val_fechas()">
  <table width="100%" align="center" class="tabla_filtro">
    <thead><tr>
      <td colspan="3">ANALISIS DE PARTIDA</td>
    </tr></thead>
 	<tr>
        <td width="158"  align="left" class="espaciar"><strong>PARTIDA</strong></td>
        <td width="581" align="left"><p>
          <?php
            
            $sql = mysqli_query($bd,"SELECT * FROM partidas ORDER BY id_partida");
            echo "<pre><SELECT name='id_partida'>";
            echo "<option value='$id_partida' selected></option>";
            while ($partida=mysqli_fetch_object($sql))
                {
                echo "<option value='$partida->id_partida'>".formato_cod_partida($partida->cod_partida)." - ".recortar_texto($partida->partida,50)."</option>";
                }
            echo "</SELECT></pre>";
        ?>
        </p></td>
        <td width="358" rowspan="2" align="center" class="fondo_medio">
          <select name="orden1" id="orden1">
            <option value="movimientos.id_movimiento" selected>MOVIMIENTO</option>
            <option value="movimientos.id_beneficiario">BENEFICIARIO</option>
          </select>&nbsp;
        <select name="orden2" id="orden2">
            <option value="ASC" selected="selected">ASCENDENTE</option>
            <option value="DESC">DESCENDENTE</option>
        </select>
        &nbsp;<input name="filtrar" type="submit"  id="filtrar" value="FILTRAR" autofocus/></td>
      </tr>
      <tr>
        <td  align="left" class="espaciar"><strong>ENTRE LAS FECHAS</strong></td>
        <td  align="left"><strong>
          <input name="fecha_inicio" type="text" id="fecha_inicio" readonly class="fecha"
          value="<?php echo sistema('periodo_inicio');?>"
          onClick="displayCalendar(document.forms[0].fecha_inicio,'yyyy-mm-dd',this)"/>&nbsp;&nbsp;Y&nbsp;&nbsp;
          <input name="fecha_cierre" type="text" id="fecha_cierre" readonly class="fecha"
          value="<?php echo date('Y-m-d');?>" 
           onClick="displayCalendar(document.forms[0].fecha_cierre,'yyyy-mm-dd',this)"/>
        <span class="espaciar_row"><img src="../images/calendario.png"  height="15"></span></strong></td>
      </tr>
  </table>
</form>
<table width='100%' align='center' class="tabla_lista">
  <thead><tr>
    <td><b>NRO</b></td>
    <td><b>FECHA</b></td>
    <td><p align="left"><b>MOVIMIENTO</b></p></td>
    <td><p align="left"><b>DOCUMENTO</b></p></td>
    <td><p align="left"><b>BENEFICIARIO</b></p></td>
    <td><p align="center"><b>MONTO</b></p></td>
    <td><p align="center"><b>DISPONIBLE</b></p></td>
    <td></td>
  </tr></thead>
  <?php

@$fechas_sql = "";
@$fecha_inicio = $_REQUEST['fecha_inicio'];
@$fecha_cierre = $_REQUEST['fecha_cierre'];

if(!empty($fecha_inicio) && !empty($fecha_cierre))
		{@$fechas_sql = "AND movimientos.fecha_movimiento BETWEEN '$fecha_inicio' AND '$fecha_cierre'";}
		
@$orden1 = $_REQUEST['orden1']; if(empty($orden1)){$orden1 = 'movimientos.id_movimiento';}
@$orden2 = $_REQUEST['orden2']; if(empty($orden2)){$orden2 = 'ASC';}

$sql = "SELECT * FROM movimientos, movimientos_detalles
		WHERE movimientos.id_movimiento = movimientos_detalles.id_movimiento
		AND movimientos_detalles.id_partida = $id_partida
		$fechas_sql	
		ORDER BY $orden1 $orden2";

//echo "<strong>CODIGO SQL: </strong>".$sql."<br>";
$res = mysqli_query($bd,$sql);		
//disponible = modificaciones($id_partida,"ASIGNACION",'','');
@$disponible = 0;
@$deficit = 0;
@$diferencia = 0;
@$alerta = ""; 				   
while(@$movimiento=mysqli_fetch_array($res)){

$disponible = redondear($disponible + $movimiento["monto"]);
if($disponible < 0)
	{
	$diferencia=$suma_movimientos+$movimiento["monto"];
	$alerta = "<strong>DEFICIT:</strong> ".moneda($diferencia,"NO");
	}
else{
	$alerta = "";
	}	
		
if($disponible >= 0)
	{echo "<tbody><tr height='20'>";}
else
	{echo "<tbody><tr height='20' style='background-color: #FFD7D7'>";}

	echo "<td align='center'>".$movimiento["id_movimiento"]."</td>
			<td align='center'>".fecha($movimiento["fecha_movimiento"],'corto')."</td>
			<td align='left'>
			<a href='../mod_movimientos/reg_movimiento_detalle1.php?id_movimiento=".$movimiento["id_movimiento"]."'>
			<strong>".nro_movimiento($movimiento["id_movimiento"])." | ".operacion($movimiento["id_operacion"])."</strong></a></td>
			<td align='left'>".departamento($movimiento["id_departamento"], 'referencia')." (".$movimiento["nro_oficio"]."-".sistema('periodo').")</td>
			<td align='left'>".
			beneficiario($movimiento["id_beneficiario"],'nombre')."</td>
			<td align='right'>".moneda($movimiento["monto"],"SI")."</td>		
			<td align='right'>".moneda($disponible,"SI")."</td>
			<td align='right'>".$alerta."</td>
			</tr></tbody>\n
			";
		
		$suma_movimientos = $suma_movimientos + $movimiento["monto"];
		@$cantidad++;
		};
?>
  <tfoot><tr>
    <td colspan="5"><p align='left'><?php echo "<strong>".$cantidad. " MOVIMIENTOS</strong>"?></p></td>
    <td colspan="2" align="right"><strong><?php echo "Bs. ".moneda($suma_movimientos,"SI") ?></strong></td>
    <td align="right"></td>
  </tr></tfoot>
</table>
</body> 
</html>
<?php
timer_fin();
?>
