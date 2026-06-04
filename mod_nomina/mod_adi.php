<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

$id=$_GET['id'];
$buscar=$conf->query("SELECT * FROM adicionales_nomina WHERE id='$id'");

$mostrar=$buscar->fetch_assoc();

if(isset ($_POST['mod_adi'])){
	$descripcion=$_POST['desc'];
	$resolucion=$_POST['resolucion'];
	$monto=$_POST['monto'];
	$estado =$_POST['estado'];
	$tipo =$_POST['tipo'];
	$acronimo =$_POST['acro'];
	$partida =$_POST['partida'];

	$reg= $conf->query("UPDATE adicionales_nomina SET descripcion='$descripcion',resolucion='$resolucion',estado='$estado',monto='$monto',tipo='$tipo', acronimo='$acronimo', partida='$partida' WHERE id='$id' ");
	
	if($reg){
		header ("location: adicionales.php");
	}else{echo "error en registro";}
	
}
?>
        
<html>
<head>
<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<script type="text/javascript" src="../funciones/funciones.js"></script>
</head>

<body>

<table width="100%" height="100%">
  <tr>
    <td>
    <form method="POST" name="formulario" id="formulario" onSubmit="return confirm('¿ESTA SEGURO QUE DESEA CONTINUAR?')" >
  <table width="400" align="center" class="tabla_formulario">
    <thead><tr>
      <td>MODIFICAR ADICIONAL A NOMINA</td>
    </tr></thead>
    <tr>
      <td align="center">&nbsp;</td>
	  <input name="id" type="text" value="<? echo $mostrar['id'] ?>" hidden /></td>
    </tr>
    <tr>
      <td align="center"><strong>DESCRIPCION&nbsp;</strong>
        <input name="desc" type="text" value="<? echo $mostrar['descripcion'] ?>" required /></td>
    </tr>
      <tr>
        <td align="center"><strong>RESOLUCION</strong> &nbsp;
          <input name="resolucion" type="text" value="<? echo $mostrar['resolucion'] ?>" required /></td>
      </tr>
	  <tr>
        <td align="center"><strong>ESTADO</strong> &nbsp;
          <select name="estado" type="SELECT" required />
		  <option value="<? echo $mostrar['estado'] ?>"><? echo $mostrar['estado'] ?></option>
		  <option value="ACTIVO">ACTIVO</option>
		  <option VALUE="INACTIVO">INACTIVO</option>
		  </select>
		  </td>
      </tr>
      <tr>
        <td align="center"><strong>MONTO</strong>
          <input name="monto" type="text" value="<? echo $mostrar['monto']?> " required /></td>
      </tr>
	  <tr>
        <td align="center"><strong>TIPO</strong>
          <input name="tipo" type="text" value="<? echo $mostrar['tipo']?> " required /></td>
      </tr>
	  <tr>
        <td align="center"><strong>ACRONIMO</strong>
          <input name="acro" type="text" required value="<? echo $mostrar['acronimo']?> " /></td>
      </tr>
	  <tr>
        <td align="center"><strong>PARTIDA DE CARGA</strong>
          <select name="partida">
            <?$partidasbd = $bd->query("SELECT * FROM partidas");
				$partidas = $partidasbd->fetch_all(MYSQLI_ASSOC); // Obtener todas las filas de una vez?>
				<option value="<? echo $mostrar['partida']; ?>"><? echo $mostrar['partida']; ?></option>
				<?php foreach ($partidas as $partida) { ?>
					<option value="<? echo $partida['cod_partida']; ?>"><? echo $partida['partida']." - ".$partida['cod_partida']; ?></option>
				<?php } ?>
			
          </select>
      </tr>
        <tr>
          <td align="center">&nbsp;</td>
        </tr>
        <tfoot>
        <tr>
      <td align="center"><input name="mod_adi" type="submit" value="MODIFICAR"/></td>
    </tr></tfoot>
    </table>
</form>

</td>
  </tr>
</table>

</body>
</html>
</html>