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

function popup(url,ventana_ancho,ventana_alto){
	var parametro;
	margen_izq = (screen.width - ventana_ancho)/2;
	margen_top = (screen.height - ventana_alto)/2;
	parametro = window.open(url,"","width="+ventana_ancho+",height="+ventana_alto+",left="+margen_izq+",top="+margen_top+"");
	//Retorno de valores
	//parametro.document.getElementById('valor').value = "valor" ;
	}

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
  <table width="100%" align="center" class="tabla_filtro">
    <thead><tr>
      <td colspan="4">RELACION  DE PAGOS
        <?php
			$banco = bancos($id_banco,'banco');
			$nro_cuenta = bancos($id_banco,'nro_cuenta');
			echo "$banco ($nro_cuenta)";
			?>
     </td>
    </tr></thead>
    <tbody><tr>
      <td colspan="2" rowspan="2" align="center" class="espaciar">
      <table width="100%">
        <tr>
          <td width="99"  align="left"><strong>TIPO </strong></td>
          <td width="704"  align="left"><p>
            <input type="checkbox" name="array_tipo[]" checked value="'SALDO INICIAL'">
            SALDO INICIAL
            <input type="checkbox" name="array_tipo[]" checked value="'TRANSFERENCIA'">
            TRANSFERENCIA
            <input type="checkbox" name="array_tipo[]" checked value="'CHEQUE'">
            CHEQUE
            <input type="checkbox" name="array_tipo[]" checked value="'COMISION'">
            COMISION
            <input type="checkbox" name="array_tipo[]" checked value="'INTERES'">
            INTERES </p></td>
        </tr>
        <tr>
          <td  align="left"><strong>ESTADO</strong></td>
          <td align="left"><input type="checkbox" name="array_estado[]" checked value="'SALDO INICIAL'">
            SALDO INICIAL
            <input type="checkbox" name="array_estado[]" checked value="'ABONADO'">
            ABONADO
            <input type="checkbox" name="array_estado[]" checked value="'PAGADO'">
            PAGADO
            <input type="checkbox" name="array_estado[]" checked value="'DEBITADO'">
            DEBITADO            
            <input type="checkbox" name="array_estado[]" checked value="'ANULADO'">
            ANULADO
            <input type="checkbox" name="array_estado[]" checked value="'REVERSADO'">
            REVERSADO </td>
        </tr>
        <tr>
          <td  align=""><strong>PERIODO</strong></td>
          <td><strong>
            <select name="selector" id="selector">
              <?php
					@$selector = $_REQUEST['selector'];
					if(!empty($selector)){echo "<option value='$selector' selected='selected'>$selector</option>";}
				?>
              <option value="EMITIDOS">EMITIDOS</option>
              <option value="COBRADOS">COBRADOS</option>
              <option value="EMITIDOS Y COBRADOS">EMITIDOS Y COBRADOS</option>
            </select>
            <?php echo "&nbsp;&nbsp;ENTRE&nbsp;&nbsp;"; ?>
            <input name="fecha1" type="text" id="fecha1" value="<?php echo $fecha1; ?>" class="fecha"
              readonly onClick="displayCalendar(document.forms[0].fecha1,'yyyy-mm-dd',this)"/>
            <?php echo "&nbsp;&nbsp;Y&nbsp;&nbsp;"; ?>
            <input name="fecha2" type="text" id="fecha2" value="<?php echo $fecha2;?>" class="fecha"
              readonly onClick="displayCalendar(document.forms[0].fecha2,'yyyy-mm-dd',this)"/>
            <img src="../images/calendario.png"  height="15"></strong></td>
        </tr>
        <tr>
          <td  align="left"><strong>MONTO</strong></td>
          <td align=""><input name="monto" type="text" id="monto" maxlength="20" required autocomplete="off" placeholder="0,00"
           style="width:100px; text-align: right" onKeyPress="return solo_numeros(event)" onKeyUp="AmountFormatter(this.id);"></td>
        </tr>
        <tr>
          <td  align="left"><strong>REGISTRAR</strong></td>
          <td align=""><?php 
			if($totales_banco['saldo_inicial']==0)
				{
				echo "<a href='reg_inicial1.php?id_banco=$id_banco'><strong>SALDO INICIAL</strong></a>";
				}
			?>
            <input name="registrar" type="button"  value="CREDITO / DEBITO" autofocus
              onClick="popup('reg_otros1.php?id_banco=<?php echo $id_banco; ?>','500','430')"/></td>
        </tr>
      </table></td>
      <td colspan="2" align="center"><select name="orden1" id="orden1">
        <option value="pagos.fecha_emision, pagos.id_pago" selected="selected">FECHA DE EMISION</option>
        <option value="pagos.fecha_cobro, pagos.id_pago">FECHA DE COBRO</option>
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
      <td width="11%" align="center" class="oscurecer"><strong>FILTRAR</strong><br>
      <a href="#" onClick="document.getElementById('formulario').submit()"> <img src="../images/iconos/ico_filtro.png" width="50px"></a></td>
      <td width="13%" align="center" class="oscurecer"><strong>SIN FILTRO</strong><br>
      <a href="lis_pagos_banco.php?id_banco=<?php echo $id_banco; ?>"> <img src="../images/iconos/ico_filtro_no.png"  width="50px"></a></td>
    </tr>
  </table>
</form>
<table width='100%'  align='center' class='tabla_lista'>
  <thead><tr>
    <td width=""><strong>EMISION</strong></td>
    <td width=""><p align="left"><b>MOV</b></p></td>
    <td width=""><p align="left"><b>DESCRIPCION</b></p></td>
    <td width=""><p align="left"><b>BANCO</b></p></td>
    <td width=""><p align="left"><b>TIPO</b></p></td>
    <td width=""><p align="left"><b>REFERENCIA</b></p></td>
    <td width=""><p align="center"><b>MONTO</b></p></td>
    <td width=""><p align="center"><b>SALDO</b></p></td>
    <td width=""><p align="center"><b>ESTADO</b></td>
    <td width=""><strong>FECHA COBRO</strong></td>
    <td width="40px"></td>
  </tr></thead>
  <?php	
		
	@$id_banco = $_REQUEST['id_banco']; @$ban_sql; 
	empty($id_banco) ? $ban_sql = "" : $ban_sql = " AND pagos.id_banco = $id_banco " ;		

	//TIPOS DE PAGO
	$array_tipos = @$_REQUEST["array_tipo"];
	$tipos_sql = "";
	if(!empty($array_tipos)){
		$tipos = implode(',',$array_tipos);
		$tipos_sql = " AND pagos.tipo IN($tipos) ";
		}
		
	//ESTADOS DEL PAGO
	$array_estados = @$_REQUEST["array_estado"];
	$estados_sql = " AND pagos.estado <> 'TRANSITO' ";	
	if(!empty($array_estados)){
		$estados = implode(',',$array_estados);
		$estados_sql = " AND pagos.estado IN($estados) ";
		}

	//FITRA POR MONTO ESPECIFICADO
	
	@$monto = formato_moneda($_REQUEST['monto'],"AMERICANO");; @$monto_sql;
	empty($monto) ? $monto_sql = "": $monto_sql = " AND abs(pagos.monto) = $monto ";
	
	// ESTABLECE PERIODO A MOSTRAR EN FUNCION DE SI LOS PAGOS FUERON EMITIDOS Y COBRADOS O AMBOS
	
	@$periodo_inicio = sistema('periodo_inicio');
	@$periodo_sql = "";
	@$selector = $_REQUEST['selector'];
	switch($selector)	
		{	
		case 'EMITIDOS': $periodo_sql = " AND pagos.fecha_emision BETWEEN '$periodo_inicio' AND '$fecha2' "; break;	
		case 'COBRADOS': $periodo_sql = " AND pagos.fecha_cobro BETWEEN '$periodo_inicio' AND '$fecha2' "; break;	
		case 'EMITIDOS Y COBRADOS': $periodo_sql = " AND pagos.fecha_emision BETWEEN '$periodo_inicio' AND '$fecha2' AND pagos.fecha_cobro BETWEEN '$periodo_inicio' AND '$fecha2' ";	break;
		}
	
	// ORDEN PARA REGISTROS
	
	@$orden1 = $_REQUEST['orden1']; if(empty($orden1)){$orden1 = 'pagos.fecha_cobro, pagos.id_pago';}
	@$orden2 = $_REQUEST['orden2']; if(empty($orden2)){$orden2 = 'ASC';}
		
	$sql = "SELECT * FROM pagos, bancos
			WHERE pagos.id_banco = bancos.id_banco
			$ban_sql $periodo_sql $monto_sql $tipos_sql $estados_sql
			ORDER BY $orden1 $orden2";	

//echo "<strong>CODIGO SQL: </strong>".$sql."<br>";

$cantidad = 0;
$suma_pagos = 0;  

$res = mysqli_query($bd,$sql);		
while(@$row=mysqli_fetch_array($res)){

$id_pago = $row["id_pago"];
$id_movimiento = pago_tiene_mov($id_pago);

if($id_movimiento > 0){
	$movimiento = @mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM movimientos WHERE id_movimiento = $id_movimiento"));
	$concepto = "<a href='../mod_pagos/reg_pago1.php?id_movimiento=".$movimiento["id_movimiento"]."'>
				<strong>".op($movimiento["id_operacion"])." ".$movimiento["nro_movimiento"]."</strong></a>";
	}
else{
	$concepto = $row['tipo'];
	}
@$suma_pagos += $row["monto"];
if($row["fecha_emision"]>=$fecha1)
	{	
	echo "<tr height='20'>
				<td align='center'>".fecha($row["fecha_emision"],'corto')."</td>
				<td align='left'><strong>$concepto</strong></td>
				<td align='left'>".$row['descripcion']."</td>
				<td align='left' title='".$row['banco']."'>".recortar_texto($row['banco'],10)."</td>
				<td align='left'>".$row['tipo']."</td>
				<td align='left'>".$row['referencia']."</td>
				<td align='right'>".moneda($row["monto"],"SI","NO")."</td>
				<td align='right'>".moneda($suma_pagos,"SI","NO")."</td>		
				<td align='center'>".estado_pago($row['estado'])."</td>
				<td align='center'>".fecha($row['fecha_cobro'],'corto')."</td>
				<td align='left'>";
				
				echo "<img src='../images/img_editar.png'
					onclick='popup(\"mod_estado_pago1.php?id_pago=".$row["id_pago"]."&retorno=cierre"."\",\"530\",\"450\")'
					width='16' height='16'>";
				if($id_movimiento > 0){
				echo "					
					<img src='../images/img_comprobante.png' 
			onclick='popup(\"reg_pago1.php?id_movimiento=".$movimiento["id_movimiento"]."\",\"920\",\"450\")'
					width='16' height='16'>	";					
					}
				else{
					echo "			
					<img src='../images/img_borrar.png'				
					onclick='popup(\"eli_pago_lis1.php?id_pago=".$row["id_pago"]."\",\"530\",\"160\")' width='16' height='16'>";
					}
				echo"
				</td>			
				</tr>\n
				";
	@$cantidad++;
	}
};
?>
  <tfoot><tr>
    <td colspan="6"><?php echo "<strong>".$cantidad. " REGISTROS</strong>"?></td>
    <td colspan="2" align="right"><?php echo "Bs. ".moneda($suma_pagos,"SI") ?></td>
    <td colspan="3">&nbsp;</td>
  </tr></tfoot>
</table>
<br>
<table width="100%" class="tabla_filtro"><thead><tr><td>TRANSITO</td></tr></table></thead>
<table width='100%' align='center' class='tabla_lista'>
  <thead>
    <tr>
      <td width=""><strong>EMISION</strong></td>
      <td width=""><p align="left"><b>MOV</b></p></td>
      <td width=""><p align="left"><b>DESCRIPCION</b></p></td>
      <td width=""><p align="left"><b>BANCO</b></p></td>
      <td width=""><p align="left"><b>TIPO</b></p></td>
      <td width=""><p align="left"><b>REFERENCIA</b></p></td>
      <td width=""><p align="center"><b>MONTO</b></p></td>
      <td width=""><p align="center"><b>SALDO</b></p></td>
      <td width=""><p align="center"><b>ESTADO</b></td>
      <td width=""><strong>FECHA COBRO</strong></td>
      <td width="40px"></td>
    </tr>
  </thead>
  <?php	
	// ORDEN PARA REGISTROS
	
	@$orden1 = $_REQUEST['orden1']; if(empty($orden1)){$orden1 = 'pagos.fecha_emision, pagos.id_pago';}
	@$orden2 = $_REQUEST['orden2']; if(empty($orden2)){$orden2 = 'ASC';}
		
	$sql = "SELECT * FROM pagos, bancos
			WHERE pagos.id_banco = bancos.id_banco
			$ban_sql $periodo_sql $monto_sql $tipos_sql AND pagos.estado = 'TRANSITO'
			ORDER BY $orden1 $orden2";	

//echo "<strong>CODIGO SQL: </strong>".$sql."<br>";

$cantidad = 0;
$suma_pagos = 0;  

$res = mysqli_query($bd,$sql);		
while(@$row=mysqli_fetch_array($res)){

$id_pago = $row["id_pago"];
$id_movimiento = pago_tiene_mov($id_pago);

if($id_movimiento > 0){
	$movimiento = @mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM movimientos WHERE id_movimiento = $id_movimiento"));
	$concepto = "<a href='../mod_pagos/reg_pago1.php?id_movimiento=".$movimiento["id_movimiento"]."'>
				<strong>".op($movimiento["id_operacion"])." ".$movimiento["nro_movimiento"]."</strong></a>";
	}
else{
	$concepto = $row['tipo'];
	}
@$suma_pagos += $row["monto"];
if($row["fecha_emision"]>=$fecha1)
	{	
	echo "<tr height='20' nowrap>
				<td align='center'>".fecha($row["fecha_emision"],'corto')."</td>
				<td align='left'><strong>$concepto</strong></td>
				<td align='left'>".$row['descripcion']."</td>
				<td align='left' title='".$row['banco']."'>".recortar_texto($row['banco'],10)."</td>
				<td align='left'>".$row['tipo']."</td>
				<td align='left'>".$row['referencia']."</td>
				<td align='right'>".moneda($row["monto"],"SI","NO")."</td>
				<td align='right'>".moneda($suma_pagos,"SI","NO")."</td>		
				<td align='center'>".estado_pago($row['estado'])."</td>
				<td align='center'>".fecha($row['fecha_cobro'],'corto')."</td>
				<td align='left'>";
				
				echo "<img src='../images/img_editar.png'
					onclick='popup(\"mod_estado_pago1.php?id_pago=".$row["id_pago"]."&retorno=cierre"."\",\"530\",\"450\")'
					width='16' height='16'>";
				if($id_movimiento > 0){
				echo "					
					<img src='../images/img_comprobante.png' 
			onclick='popup(\"reg_pago1.php?id_movimiento=".$movimiento["id_movimiento"]."\",\"920\",\"450\")'
					width='16' height='16'>	";					
					}
				else{
					echo "			
					<img src='../images/img_borrar.png'				
					onclick='popup(\"eli_pago_lis1.php?id_pago=".$row["id_pago"]."\",\"530\",\"160\")' width='16' height='16'>";
					}
				echo"
				</td>			
				</tr>\n
				";
	@$cantidad++;
	}
};
?>
  <tfoot>
    <tr>
      <td colspan="6"><?php echo "<strong>".$cantidad. " REGISTROS</strong>"?></td>
      <td colspan="2" align="right"><?php echo "Bs. ".moneda($suma_pagos,"SI") ?></td>
      <td colspan="3">&nbsp;</td>
    </tr>
  </tfoot>
</table>
</body> 
</html>
<?php timer_fin(); ?>