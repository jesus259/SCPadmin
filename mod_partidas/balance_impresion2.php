<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
$time_start = microtime(true);

$fecha_inicio = @$_REQUEST['fecha_inicio'];
$fecha_cierre = @$_REQUEST['fecha_cierre'];
$act = (@$_REQUEST['act']) ? $_REQUEST['act'] : "XX";
$par = (@$_REQUEST['par']) ? $_REQUEST['par'] : "XXX";
$gen = (@$_REQUEST['gen']) ? $_REQUEST['gen'] : "XX";
$esp = (@$_REQUEST['esp']) ? $_REQUEST['esp'] : "XX";
$sub = (@$_REQUEST['sub']) ? $_REQUEST['sub'] : "XX";

$cod_partida = $act.".".$par.".".$gen.".".$esp.".".$sub;

$partida = strtoupper(@$_REQUEST['partida']);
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
<table width="100%"    align="center">
  <tr>
    <td width="6%"><img src="../entidad/logo_izq.jpg"  height="80"></td>
    <td width="54%" align="center"><strong>REPUBLICA BOLIVARIANA DE VENEZUELA<br>
        <?php echo sistema('razon_social') ;?><br>
        <?php echo sistema('ciudad') ;?>, EDO.<?php echo sistema('estado') ;?><br>
ADMINISTRACION<br>
RIF: <?php echo sistema('rif') ;?></strong></td>
    <td width="33%" align="center"><table width="90%" class="bordes">
      <tr>
        <td colspan="2" align="center" bgcolor="#CCCCCC"><strong>BALANCE PRESUPUESTARIO</strong></td>
      </tr>
      <tr>
        <td width="50%">FECHA INCIO</td>
        <td width="50%" align="right"><?php echo fecha($fecha_inicio,'corto'); ?></td>
      </tr>
      <tr>
        <td>FECHA CIERRE</td>
        <td align="right"><?php echo fecha($fecha_cierre,'corto'); ?></td>
      </tr>
      <tr>
        <td>CODIGO PARTIDA</td>
        <td align="right"><?php echo $cod_partida; ?></td>
      </tr>
      <tr>
        <td>DESCRIPCION PARTIDA</td>
        <td align="right"><?php echo $partida; ?></td>
      </tr>
    </table></td>
    <td width="7%"><img src="../entidad/logo_der.jpg"  height="80"></td>
  </tr>
</table>
<br>
<table width='100%'   align='center' class='tabla_lista'>
  <thead><tr>
    <td><b>CODIGO</b></td>
    <td><b>PARTIDA</b></td>
    <td align="right">ASIG.</td>   
    <td align="right">MOD.</td>
    <td align="right">ASIG. TOTAL</td>
    <td align="right">COMP.</td>
    <td align="right">CAUSADO</td>
    <td align="right">PAGADO</td>
    <td align="right">DISPONIBLE</td>
  </tr></thead>
<?php
@$orden = $_REQUEST['orden'];
if(empty($_REQUEST['orden'])){$orden = " ORDER BY cod_partida ASC ";}

@$partida = $_REQUEST['partida']; @$partida_sql = '';
if(!empty($partida)){$partida_sql = " AND partidas.partida LIKE '%$partida%' ";}
	
@$act = $_REQUEST['act']; @$act_sql = '';
if(!empty($act)){$act_sql = " AND substring(cod_partida,1,2) = $act ";}
	
@$par = $_REQUEST['par']; @$par_sql = '';
if(!empty($par)){$par_sql = " AND substring(cod_partida,3,3) = $par ";}
	
@$gen = $_REQUEST['gen']; @$gen_sql = '';
if(!empty($gen)){$gen_sql = " AND substring(cod_partida,6,2) = $gen ";}

@$esp = $_REQUEST['esp']; @$esp_sql = '';
if(!empty($esp)){$esp_sql = " AND substring(cod_partida,8,2) = $esp ";}
	
@$sub = $_REQUEST['sub']; @$sub_sql = '';
if(!empty($sub)){$sub_sql = " AND substring(cod_partida,10,2) = $sub ";}

$sql = "SELECT * FROM partidas WHERE 1
		$act_sql $par_sql $gen_sql $esp_sql $sub_sql $partida_sql
		$orden";

//echo "<strong>CODIGO SQL: </strong>".$sql."<br>";

$res = mysqli_query($bd,$sql);		
  			
@$cantidad = 0;

@$suma_asignacion = 0;
@$suma_modificaciones = 0;
@$suma_asignacion_total = 0;
@$suma_causado = 0;
@$suma_disponible = 0;			
	   
while(@$partida=mysqli_fetch_array($res))
{
	$asignacion = modificaciones($partida["id_partida"],"ASIGNACION",$fecha_inicio,$fecha_cierre);
	$modificacion = modificaciones($partida["id_partida"],"MODIFICACION",$fecha_inicio,$fecha_cierre);
	$asignacion_total = redondear($asignacion + $modificacion);
	$causado = modificaciones($partida["id_partida"],"PAGO",$fecha_inicio,$fecha_cierre);
	$disponible = redondear($asignacion_total + $causado);
	
	if($partida['tipo']!='RETENCION')
		{
		echo "<tbody><tr height='20' >
				<td align='center' style='font-size:9px'>".formato_cod_partida($partida["cod_partida"])."</td>
				<td style='font-size:9px' align='left' title='".$partida["partida"]."'>".recortar_texto($partida["partida"],50)."</td>
				<td style='font-size:9px' align='right'>".moneda(abs($asignacion),"NO")."</td>
				<td style='font-size:9px' align='right'>".moneda($modificacion,"NO")."</td>
				<td style='font-size:9px' align='right'>".moneda(abs($asignacion_total),"NO")."</td>
				<td style='font-size:9px' align='right'>".moneda(abs($causado),"NO")."</td>
				<td style='font-size:9px' align='right'>".moneda(abs($causado),"NO")."</td>
				<td style='font-size:9px' align='right'>".moneda(abs($causado),"NO")."</td>
				<td style='font-size:9px' align='right'>".moneda(abs($disponible),"NO")."</td>
				</tr></tbody>\n";
			$cantidad++;		
		}			
	$suma_asignacion = $suma_asignacion + $asignacion;
	$suma_modificaciones = $suma_modificaciones + $modificacion;
	$suma_asignacion_total = $suma_asignacion_total + $asignacion_total;
	$suma_causado = $suma_causado + $causado;
	$suma_disponible = $suma_disponible + $disponible;
};
?>
  <tfoot><tr>
    <td colspan="2"><p align='left'><?php echo "<strong>".$cantidad. " REGISTROS</strong>"?></td>
    <td align="right"><?php echo moneda(abs($suma_asignacion),"NO") ?></td>
    <td align="right"><?php echo moneda(abs($suma_modificaciones),"NO") ?></td>
    <td align="right"><?php echo moneda(abs($suma_asignacion_total),"NO") ?></td>
    <td align="right"><?php echo moneda(abs($suma_causado),"NO") ?></td>
    <td align="right"><?php echo moneda(abs($suma_causado),"NO") ?></td>
    <td align="right"><?php echo moneda(abs($suma_causado),"NO") ?></td>
    <td align="right"><?php echo moneda(abs($suma_disponible),"NO") ?></td>
  </tr><tfoot>
</table>
</body> 
</html>