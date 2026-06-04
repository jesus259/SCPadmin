<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
timer_inicio();
$cont= 0;
$cantidad = 0;
$suma_movimientos = 0;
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
    <thead><tr><td colspan="2">LISTADO DE REQUISICIONES REALIZADAS</td></tr></thead>
    <tbody>
    <tr>
      <td width="902" align="center" class="espaciar">      
      <table width="100%"   >
          <tr>
            <td width="11%"  align="left"><strong>TIPO</strong></td>
            <td width="70%"  align="left"><p>
              <select name='tipo_req'>
                <option value='' selected>SELECCIONE UN TIPO...</option>
                <option value='MATERIAL'>MATERIAL</option>
                <option value='SERVICIO'>SERVICIO</option>
                </select>
            </p></td>
            </tr>
          <tr>
            <td  align="left"><strong>SOLICITANTE</strong></td>
            <td  align="left"><select name='id_departamento'>
              <option value='' selected>SELECCIONE UN DEPARTAMENTO...</option>
              <?php
				$sql = mysqli_query($bd,"SELECT * FROM departamentos ORDER BY departamento");
				while ($departamento=mysqli_fetch_object($sql))
					{
					echo "<option value='$departamento->id_departamento'>$departamento->departamento ($departamento->referencia)</option>";
					}
			?>
            </select></td>
          </tr>
          <tr>
            <td  align="left"><strong>CONCEPTO</strong></td>
            <td  align="left"><strong>
              <input name="concepto" type="text" id="concepto" maxlength="20" autocomplete="off"
              onKeyPress="return solo_letras(event)" size="60"/>
            </strong></td>
          </tr>
          <tr>
            <td  align="left"><strong>ESTADO</strong></td>
            <td  align="left"><select name='estado' id='estado'>
              <option value='' selected>SELECCIONE UN ESTADO...</option>
              <option value='EMITIDA'>EMITIDA</option>
              <option value='COMPROMETIDA'>COMPROMETIDA</option>
              <option value='ANULADA'>ANULADA</option>
            </select></td>
          </tr>
          <tr>
            <td  align="left"><strong>ENTRE LAS FECHAS</strong></td>
            <td  align="left"><strong>
              <input name="fecha1" type="text" id="fecha1" class="fecha"
               readonly onClick="displayCalendar(document.forms[0].fecha1,'yyyy-mm-dd',this)"/>
Y
<input name="fecha2" type="text" id="fecha2" class="fecha"
               readonly onClick="displayCalendar(document.forms[0].fecha2,'yyyy-mm-dd',this)"/>
            <img src="../images/calendario.png"  height="15"></strong></td>
          </tr>

        </table>
      </td>
      <td width="218" align="center" class="fondo_medio"><strong>ORDENAR POR<br>
          <br>
      </strong>
        <select name="orden1" id="orden1">
          <option value="nro_req" selected="selected">NUMERO DE REQUISICION</option>
        </select>
        <br>
        <br>
        <strong>
        <select name="orden2" id="orden2">
          <option value="ASC" selected="selected">ORDEN ASCENDENTE</option>
          <option value="DESC">ORDEN DESCENDENTE</option>
        </select>
        </strong> <br>
        <br>
        <input name="mostrar" type="submit"  id="mostrar" value="MOSTRAR REGISTROS" autofocus/></td>
    </tr>
    </tbody>
  </table>
</form>

<table width='100%'   align='center' class='tabla_lista'>
  <thead><tr>
    <td width='35'>NRO</td>
    <td width='80'>FECHA</td>
    <td width='100'><p align="left">TIPO</p></td>
    <td width='120'><p align="left">SOLICITANTE</p></td>
    <td><p align="left">CONCEPTO</p></td>
    <td width='10'>&nbsp;</td>
    <td width='80'>ESTADO</td>
  </tr></thead>
  <?php
if(!empty($orden1)){$orden1 = $_REQUEST['orden1'];}	else {$orden1 = 'requisiciones.id_req';}
if(!empty($orden2)){$orden2 = $_REQUEST['orden2'];} else {$orden2 = 'ASC';}

if(!empty($_REQUEST['tipo_req']))
	{$tipo_req_sql = "AND tipo_req = '".$_REQUEST['tipo']."'";}
else{$tipo_req_sql="";};

if(!empty($_REQUEST['id_departamento']))
	{$id_departamento_sql = "AND id_departamento = '".$_REQUEST['id_departamento']."'";}
else{$id_departamento_sql = "";};

if(!empty($_REQUEST['concepto']))
	{$concepto_sql = "AND concepto LIKE '%".$_REQUEST['concepto']."%'";}
else{$concepto_sql = "";};

$sql = "SELECT * FROM requisiciones
		WHERE id_req >= 0
		$tipo_req_sql
		$id_departamento_sql
		$concepto_sql
		ORDER BY $orden1 $orden2";

//echo "<strong>CODIGO SQL: </strong>".$sql."<br>";

$res = mysqli_query($bd,$sql);			   
				   
while(@$row=mysqli_fetch_array($res)){
echo "<tbody><tr height='20'>
			<td align='center'>".$row["id_req"]."</td>
			<td align='center'>".fecha($row["fecha_req"],'corto')."</td>
			<td align='left'><a href='reg_req_det1.php?id_req=".$row["id_req"]."'>
			<strong>".$row["tipo_req"]." | ".$row["nro_req"]."</strong></a></td>
			<td align='left'>".departamento($row["id_departamento"], 'referencia')."</td>
			<td align='left' title='".$row["concepto"]."'>".recortar_texto($row["concepto"],90)."</td>
			<td align='center'></td>
			<td align='center'><b>".$row["estado"]."</b></td>
			</tr></tbody>\n
			";
		@$cantidad++;
		};
?>
  <tfoot><tr>
    <td colspan="7"><?php echo "<strong>".$cantidad. " REGISTROS</strong>"?></td>
  </tr></tfoot>
</table>
</body> 
</html>
<?php timer_fin(); ?>