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
    <thead><tr>
      <td colspan="2">BALANCE GENERAL</td>
    </tr></thead>
    <tbody><tr>
      <td width="856" align="center" class="espaciar">      
      <table width="100%"   >
          <tr>
              <td width="76%"  align="left">
              <table width="100%"   >
                <tr>
                    <td width="30"><strong>ACT</strong></td>
                    <td width="30"><strong>PAR</strong></td>
                    <td width="30"><strong>GEN</strong></td>
                    <td width="30"><strong>ESP</strong></td>
                    <td width="30"><strong>SUB</strong></td>
                    <td width="20">&nbsp;</td>
                    <td width="350"><strong>DESCRIPCION DE PARTIDA</strong></td>
                </tr>
                  <tr>
                    <td><strong>
                    <input name="act" type="text" maxlength="2" onKeyPress="return solo_numeros(event)" autocomplete="off" style="text-align:center; width: 30px"/>
                    </strong></td>
                    <td><strong>
                      <input name="par" type="text" maxlength="3" onKeyPress="return solo_numeros(event)" autocomplete="off" style="text-align:center; width: 30px"/>
                    </strong></td>
                    <td><strong>
                      <input name="gen" type="text" maxlength="2" onKeyPress="return solo_numeros(event)" autocomplete="off" style="text-align:center; width: 30px"/>
                    </strong></td>
                    <td><strong>
                      <input name="esp" type="text" maxlength="2" onKeyPress="return solo_numeros(event)" autocomplete="off" style="text-align:center; width: 30px"/>
                    </strong></td>
                    <td><strong>
                      <input name="sub" type="text" maxlength="2" onKeyPress="return solo_numeros(event)" autocomplete="off" style="text-align:center; width: 30px"/>
                    </strong></td>
                    <td>&nbsp;</td>
                    <td><strong>
                    <input name="partida" type="text" style="width: 300px" autocomplete="off"/>
                    </strong></td>
                  </tr>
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
      <td width="264" align="center" class="espaciar fondo_medio"><strong>ORDENAR POR<br>
          <br>
      </strong><strong>
      <select name="orden" id="orden">
        <option value=" ORDER BY cod_partida ASC " selected="selected">CODIGO DE PARTIDA (ASC)</option>
        <option value=" ORDER BY cod_partida DESC ">CODIGO DE PARTIDA (DESC)</option>
        <option value=" ORDER BY partida ASC ">DESCRIPCION DE PARTIDA (ASC)</option>
        <option value=" ORDER BY partida DESC ">DESCRIPCION DE PARTIDA (DESC)</option>
      </select>
      <br>
      <br>
      <input name="mostrar" type="submit"  id="mostrar" value="MOSTRAR REGISTROS" autofocus/>
      </strong></td>
    </tr></tbody>
  </table>
</form>
<table width='100%'   align='center' class='tabla_lista'>
  <thead><tr>
    <td>CODIGO</td>
    <td>PARTIDA</td>
    <td align="right">ASIGNACION</td>   
    <td align="right">MODIFICACIONES</td>
    <td align="right">ASIG. TOTAL</td>
    <td align="right">COMPROMETIDO</td>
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

$fecha_inicio = @$_REQUEST['fecha_inicio'];
$fecha_cierre = @$_REQUEST['fecha_cierre'];

$sql = "SELECT * FROM partidas WHERE partidas.tipo = 'RETENCION'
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
	   
while(@$partida=mysqli_fetch_array($res)){
	
$asignacion = modificaciones($partida["id_partida"],"ASIGNACION",$fecha_inicio,$fecha_cierre);
$modificacion = modificaciones($partida["id_partida"],"MODIFICACION",$fecha_inicio,$fecha_cierre);
$asignacion_total = redondear($asignacion + $modificacion);
$causado = modificaciones($partida["id_partida"],"PAGO",$fecha_inicio,$fecha_cierre);
$disponible = redondear($asignacion_total + $causado);

echo "<tbody><tr height='20'>
			<td align='center'><a href='analisis_partida.php?id_partida=".$partida["id_partida"]."'>".formato_cod_partida($partida["cod_partida"])."</a></td>
			<td align='left' title='".$partida["partida"]."'>".recortar_texto($partida["partida"],35)."</td>
			<td align='right'>".moneda(abs($asignacion),"NO")."</td>
			<td align='right'>".moneda(abs($modificacion),"NO")."</td>
			<td align='right'>".moneda(abs($asignacion_total),"NO")."</td>
			<td align='right'>".moneda(abs($causado),"NO")."</td>
			<td align='right'>".moneda(abs($causado),"NO")."</td>
			<td align='right'>".moneda(abs($causado),"NO")."</td>
			<td align='right'>".moneda(abs($disponible),"NO")."</td>
			</tr></tbody>\n
			";
		$suma_asignacion = $suma_asignacion + $asignacion;
		$suma_modificaciones = $suma_modificaciones + $modificacion;
		$suma_asignacion_total = $suma_asignacion_total + $asignacion_total;
		$suma_causado = $suma_causado + $causado;
		$suma_disponible = $suma_disponible + $disponible;
		
		$cantidad++;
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
  </tr></tfoot>
</table>
</body> 
</html>
<?php timer_fin(); ?>