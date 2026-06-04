<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
timer_inicio();
//VALORES PREVIOS
@$id_banco = $_REQUEST['id_banco'];
$totales_banco = totales_banco($id_banco);
if(empty($_REQUEST['fecha1'])){$fecha1=sistema('periodo_inicio');}else{$fecha1=$_REQUEST['fecha1'];};
if(empty($_REQUEST['fecha2'])){$fecha2=fecha_hoy();}else{$fecha2=$_REQUEST['fecha2'];};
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
      <td>RELACION  DE PAGOS</td>
    </tr></thead>
    <tbody><tr>
      <td align="center" class="espaciar"> 
      <table width="100%"   >
          <tr>
            <td width="3" align="left">&nbsp;</td>
            <td width="176"  align="left"><strong>BANCOS</strong></td>
            <td width="771"  align="left"><p>             
              <?php
			// SELECT DE BANCOS ------------------------------------------------------------------------------------------
			echo "<SELECT name='id_banco'>";
			
			// INICIO VALOR PREVIO
			@$id_banco = $_REQUEST['id_banco'];
			if(!empty($id_banco))
				{
				$banco = bancos($id_banco,'banco');
				$nro_cuenta = bancos($id_banco,'nro_cuenta');
				echo "<option value='$id_banco' selected>$banco ($nro_cuenta)</option>";
				}
			echo "<option value=''>TODOS</option>";
			
			// SQL DE BANCOS
			$sql = mysqli_query($bd,"SELECT * FROM bancos ORDER BY id_banco");
			
			// RELLENADO DE FILAS				
			while($banco=mysqli_fetch_object($sql))
				{
				echo "<option value='$banco->id_banco'>$banco->banco ($banco->nro_cuenta)</option>";
				}
			echo "</SELECT>";
			//FIN DE SELECT BANCOS  ------------------------------------------------------------------------------------------
			?>
            	</p></td>
            <td colspan="2" align="center"><select name="orden1" id="orden1">
              <option value="pagos.fecha_emision" selected="selected">FECHA DE EMISION</option>
              </select>
              <strong>
                <select name="orden2" id="orden2">
                  <option value="ASC" selected="selected">ASC</option>
                  <!-- &#9650 -->
                  <option value="DESC">DESC</option>
                  <!-- &#9660 -->
                </select>
              </strong></td>
          </tr>
          <tr>
            <td align="left">&nbsp;</td>
            <td  align="left"><strong>TIPO </strong></td>
            <td align="left"><?php
			// SELECT TIPOS DE PAGO ------------------------------------------------------------------------------------<
			echo "<SELECT name='tipo'>";
			
			// INICIO VALOR PREVIO
			@$tipo = $_REQUEST['tipo'];
			if(!empty($tipo))
				{
				echo "<option value='$tipo' selected>$tipo</option>";
				}
			echo "<option value=''>TODOS</option>";			
			echo "<option value='SALDO INICIAL'>SALDO INICIAL</option>";
			echo "<option value='TRANSFERENCIA'>TRANSFERENCIA</option>";	
			echo "<option value='CHEQUE'>CHEQUE</option>";	
			echo "<option value='COMISION'>COMISION</option>";	
			echo "<option value='INTERES'>INTERES</option>";	
			echo "</SELECT>";
			//FIN DE SELECT TIPOS DE PAGO ------------------------------------------------------------------------------------<
        	?></td>
            <td width="120" rowspan="3" align="center" class="oscurecer">
              <strong>FILTRAR</strong><br>
              <a href="#" onClick="document.getElementById('formulario').submit()">
              <img src="../images/iconos/ico_filtro.png" width="50px"></a></td>
            <td width="120" rowspan="3" align="center" class="oscurecer">
            <strong>SIN FILTRO</strong><br><a href="lis_pagos.php">
            <img src="../images/iconos/ico_filtro_no.png"  width="50px"></a></td>
          </tr>
          <tr>
            <td align="left">&nbsp;</td>
            <td  align=""><strong> ESTADO</strong></td>
            <td><?php
				// SELECT DE ESTADOS DE PAGO------------------------------------------------------------------------------------<
				echo "<SELECT name='estado'>";
				
				// INICIO VALOR PREVIO
				@$estado = $_REQUEST['estado'];
				if(!empty($estado))
					{
					echo "<option value='$estado' selected>$estado</option>";
					}
				echo "<option value=''>TODOS</option>";	
				echo "<option value='TRANSITO'>TRANSITO</option>";
				echo "<option value='ANULADO / REVERSADO'>ANULADO / REVERSADO</option>";		
				echo "<option value='PAGADO'>PAGADO / DEBITADO</option>";
				echo "<option value='ABONADO'>ABONADO</option>";				
				echo "</SELECT>";			
				//FIN DE SELECT TIPOS DE PAGO ------------------------------------------------------------------------------------<
			  ?></td>
          </tr>
          <tr>
            <td align="left">&nbsp;</td>
            <td  align="left"><strong>ENTRE LAS FECHAS</strong></td>
            <td align=""><strong>
              <input name="fecha1" type="text" id="fecha1" value="<?php echo $fecha1; ?>" class="fecha"
              readonly onClick="displayCalendar(document.forms[0].fecha1,'yyyy-mm-dd',this)"/>
              <?php echo "&nbsp;&nbsp;Y&nbsp;&nbsp;"; ?>
              <input name="fecha2" type="text" id="fecha2" value="<?php echo $fecha2;?>" class="fecha"
              readonly onClick="displayCalendar(document.forms[0].fecha2,'yyyy-mm-dd',this)"/>
              <span class="espaciar_row"><img src="../images/calendario.png"  height="15"></span></strong></td>
          </tr>
        </table>
      </td>
    </tr></tbody>
  </table>
</form>
<table width='100%'  align='center' class='tabla_lista'>
  <thead><tr>
    <td>EMISION</td>
    <td><p align="left">MOV</p></td>
    <td><p align="left">DESCRIPCION</p></td>
    <td><p align="left">BANCO</p></td>
    <td><p align="left">TIPO</p></td>
    <td><p align="left">REFERENCIA</p></td>
    <td><p align="center">MONTO</p></td>
    <td><p align="center">ESTADO</p></td>
    <td> COBRO</td>
    <td></td>
  </tr></thead>
  <?php
		
	@$id_banco = $_REQUEST['id_banco']; @$ban_sql; 
	empty($id_banco) ? $ban_sql = "" : $ban_sql = " AND pagos.id_banco = $id_banco " ;		
		
	@$id_beneficiario = $_REQUEST['id_beneficiario']; @$ben_sql;
	empty($id_beneficiario) ? $ben_sql = "": $ben_sql = " AND movimientos.id_beneficiario = $id_beneficiario ";
	
	@$tipo = $_REQUEST['tipo']; @$tipo_sql;
	empty($tipo) ? $tipo_sql = "": $tipo_sql = " AND pagos.tipo = '$tipo' ";
	
	@$estado = $_REQUEST['estado']; @$est_sql;
	empty($estado) ? $est_sql = "": $est_sql = " AND pagos.estado = '$estado' ";		
	
	@$fecha1 = $_REQUEST['fecha1']; if(empty($fecha1)){$fecha1 = sistema('periodo_inicio');}
	@$fecha2 = $_REQUEST['fecha2']; if(empty($fecha2)){$fecha2 = fecha_hoy();}
	@$periodo_sql = " AND pagos.fecha_emision BETWEEN '$fecha1' AND '$fecha2' ";
	
	@$orden1 = $_REQUEST['orden1']; if(empty($orden1)){$orden1 = 'pagos.fecha_emision, pagos.id_pago';}
	@$orden2 = $_REQUEST['orden2']; if(empty($orden2)){$orden2 = 'ASC';}
		
	$sql = "SELECT * FROM pagos, bancos
			WHERE pagos.id_banco = bancos.id_banco
			$ban_sql $ben_sql $tipo_sql $est_sql $periodo_sql
			ORDER BY $orden1 $orden2";	

//echo "<strong>CODIGO SQL: </strong>".$sql."<br>";
$cantidad = 0;
$suma_pagos = 0;  

$res = mysqli_query($bd,$sql);		
while(@$row=mysqli_fetch_array($res)){

$id_pago = $row["id_pago"];
$a = mysqli_query($bd,"SELECT id_movimiento FROM pagos_mov WHERE id_pago = $id_pago");

if(mysqli_num_rows($a)>0)
	{
	$b = mysqli_fetch_array($a);
	$id_movimiento = $b["id_movimiento"];
	$movimiento = @mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM movimientos WHERE id_movimiento = $id_movimiento"));
	$concepto = "<a href='../mod_pagos/reg_pago1.php?id_movimiento=".$movimiento["id_movimiento"]."'>
				<strong>".op($movimiento["id_operacion"])." ".$movimiento["nro_movimiento"]."</strong></a>";	
	}
else{
	$concepto = $row['tipo'];
	}

	
echo "<tbody><tr class='cambio' height='20'>
			<td align='center'>".fecha($row["fecha_emision"],'corto')."</td>
			<td align='left'><strong>$concepto</strong></td>
			<td align='left'>".$row['descripcion']."</td>
			<td align='left' title='".$row['banco']."'>".recortar_texto($row['banco'],15)."</td>
			<td align='left'>".$row['tipo']."</td>
			<td align='left'>".$row['referencia']."</td>
			<td align='right'>".moneda($row["monto"],"SI","NO")."</td>		
			<td align='center'>".estado_pago($row['estado'])."</td>
			<td align='center'>".fecha($row['fecha_cobro'],'corto')."</td>
			<td align='left'>
			<img src='../images/img_editar.png'
			onclick='window.location=\"mod_estado_pago1.php?id_pago=".$row["id_pago"]."&retorno=lis_pagos\"' width='16' height='16'>
			<img src='../images/img_borrar.png'
			onclick='window.location=\"eli_pago_lis1.php?id_pago=".$row["id_pago"]."\"' width='16' height='16'>
			</td>			
			</tr></tbody>\n
			";
		@$suma_pagos += $row["monto"];
		@$cantidad++;
		};
?>
  <tfoot><tr>
    <td colspan="2"><p align='left'><?php echo "<strong>".$cantidad. " REGISTROS</strong>"?></p></td>
    <td align="right">&nbsp;</td>
    <td align="right">&nbsp;</td>
    <td align="right">&nbsp;</td>
    <td align="right">&nbsp;</td>
    <td align="right"><?php echo "Bs. ".moneda($suma_pagos,"SI") ?></td>
    <td colspan="2">&nbsp;</td>
    <td></td>
  </tr></tfoot>
</table>
</body> 
</html>
<?php timer_fin(); ?>