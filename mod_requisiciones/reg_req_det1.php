<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

timer_inicio();

$id_req = @$_REQUEST['id_req'];
$requisicion = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM requisiciones WHERE id_req = $id_req"));
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<script src="../funciones/funciones.js"></script>

<script language="javascript">
function MM_jumpMenu(selObj,restore){ //v3.0
  eval(selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}
</script>

</head>

<body>
<form action="reg_req_det2.php" method="post" name="formulario" id="formulario"
onSubmit="return confirm('Esta seguro que todos los datos suministrados son correctos?') ">
  <table width="900" align="center" class="tabla_formulario">
      <thead><tr>
        <td colspan="2">REQUISICION DE <?php echo $requisicion["tipo_req"]; ?>
        <input type="hidden" name="id_req" id="id_req" value="<?php echo $id_req; ?>"></td>
        </tr></thead>
      <tbody>
      <tr class="fondo_claro">
        <td><strong>REQUISICION NUMERO:</strong> <?php echo nro_req($id_req); ?></td>
        <td align="right"><select name="menu" id="menu" onChange="MM_jumpMenu(this,0)" 
			<?php if($requisicion['estado']=="ANULADA"){echo "hidden='hidden'";}; ?>>
            <option>SELECCIONAR</option>
            <!-- GRUPO EDICION -->
            <optgroup label="EDICION">
              <option <?php if(filas_req($id_req)=="0"){echo "disabled";}; ?>
                value="this.location='anular_req1.php?id_req=<?php echo $id_req ?>">ANULAR</option>
              <option value="this.location='mod_req1.php?id_req=<?php echo $id_req ?>">MODIFICAR</option>
              <!-- <option value="this.location='eli_req1.php?id_req=<?php echo $id_req ?>">ELIMINAR</option> -->
            </optgroup>
            <!-- GRUPO GENERAR -->
            <optgroup <?php if(filas_req($id_req)=="0"){echo "disabled";}; ?> label="GENERAR">
              <option value="this.location='gen_req.php?id_req=<?php echo $id_req ?>">DOCUMENTO</option>
              <option value="this.location='../mod_ordenes/reg_orden1.php?id_req=<?php echo $id_req ?>"
                <?php if($requisicion['nro_orden']>0){echo "disabled";}?>>ORDEN DE <?php echo tipo_orden_req($requisicion['tipo_req'])?></option>
              <!-- <option value="this.location='mod_pago1.php?id_movimiento=<?php echo $id_req ?>">ESTADO DE PAGO</option> -->
            </optgroup>
        </select></td>
      </tr>
      <tr>
        <td><strong>FECHA: </strong><?php echo strtoupper(fecha($requisicion['fecha_req'],'largo')); ?></td>
        <td align="right"><?php
            if($requisicion['estado']=="ANULADA")
				{
				echo "<font color='#FF0000'><b>REQUISICION ANULADA</b></font>";
				}
			?></td>
      </tr>
    <tr>
        <td><strong>DEPARTAMENTO: </strong><?php echo departamento($requisicion['id_departamento'],'departamento'); ?></td>
        <td align="right">&nbsp;</td>
      </tr>
      <tr class="fondo_claro">
        <td><strong>CONCEPTO: </strong><?php echo $requisicion["concepto"]; ?></td>
        <td align="right">&nbsp;</td>
      </tr>
      </tbody>
      </table>
      <br>
  <table width="900" align="center" class="tabla_formulario">
      <thead><tr>
        <td colspan="4"><strong>REGISTRAR <?php echo $requisicion["tipo_req"]; ?></strong></td>
      </tr></thead>
      <tbody>
        <tr>
          <td><strong>DESCRIPCION</strong>          
          <td><strong>UNIDAD</strong>                    
          <td><strong>CANTIDAD</strong>                    
          <td class="fondo_claro">          
        <tr>
          <td><strong>
            <input name="item" type="text" id="item" style="width:550px"
                autocomplete="off" required/>
          </strong>                    
          <td><strong>
            <input name="unidad" type="text" id="unidad" style="width:110px"
                onKeyPress="return solo_letras(event)" autocomplete="off" required/>
          </strong>                    
          <td>
            <input name="cantidad" type="text" id="cantidad" maxlength="20" required autocomplete="off" placeholder="0"
                style="width:110px; text-align: right" onKeyPress="return solo_numeros(event)">                
          <td align="center" class="fondo_claro">
            <input name="registrar" type="submit"  id="registrar" value="AGREGAR" autofocus />                   
        </table>
          </td>
      </tr>
      <tr>
        <td></td>
  </tr>
</table></form>
<table width="900" align='center' class='tabla_lista'>
      <thead><tr>
        <td width='599'><p align="left">DESCRIPCION</p></td>
        <td width='126'><p align="left">UNIDAD</p></td>
        <td width='84'><p align="right">CANTIDAD</p></td>
        <td width='20'>&nbsp;</td>
      </tr></thead>
      <?php

$sql = "SELECT * FROM requisiciones_detalles
		WHERE id_req = $id_req
		AND item <> 'iva'
		ORDER BY id_req_det ASC";

$total = 0;
$cantidad = 0;
$res = mysqli_query($bd,$sql);  

while($row=mysqli_fetch_array($res)){
echo "<tbody><tr height='20	'>
			<td align='left'>&nbsp;".$row["item"]."</td>
			<td align='left'>".$row["unidad"]."</td>
			<td align='right'>".$row["cantidad"]."</td>		
			<td align='right'>	
			<a href='mod_req_det1.php?id_req=".$id_req."&id_req_det=".$row["id_req_det"]."'>
				<img src='../images/img_editar.png' width='16' height='16'></a>
			<a href='eli_req_det1.php?id_req=".$row["id_req"]."&id_req_det=".$row["id_req_det"]."'>
				<img src='../images/img_borrar.png' width='16' height='16'></a></td>
			</tr></tbody>\n
			";	
			
		$cantidad++;
		};

	  	/*$sql = "SELECT * FROM movimientos_dets, partidas
		WHERE id_movimiento = $id_req
		AND movimientos_dets.id_partida = partidas.id_partida
		AND partidas.tipo = 'RETENCION'
		ORDER BY id_det ASC";*/
					
?>
    <tfoot><tr>
        <td colspan='4'><?php echo "<b>".$cantidad. " REGISTROS</b>"; ?></td>
      </tr></tfoot>
</table>
</body>
</html>
<?php timer_fin();