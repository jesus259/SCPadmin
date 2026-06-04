<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

$cedula_usu = @$_REQUEST['cedula_usu'];
$usuario = mysqli_fetch_array(mysqli_query($conf,"SELECT * FROM usuarios WHERE cedula_usu = '$cedula_usu'"));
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
    <td align="center">    
    <table width="400" class="tabla_formulario">
      <thead><tr>
        <td colspan="2" align="center">
          <strong><?php echo datos($cedula_usu,'cedula').", ".datos($cedula_usu,'nombre');?></strong>
        </td>
      </tr></thead>
      <tr>
        <td colspan="2" align="center"><p><?php echo foto($cedula_usu,120,100,1) ?></p></td>
      </tr>
      <tr>
        <td colspan="2" class="subtitulo">INFORMACION PERSONAL</td>
      </tr>
      <tr>
        <td width="194" align="right"><strong>FECHA DE NACIMIENTO</strong></td>
        <td><?php echo fecha($usuario['fec_nac'],'largo') ?></td>
      </tr>
      <tr>
        <td align="right"><strong>EDAD</strong></td>
        <td><?php echo edad($usuario['fec_nac'])." AÑOS"?></td>
      </tr>
      <tr>
        <td align="right"><strong>ESTADO DE NACIMIENTO</strong></td>
        <td><?php echo $usuario['estado_nac'] ?></td>
      </tr>
      <tr>
        <td align="right"><strong>CIUDAD DE NACIMIENTO</strong></td>
        <td><?php echo $usuario['ciudad_nac'] ?></td>
      </tr>
      <tr>
        <td align="right"><strong>SEXO</strong></td>
        <td><?php echo "$usuario[sexo]"?></td>
      </tr>
      <tr>
        <td align="right"><strong>ESTADO CIVIL</strong></td>
        <td><p><?php echo "$usuario[est_civil]"?></p></td>
      </tr>
      <tr>
        <td colspan="2" class="subtitulo">INFORMACION DE CONTACTO</td>
      </tr>
      <tr>
        <td align="right"><strong>TELEFONO CELULAR</strong></td>
        <td><?php echo $usuario['tel_cel'] ?></td>
      </tr>
      <tr>
        <td align="right"><strong>TELEFONO DE HABITACION</strong></td>
        <td><?php echo $usuario['tel_hab'] ?></td>
      </tr>
      <tr>
        <td align="right"><strong>EMAIL</strong></td>
        <td><?php echo $usuario['email'] ?></td>
      </tr>
      <tr>
        <td colspan="2" class="subtitulo">INFORMACION DE HABITACION</td>
      </tr>
      <tr>
        <td align="right"><strong>URBANIZACION</strong></td>
        <td><?php echo $usuario['urb'] ?></td>
      </tr>
      <tr>
        <td align="right"><strong>SECTOR</strong></td>
        <td><?php echo $usuario['sector'] ?></td>
      </tr>
      <tr>
        <td align="right"><strong>CALLE</strong></td>
        <td><?php echo $usuario['calle'] ?></td>
      </tr>
      <tr>
        <td align="right"><strong>CASA</strong></td>
        <td><?php echo $usuario['casa'] ?></td>
      </tr>
      <tfoot><tr>
        <td colspan="2" align="center">
          <input type="button" name="volver" id="volver" value="VOLVER" onClick="window.history.back()"></td>
      </tr></tfoot>
    </table>    
	</td>
  </tr>
</table>
</body>
</html>