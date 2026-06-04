<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
timer_inicio();

$cont= 0;
$cantidad = 0;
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
    <thead><tr><td colspan="2">LISTADO DE ORDENES REGISTRADAS</td></tr></thead>
    <tbody><tr>
      <td width="884" align="center" class="espaciar">
      <table width="100%"   >
          <tr>
              <td  align="left"><strong>TIPO</strong></td>
              <td width="81%"  colspan="3" align="left"><select name='tipo'>
                <option value='' selected>SELECCIONE UN TIPO...</option>
                <option value='MATERIAL'>MATERIAL</option>
                <option value='SERVICIO'>SERVICIO</option>
              </select></td>
            </tr>
          <tr>
            <td width="19%"  align="left"><strong>SOLICITANTE</strong></td>
            <td  colspan="3" align="left">
              <select name='id_departamento'>
                <option value='' selected>SELECCIONE UN DEPARTAMENTO...</option>
                <?php
				$sql = mysqli_query($bd,"SELECT * FROM departamentos ORDER BY departamento");
				while ($departamento=mysqli_fetch_object($sql))
					{
					echo "<option value='$departamento->id_departamento'>$departamento->departamento ($departamento->referencia)</option>";
					}
			?>
              </select>
              </td>
          </tr>
          <tr>
            <td  align="left"><strong>PROVEEDOR</strong></td>
            <td  colspan="3" align="left"><select name='id_beneficiario' required>
              <option value='' selected>SELECCIONE UN BENEFICIARIO...</option>
              <?php
            opciones_beneficiarios('PROVEEDOR', 'PROVEEDORES');
          ?>
            </select></td>
          </tr>
          <tr>
            <td  align="left"><strong>CONCEPTO</strong></td>
            <td  colspan="3" align="left"><strong>
              <input name="apellidos" type="text" id="apellidos" maxlength="20" onKeyPress="return solo_letras(event)" size="40"/>
            </strong></td>
          </tr>
          <tr>
            <td  align="left"><strong>ESTADO</strong></td>
            <td  colspan="3" align="left"><select name='estado' id='estado'>
              <option value='' selected>SELECCIONE UN ESTADO...</option>
              <option value='EMITIDA'>EMITIDA</option>
              <option value='COMPROMETIDA'>COMPROMETIDA</option>
              <option value='ANULADA'>ANULADA</option>
            </select></td>
          </tr>
          <tr>
            <td  align="left"><strong>ENTRE LAS FECHAS</strong></td>
            <td  colspan="3" align="left"><strong>
              <input name="fecha1" type="text" id="fecha1" class="fecha"
              readonly onClick="displayCalendar(document.forms[0].fecha1,'yyyy-mm-dd',this)"/>
Y
<input name="fecha2" type="text" id="fecha2"  class="fecha"
readonly onClick="displayCalendar(document.forms[0].fecha2,'yyyy-mm-dd',this)"/>
            <span class="espaciar_row"><img src="../images/calendario.png"  height="15"></span></strong></td>
          </tr>
        </table>
      </td>
      <td width="219" align="center" class="fondo_medio"><strong>ORDENAR POR<br>
          <br>
      </strong>
        <select name="orden" id="orden3">
          <option value="nro_orden" selected="selected">NUMERO DE ORDEN</option>
        </select>
        <strong> <br>
        <br>
        <select name="orden3" id="orden4">
          <option value="ASC" >ORDEN ASCENDENTE</option>
          <option value="DESC" selected="selected">ORDEN DESCENDENTE</option>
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
    <td width='110'><p align="left">ORDEN</p></td>
    <td width='110'><p align="left">REQUISICION</p></td>
    <td width='110'><p align="left">SOLICITANTE</p></td>
    <td width='212'><p align="left">PROVEEDOR</p></td>
    <td width='452'><p align="left">CONCEPTO</p></td>
    <td width='10'>&nbsp;</td>
    <td width='85'>ESTADO</td>
  </tr></thead>
  <?php
if(!empty($orden1)){$orden1 = $_REQUEST['orden1'];}	else {$orden1 = 'requisiciones.fecha_orden';}
if(!empty($orden2)){$orden2 = $_REQUEST['orden2'];} else {$orden2 = 'ASC';}

if(isset($_REQUEST['mostrar']))
	{
	$ope_sql = '';
	@$id_operacion = $_REQUEST['id_operacion'];
	if(!empty($id_operacion)){$ope_sql = "AND movimientos.id_operacion LIKE '%$id_operacion%'";}
		
	$dep_sql = '';
	@$id_departamento = $_REQUEST['id_departamento'];
	if(!empty($id_departamento)){$dep_sql = "AND movimientos.id_departamento LIKE '%$id_departamento%'";}
	
	$ben_sql = '';
	@$id_beneficiario = $_REQUEST['id_beneficiario'];
	if(!empty($id_beneficiario)){$ben_sql = "AND movimientos.id_beneficiario = $id_beneficiario";}
	
	$sql = "SELECT * FROM requisiciones WHERE estado = 'COMPROMETIDA' AND $ope_sql $dep_sql $ben_sql ORDER BY $orden1 $orden2";
	}
else
	{
	$sql = "SELECT * FROM requisiciones WHERE estado = 'COMPROMETIDA' ORDER BY $orden1 $orden2";
	}

//echo "<strong>CODIGO SQL: </strong>".$sql."<br>";

$res = mysqli_query($bd,$sql);			   
				   
while(@$row=mysqli_fetch_array($res)){

echo "<tbody><tr height='20'>
			<td align='center'>".$row["id_req"]."</td>
			<td align='center'>".fecha($row["fecha_orden"],'corto')."</td>
			<td align='left'><a href='reg_orden_det1.php?id_req=".$row["id_req"]."'>
			<strong>".tipo_orden_req($row["tipo_req"])." Nro ".$row["nro_orden"]."</strong></a></td>
			<td align='left'><a href='../mod_requisiciones/reg_req_det1.php?id_req=".$row["id_req"]."'>
			<strong>".$row["tipo_req"]." Nro ".$row["nro_req"]."</strong></a></td>
			<td align='left'>".departamento($row["id_departamento"], 'referencia')."</td>
			<td align='left'>".recortar_texto(beneficiario($row["id_beneficiario"], 'nombre'),30)."</td>
			<td align='left' title='".$row['concepto']."'>".recortar_texto($row["concepto"],50)."</td>
			<td align='center'></td>
			<td align='center'><b>".$row["estado"]."</b></td>
			</tr></tbody>\n
			";  	
		@$cantidad++;
		};
?>
  <tfoot><tr>
    <td colspan="9"><?php echo "<strong>".$cantidad. " REGISTROS</strong>"?></td>
  </tr></tfoot>
</table>
</body> 
</html>
<?php timer_fin(); ?>