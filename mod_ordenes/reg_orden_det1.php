<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
include("../funciones/convertir_numeros.php");

timer_inicio();
$cantidad = 0;
$id_req = @$_REQUEST['id_req'];
$orden = mysqli_fetch_array(mysqli_query($bd,"SELECT * FROM requisiciones WHERE id_req = $id_req"));

$compromiso = mysqli_fetch_array(mysqli_query($bd, "SELECT * FROM requisiciones_detalles WHERE id_req = $id_req"));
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

<form action="reg_orden_det2.php" method="post" name="formulario" id="formulario"
onSubmit="return confirm('Esta seguro que todos los datos suministrados son correctos?') ">
  <table width="900px" align="center" class="tabla_formulario">
      <thead><tr>
        <td colspan="3">ORDEN DE <?php echo tipo_orden_req($orden['tipo_req']); ?>
        <input type="hidden" name="id_req" id="id_req" value="<?php echo $id_req; ?>"></td>
      </tr></thead>
          <tr class="fondo_claro">
            <td width="519"><strong>ORDEN NUMERO:</strong> <?php echo nro_orden($id_req); ?></td>
            <td width="232"><strong>REQUISICION NUMERO:</strong> <?php echo nro_req($id_req); ?></td>
            <td align="right" valign="middle"><select name="menu" id="menu" onChange="MM_jumpMenu(this,0)">
              <option>SELECCIONAR</option>
              <optgroup <?php if(filas_req($id_req)=="0"){echo "disabled";}; ?> label="GENERAR">
                <option <?php if(orden_iva($id_req)=="1"){echo "disabled";}; ?> value="this.location='agregar_iva1.php?id_req=<?php echo $id_req ?>">AGREGAR IVA</option>
                <option value="this.location='gen_orden.php?id_req=<?php echo $id_req ?>">ORDEN DE <?php echo tipo_orden_req($orden['tipo_req']); ?></option>
                <option value="this.location='gen_pre_base1.php?id_req=<?php echo $id_req ?>">PRESUPUESTO BASE</option>
                <?if ($compromiso['imp_pres'] != "SI"){ ?>
              <option value="this.location='gen_compromiso.php?id_req=<?php echo $id_req ?>">COMPROMETER</option>
				<?}else{?>
              <option value="this.location='eli_compromiso.php?id_req=<?php echo $id_req ?>">DES COMPROMETER</option>
				<?}?>
              </optgroup>
              <optgroup label="EDICION">
                  <option value="this.location='mod_orden1.php?id_req=<?php echo $id_req ?>">MODIFICAR</option>
                  <option value="this.location='eli_orden1.php?id_req=<?php echo $id_req ?>">ELIMINAR</option>
              </optgroup>
              </select></td>
          </tr>
          <tr>
            <td><strong>FECHA DE ORDEN: </strong><?php echo strtoupper(fecha($orden['fecha_orden'],'largo')); ?></td>
            <td><strong>FECHA: </strong><?php echo strtoupper(fecha($orden['fecha_req'],'largo')); ?></td>
            <td width="117" align="right" valign="middle">&nbsp;</td>
          </tr>
          <tr >
            <td><strong>PROVEEDOR: </strong><?php echo beneficiario($orden["id_beneficiario"],'rif_cedula'); ?>, <?php echo beneficiario($orden["id_beneficiario"],'nombre'); ?></td>
            <td><strong>DEPARTAMENTO: </strong><?php echo departamento($orden['id_departamento'],'referencia'); ?></td>
            <td align="right">&nbsp;</td>
          </tr>
          <tr>
            <td colspan="3"><strong>CONCEPTO: </strong><?php echo $orden["concepto"]; ?></td>
          </tr>
          </table>
      </p>
  <table width="900px" align="center" class="tabla_formulario">
      <thead><tr>
        <td colspan="4"><strong>REGISTRAR <?php echo $orden["tipo_req"]; ?></strong></td>
      </tr></thead>
        <tr>
          <td><strong>DESCRIPCION</strong></td>
          <td><strong>UNIDAD</strong></td>
          <td><strong>CANTIDAD</strong></td>
          <td align="center" class="fondo_claro">&nbsp;</td>
   		</tr>
            <tr>
              <td><strong>
                <input name="item" type="text" id="item" style="width:550px"
                autocomplete="off" required/>
              </strong></td>
              <td><strong>
                <input name="unidad" type="text" id="unidad" style="width:110px"
                onKeyPress="return solo_letras(event)" autocomplete="off" required/>
              </strong></td>
              <td><span style="background-color:#CCC">
                <input name="cantidad" type="text" id="cantidad" maxlength="20" required autocomplete="off" placeholder="0"
                class="monto" onKeyPress="return solo_numeros(event)">
              </span></td>
              <td width="9%" align="center" class="fondo_claro">
                <input name="registrar" type="submit"  id="registrar" value="AGREGAR" autofocus /></td>
    </tr>
  </table>
    <br>
    <table width="900" align='center' class="tabla_lista">
      <thead><tr>
        <td width='450'><p align="left">&nbsp;<strong>DESCRIPCION</strong></p></td>
        <td width='100'><p align="center"><b>PARTIDA</b></p></td>
        <td width='100'><p align="right"><b>CANTIDAD</b></p></td>
        <td width='100'><p align="right"><b>PRECIO</b></p></td>
        <td width='100'><p align="right"><b>SUB-TOTAL</b></p></td>
        <td width='10'><p align="center">&nbsp;</p></td>
        <td width='50'>&nbsp;</td>
      </tr></thead>
      <?php

$sql = "SELECT * FROM requisiciones_detalles WHERE id_req = $id_req AND item != 'IVA' ORDER BY id_req_det ASC";

$total = 0;		
$res = mysqli_query($bd,$sql);  

while($row=mysqli_fetch_array($res)){
$subtotal = $row["cantidad"] * $row["precio"];
echo "<tr height='20'>
			<td align='left'>&nbsp;".$row["item"]."</td>
			<td align='center' title='".partida($row["id_partida"])."'>";
      if($row["precio"]!=0)
        {echo formato_cod_partida(cod_partida($row["id_partida"]));}
      echo "</td>
			<td align='right'>".$row["cantidad"]." ".$row["unidad"]."</td>
			<td align='right'>";
			if($row["precio"]==0)
				{echo "<a href='asignar_precio1.php?id_req=$id_req&id_req_det=".$row["id_req_det"]."'><b>ASIGNAR</b>";}
			else
				{echo moneda($row["precio"],"NO");}
			echo "</td>
			<td align='right'>".moneda($subtotal,"NO")."</td>
			<td align='right'></td>
			<td align='center' width='0'>					
			<a href='mod_orden_det1.php?id_req=".$id_req."&id_req_det=".$row["id_req_det"]."'>
				<img src='../images/img_editar.png' width='16' height='16'></a>
			<a href='eli_orden_det1.php?id_req=".$row["id_req"]."&id_req_det=".$row["id_req_det"]."'>
				<img src='../images/img_borrar.png' width='16' height='16'></a></td>
			</tr>\n
			";	
		
		$cantidad++;
		$total+=$subtotal;
    };

    $sql = "SELECT * FROM requisiciones_detalles  WHERE id_req = $id_req AND item = 'IVA' ORDER BY id_req_det ASC";
    $res = mysqli_query($bd,$sql); 

    if(mysqli_num_rows($res)==1)
      {
      echo "
      <tr>
        <td align='left'></td>
        <td align=''></td>
        <td align=''></td>
        <td align='right'><b>SUB-TOTAL</b></td>
        <td align='right'><b>".moneda($total,"NO")."</b></td>
        <td align='center'></td>
        <td align=''></td>
      </tr>";

      while($row=mysqli_fetch_array($res)){
      echo "<tr>
              <td align=''>&nbsp;IMPUESTO AL VALOR AGREGADO</td>
              <td align='center' title='".partida($row["id_partida"])."'>";
				  if($row["precio"]!=0)
					{echo formato_cod_partida(cod_partida($row["id_partida"]));}
				  echo "</td>
              <td align=''></td>
              <td align='right'>".moneda($row["cantidad"],"NO")." %</td>
              <td align='right'>".moneda($row["precio"],"NO")."</td>
              <td align=''></td>
              <td align=''>
			  	<a href='eli_orden_det1.php?id_req=".$row["id_req"]."&id_req_det=".$row["id_req_det"]."'>
				<img src='../images/img_borrar.png' width='16' height='16'></a></td>
            </tr>";

      $total+=$row["precio"];
      };
    };

?>
     <tfoot><tr>
        <td colspan="3"></td>
        <td align="right"><b>TOTAL</b></td>
        <td align="right"><b><?php echo moneda($total,"NO");?></b></td>
        <td></td>
        <td></td>
      </tr></tfoot>
</table>
</form>
</body>
</html>
<?php echo timer_fin();?>