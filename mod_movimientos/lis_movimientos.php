<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
timer_inicio();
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

<form action="#" method="POST" name="formulario" id="formulario" onSubmit="return val_fechas()">
  <table width="100%"   align="center" class="tabla_filtro">
    <thead><tr><td colspan="2">LISTADO DE MOVIMIENTOS</td></tr></thead>
    <tr>
      <td width="825" align="center" class="espaciar">  
      <table width="100%"    >
          <tr>
            <td width="168" ><strong>MOVIMIENTO</strong></td>
            <td width="682" align="left"><p>	
              <?php
				$sql = mysqli_query($bd,"SELECT * FROM operaciones ORDER BY operacion");
				echo "<SELECT name='id_operacion'>";
				echo "<option value='' selected></option>";
				while($operacion=mysqli_fetch_object($sql))
					{
					echo "<option value='$operacion->id_operacion'>$operacion->operacion</option>";
					}
				echo "</SELECT>";
			?>
            </p></td>
          </tr>
          <tr>
            <td ><strong>DEPARTAMENTO</strong></td>
            <td align="left">
            <?php select_departamento(); ?></td>
          </tr>
          <tr>
            <td ><strong>BENEFICIARIO</strong></td>
            <td align="left"><SELECT name='id_beneficiario'>
              <option value='' selected></option>
              <?php
            opciones_beneficiarios('ENTIDAD', 'ENTIDAD');
            opciones_beneficiarios('EMPLEADO', 'EMPLEADOS');
            opciones_beneficiarios('PROVEEDOR', 'PROVEEDORES');
            opciones_beneficiarios('GOBIERNO', 'GOBIERNO');
          ?>
            </SELECT></td>
          </tr>
          <tr>
            <td align="left"><strong>CONCEPTO</strong></td>
            <td align="left"><strong>
              <input name="concepto" type="text" id="concepto" size="60"/>
            </strong></td>
          </tr>
          <tr>
            <td><strong>ENTRE LAS FECHAS</strong></td>
            <td align="left"><strong>
              <input name="fecha1" type="text" id="fecha1" value="<?php echo sistema('periodo_inicio'); ?>" class="fecha"
              readonly onClick="displayCalendar(document.forms[0].fecha1,'yyyy-mm-dd',this)"/>
              <?php echo "&nbsp;&nbsp;Y&nbsp;&nbsp;"; ?>
              <input name="fecha2" type="text" id="fecha2" value="<?php echo fecha_hoy();?>"  class="fecha"
              readonly onClick="displayCalendar(document.forms[0].fecha2,'yyyy-mm-dd',this)"/>
            <img src="../images/calendario.png"  height="15"></strong></td>
          </tr>
        </table>
      </td>
      <td width="286" align="center" class="fondo_medio"><strong>ORDENAR POR</strong><br>
          <br>
          <select name="orden1" id="orden1">
            <option value="id_movimiento" selected="selected">MOVIMIENTO</option>
          </select>
          <br>
          <strong>
          <select name="orden2" id="orden2">
            <option value="DESC" selected>ORDEN DESCENDENTE</option>
            <option value="ASC">ORDEN ASCENDENTE</option>
          </select>
          </strong> <br>
          <br>
          <input name="mostrar" type="submit"  id="mostrar" value="MOSTRAR REGISTROS" autofocus/>
      </td>
    </tr>
  </table>
</form>
<table width='100%' align='center' class="tabla_lista">
  <thead><tr>
    <td width='20'>ID</td>
    <td width='75'>FECHA</td>
    <td width='50'><p align="left">MOV</p></td>
    <td><p align="left">CONCEPTO Y BENEFICIARIO</p></td>
    <td width='60'>TOTAL</td>
    <td width='10'></td>
    <td width='60'>POR PAGAR</td>
    <td width='60'>TRANSITO</td>
    <td width='60'>PAGADO</td>
    <td width='60'>ESTADO</td>
  </tr></thead>
  <?php
if(!empty($orden1)){$orden1 = $_REQUEST['orden1'];}	else {$orden1 = 'movimientos.nro_movimiento';}
if(!empty($orden2)){$orden2 = $_REQUEST['orden2'];} else {$orden2 = 'DESC';}

if(isset($_REQUEST['mostrar']))
	{
	$ope_sql = '';
	@$id_operacion = $_REQUEST['id_operacion'];
	if(!empty($id_operacion)){$ope_sql = "AND movimientos.id_operacion = $id_operacion ";}
		
	$dep_sql = '';
	@$id_departamento = $_REQUEST['id_departamento'];
	if(!empty($id_departamento)){$dep_sql = "AND movimientos.id_departamento = $id_departamento ";}
	
	$ben_sql = '';
	@$id_beneficiario = $_REQUEST['id_beneficiario'];
	if(!empty($id_beneficiario)){$ben_sql = "AND movimientos.id_beneficiario = $id_beneficiario ";}
	
	$con_sql = '';
	@$concepto = $_REQUEST['concepto'];
	if(!empty($concepto)){$ben_sql = "AND movimientos.concepto LIKE '%$concepto%' ";}
	
	@$fecha1 = $_REQUEST['fecha1']; if(empty($fecha1)){$fecha1 = sistema('periodo_inicio');}
	@$fecha2 = $_REQUEST['fecha2']; if(empty($fecha2)){$fecha2 = fecha_hoy();}
	
	$sql = "SELECT * FROM movimientos WHERE id_movimiento >0 $ope_sql $dep_sql $ben_sql $con_sql 
			AND movimientos.fecha_movimiento BETWEEN '$fecha1' AND '$fecha2'
			ORDER BY $orden1 $orden2";
	}
else
	{
	$sql = "SELECT * FROM movimientos ORDER BY fecha_movimiento";
	}

//echo "<strong>CODIGO SQL: </strong>".$sql."<br>";

$res = mysqli_query($bd,$sql);		

$cont= 0;
$cantidad = 0;
$suma_totales = 0; 
$suma_deuda = 0;
$suma_transito = 0;
$suma_pagado = 0;

while(@$movimiento=mysqli_fetch_array($res)){
	
$total_movimiento = total_movimiento($movimiento["id_movimiento"]);

$op = op($movimiento["id_operacion"]);

if($op=="CA"){$fondo_operacion = " style='color: green' ";}else {$fondo_operacion="";}

echo "<tbody><tr height='20'>
			<td align='center'>".$movimiento["id_movimiento"]."</td>
			<td align='center'>".fecha($movimiento["fecha_movimiento"],'corto')."</td>
			<td align='left' title='".operacion($movimiento["id_operacion"])." | ".nro_movimiento($movimiento["id_movimiento"])."'>
			<a href='../mod_movimientos/reg_movimiento_detalle1.php?id_movimiento=".$movimiento["id_movimiento"]."'  $fondo_operacion>
			<strong>".op($movimiento["id_operacion"])." ".$movimiento["nro_movimiento"]."</strong></a></td>
			<td align='left' title='".$movimiento["concepto"]."\n".beneficiario($movimiento["id_beneficiario"],'nombre')."'>
			".recortar_texto($movimiento["concepto"],60)."<br>".
			recortar_texto(beneficiario($movimiento["id_beneficiario"],'nombre'),60)."</td>
			<td align='right'>".moneda($total_movimiento['total_movimiento'],"SI")."</td>
			<td></td>
			<td align='right' bgcolor='#EAEAEA' style='color: red'><strong>".moneda(abs($total_movimiento['total_deuda']),"NO")."</strong></td>
			<td align='right' bgcolor='#EAEAEA' style='color: orange'><strong>".moneda(abs($total_movimiento['total_transito']),"NO")."</strong></td>
			<td align='right' bgcolor='#EAEAEA' style='color: green'><strong>".moneda(abs($total_movimiento['total_pagado']),"NO")."</strong></td>
			<td align='right' bgcolor='#EAEAEA' style='color: green'><strong>".$total_movimiento['estado']."</strong></td>
			</tr></thead>\n
			";
		
		if($op == 'ASIG' || $op == 'CA')
		{		
		$suma_totales += $total_movimiento['total_movimiento'];   	
		$suma_deuda += $total_movimiento['total_deuda'];   	
		$suma_transito += $total_movimiento['total_transito'];   	
		$suma_pagado += $total_movimiento['total_pagado'];
		}
		
		if($op == 'OP' || $op == 'CH')
		{		
		$suma_totales -= $total_movimiento['total_movimiento'];   	
		$suma_deuda -= $total_movimiento['total_deuda'];   	
		$suma_transito -= $total_movimiento['total_transito'];   	
		$suma_pagado -= $total_movimiento['total_pagado'];
		}
		
		@$cantidad++;
		};	
?>
  <tfoot><tr>
    <td colspan="3" align="left"><?php echo "<strong>".$cantidad. " MOVIMIENTOS</strong>"?></td>
    <td></td>
    <td align="right"><?php echo "<b>".moneda($suma_totales,"SI")."</b>" ?></td>
    <td></td>
    <td align="right"><?php echo "<b>".moneda($suma_deuda,"SI")."</b>" ?></td>
    <td align="right"><?php echo "<b>".moneda($suma_transito,"SI")."</b>" ?></td>
    <td align="right"><?php echo "<b>".moneda($suma_pagado,"SI")."</b>" ?></td>
    <td align="right"></td>
  </tr></tfoot>
</table>
</body> 
</html>
<?php timer_fin(); ?>