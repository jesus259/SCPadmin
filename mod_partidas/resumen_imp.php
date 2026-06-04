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

<form class="no-print" action="#" method="POST" name="formulario" id="formulario" onSubmit="return val_fechas()">
  <table width="100%"   align="center" class="tabla_filtro">
    <thead><tr>
      <td colspan="2">RESUMEN DE IMPUTACION PRESUPUESTARIA</td>
    </tr></thead>
    <tbody><tr>
      <td width="856" align="center" class="espaciar">      
      <table width="100%"   >
          <tr>
              <td width="76%"  align="left">
              <table width="100%"   >
                  <tr>
                    <td colspan="7">&nbsp;</td>
                  </tr>
                  <tr>
                    <td colspan="7"><strong>ENTRE LAS FECHAS</strong><strong>&nbsp;&nbsp;
                        <input name="fecha_inicio" type="text" id="fecha_inicio" readonly class="fecha"
             value="<?php echo sistema('periodo_inicio');?>"
              onClick="displayCalendar(document.forms[0].fecha_inicio,'yyyy-mm-dd',this)"/>
&nbsp;&nbsp;Y&nbsp;&nbsp;
<input name="fecha_cierre" type="text" id="fecha_cierre" readonly class="fecha"
              value="<?php echo sistema('periodo_cierre');?>" 
               onClick="displayCalendar(document.forms[0].fecha_cierre,'yyyy-mm-dd',this)"/>
                    <span class="espaciar_row"><img src="../images/calendario.png"  height="15"></span></strong></td>
                  </tr>
                </table></td>
          </tr>
      </table>
      </td>
    </tr></tbody>
  </table>
</form>
<tr>
    <td colspan="4" align="center">
    <table width="100%"  align="center">
  <tr>
    <td width="100" rowspan="2" align="center"><img src="../entidad/logo_izq.jpg" height="80"></td>
    <td width="379" rowspan="2" align="center"><strong>REPUBLICA BOLIVARIANA DE VENEZUELA<br>
      <?php echo sistema('razon_social') ;?><br>
      <?php echo sistema('ciudad') ;?>, EDO.<?php echo sistema('estado') ;?><br>
    ADMINISTRACIÓN<br>
    RIF: <?php echo sistema('rif') ;?></strong></td>
    <td width="184" align="center" style="border: 1px solid #000; background-color:#CCC">
    <p style="text-align: center; font-size: 16px; font-weight:bold"><?php echo "Resumen de ejecución presupuestaria";?></p></td>
    <td width="121" rowspan="2" align="center"><img src="../entidad/logo_der.jpg"  height="80"></td>
  </tr>
  <tr>
    <td align="center" style="border: 1px solid #000">
    <p style="text-align: center; font-size: 15px; font-weight:bold">
    <?php echo "PERIODO: ".sistema('periodo');?>
    </p>
    </td>
  </tr>
    </table></td>
  </tr>
  <br>
<?php
$descripciones = [
    "401" => "GASTOS PERSONAL",
    "402" => "MATERIALES, SUMINISTROS Y MERCANCIAS",
    "403" => "SERVICIOS NO PERSONALES",
    "404" => "ACTIVOS REALES",
    "407" => "TRANSFERENCIAS Y DONACIONES",
    "408" => "OTROS GASTOS",
    "411" => "DISMINUCION DE PASIVOS"
];

$consulta="SELECT SUBSTRING(p.cod_partida,3,3) AS grupo,
                      SUM(CASE WHEN o.tipo = 'ASIGNACION' THEN md.monto ELSE 0 END) AS asignacion,
                      SUM(CASE WHEN o.tipo = 'MODIFICACION' AND md.monto < 0 THEN md.monto ELSE 0 END) AS negativos,
                      SUM(CASE WHEN o.tipo = 'MODIFICACION' AND md.monto > 0 THEN md.monto ELSE 0 END) AS positivos,
                      SUM(CASE WHEN o.tipo = 'PAGO' THEN md.monto ELSE 0 END) AS causado,
                      SUM(CASE WHEN o.tipo = 'PAGADO' THEN md.monto ELSE 0 END) AS pagado
               FROM partidas p
               LEFT JOIN movimientos_detalles md ON p.id_partida = md.id_partida
               LEFT JOIN movimientos m ON md.id_movimiento = m.id_movimiento
               LEFT JOIN operaciones o ON m.id_operacion = o.id_operacion
               WHERE m.estado_mov != 'ANULADA'
                 AND CAST(SUBSTRING(p.cod_partida,3,3) AS UNSIGNED) > 400
               GROUP BY grupo
               ORDER BY grupo ASC";

$resResumen = mysqli_query ($bd, $consulta);

// Compromisos por grupo
$sqlComp = "SELECT SUBSTRING(p.cod_partida,3,3) AS grupo,
                   SUM(rd.precio) AS comprometido
            FROM requisiciones_detalles rd
            JOIN partidas p ON rd.id_partida = p.id_partida
            WHERE rd.imp_pres = 'SI'
            GROUP BY grupo";
$resComp = mysqli_query($bd, $sqlComp);
$compromisos = [];
while($rowC = mysqli_fetch_assoc($resComp)) {
    $compromisos[$rowC['grupo']] = $rowC['comprometido'];
}

echo "<table border='1' cellspacing='0' cellpadding='5' align='center' class='tabla_lista' width='100%'>
        <thead>
          <tr>
            <th>Partida General</th>
            <th>Descripción</th>
            <th>Asignacion Inicial</th>
			<th>Modificaciones (-)</th>
            <th>Modificaciones (+)</th>
            <th>Total Presupuesto Aju.</th>
            <th>Comprometido</th>
            <th>Causado</th>
            <th>Pagado</th>
            <th>Disponibilidad</th>
          </tr>
        </thead>
        <tbody>";

$totalTiempo1 = 0;
$totalTiempo2 = 0;
$totalTiempo3 = 0;
$Disponibilidad = 0;
$totalAsignacion = 0;
$totalnegativos = 0;
$totalpositivos = 0;
$totalPresupuesto = 0;

while($row = mysqli_fetch_assoc($resResumen)) {
    $grupo = $row['grupo'];
    $descripcion = isset($descripciones[$grupo]) ? $descripciones[$grupo] : "SIN DESCRIPCIÓN";
    $asignacion = $row['asignacion'];
    $causado = $row['causado'];
    $pagado = $row['pagado'];
    $comprometido = isset($compromisos[$grupo]) ? $compromisos[$grupo] : 0;
	$negativos = $row['negativos'];
    $positivo = $row['positivos'];
	$positivos = $positivo + $negativos;

    // Disponibilidad según tu lógica
    $disponible = $asignacion + $row['positivos'] + $row['negativos'] + $causado - $comprometido;
	
	$tiempo1 = $comprometido - $causado;
	$tiempo2 = $causado;
	$tiempo3 = $causado;
	
	$totalPresupuestos = $positivos + $asignacion;

    echo "<tr>
            <td align='center'>".$grupo."</td>
            <td align='left'>".$descripcion."</td>
            <td align='right'>".moneda($asignacion,"NO")."</td>
			<td align='right'>".moneda(abs($negativos),"NO")."</td>
            <td align='right'>".moneda($positivos,"NO")."</td>
            <td align='right'>".moneda($totalPresupuestos,"NO")."</td>
            <td align='right'>".moneda($tiempo1,"NO")."</td>
            <td align='right'>".moneda($tiempo2,"NO")."</td>
            <td align='right'>".moneda($tiempo3,"NO")."</td>
            <td align='right'>".moneda($disponible,"NO")."</td>
          </tr>";

    // Acumuladores globales
    $totalTiempo1 += $tiempo1;
    $totalTiempo2 += $tiempo2;
    $totalTiempo3 += $tiempo3;
	$Disponibilidad += $disponible;
	$totalAsignacion += $asignacion;
	$totalpositivos += $positivos;
	$totalnegativos += $negativos;
	$totalPresupuesto += $totalPresupuestos;
	
}

// Fila de totales
echo "<tr style='font-weight:bold; background:#c1c1c1;'>
        <td align='center'>TOTAL</td>
        <td align='right'></td>
        <td align='right'>".moneda($totalAsignacion,"NO")."</td>
        <td align='right'>".moneda($totalnegativos,"NO")."</td>
        <td align='right'>".moneda($totalpositivos,"NO")."</td>
        <td align='right'>".moneda($totalPresupuesto,"NO")."</td>
        <td align='right'>".moneda($totalTiempo1,"NO")."</td>
        <td align='right'>".moneda($totalTiempo2,"NO")."</td>
        <td align='right'>".moneda($totalTiempo3,"NO")."</td>
        <td align='right'>".moneda($Disponibilidad,"NO")."</td>
      </tr>";

echo "</tbody></table>";
?>
<br>
<hr>
<br>
<table width="70%"   style="border-collapse:collapse; margin-left: 17%;">
     <tr valign="bottom" style="font-size:10px; border: 1px solid #000">
    <td width="35%" align="center" style="border: 1px solid #000"><p><strong>ADMINISTRACIÓN</strong><br>
      <br>
      ___________________<br>
        <?php //echo configuracion('firma_admon') ?><br>
FECHA:   ___ / ___ / ___ <br>
    </p></td>
    <td width="35%" align="center" style="border: 1px solid #000"><?php echo sistema('cargo_principal') ?><br>
      <br>
      ___________________<br>
      <?php echo configuracion('firma_principal') ?><br>      FECHA:   ___ / ___ / ___ </td>
	</tr>
</table>
</body> 
</html>
<?php timer_fin(); ?>