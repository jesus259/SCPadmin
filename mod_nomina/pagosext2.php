<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
$id = isset($_GET['id']) ? $_GET['id'] : '';
$fecha = isset($_GET['fecha']) ? $_GET['fecha'] : '';
$montop = isset($_GET['monto']) ? $_GET['monto'] : '';
$partida = isset($_GET['partida']) ? $_GET['partida'] : '';
$timestamp = strtotime($fecha);

$numeroMes = date('n', $timestamp); // 'n' devuelve el número del mes sin ceros iniciales

// Arreglo de nombres de meses en español
$mesesEnEspanol = [
    1 => 'ENERO',
    2 => 'FEBRERO',
    3 => 'MARZO',
    4 => 'ABRIL',
    5 => 'MAYO',
    6 => 'JUNIO',
    7 => 'JULIO',
    8 => 'AGOSTO',
    9 => 'SEPTIEMBRE',
    10 => 'OCTUBRE',
    11 => 'NOVIEMBRE',
    12 => 'DICIEMBRE'
];

// Obtener el nombre del mes en español
$nombreMes = $mesesEnEspanol[$numeroMes];
?>
        
<html>
<head>
<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<script type="text/javascript" src="../funciones/funciones.js"></script>
<style type="text/css">
@media print {
    .no-imprimir {
        display: none;
    }
}
</style>
</head>

<body>
	<div class="container">
        <div class="imagenes"><img style="width: 130px; height: 130px;" src="logoS.jpg"></div>
        <div class="membrete">REPUBLICA BOLIVARIANA DE VENEZUELA<br>SERVICIO DE ADMINISTRACION TRIBUTARIA DEL MUNICIPIO EZEQUIEL ZAMORA<br>
		PUNTA DE MATA, EDO.MONAGAS<br>
		ADMINISTRACION<br>
		RIF: G-20012485-7</div>
        <div class="imagenes"><img style="width: 130px; height: 130px;" src="../entidad/logo_der.jpg"></div></div>
    </div>
<table class='tabla_lista' style="width: -webkit-fill-available;">
<thead>
<tr>
<td>BONO: U - SATRIMEZ</td>-
<td style="margin-left:50%;">
FECHA: <?echo $fecha;?></td>
</tr>
</thead>
</table>
<table width="100%" class='tabla_lista' style="display:content;text-align:center;">
  <thead>
	<tr>
	<td>CEDULA</td>
	<td>NOMBRE COMPLETO</td>
	<td>CARGO</td>
	<td>MONTO</td>
	</tr>
  </thead>
  <tbody>
 <? 
	$bono= $montop/2;
	$variacion = 10;
 function alternarMonto($bono, $variacion) {
		// Calcular el mínimo y máximo
		$minimo = $bono - $variacion;
		$maximo = $bono + $variacion;

		// Generar un monto aleatorio dentro del rango
		return rand($minimo, $maximo);
	}
 
 WHILE($row=$general->fetch_assoc()){
	  
	$montoAlternado = alternarMonto($bono, $variacion);
	 
	 $Ncargo = $row['id_cargo'];
        $consulta_cargo = $conf->query("SELECT * FROM cargos WHERE id='$Ncargo'");
        $row_cargo = $consulta_cargo->fetch_assoc();
        $cargo = $row_cargo['cargo'];
		
		//ARREGLO PARA AUTO COMPLETADO DE DIGITOS EN PREPARACION DEL TXT
		
		$rif_cedula = str_pad($row['rif_cedula'], 10, "0", STR_PAD_LEFT);
        $monto = str_pad(($montoAlternado * 100), 11, "0", STR_PAD_LEFT);
        $tipo_cuenta = substr($row['nro_cuenta_bdv'], 10, 1);
        $nombre_completo = quitar_acentos($row["nombres"] . " " . $row["apellidos"]);
        $nombre_completo2 = str_pad($nombre_completo, 40, " ", STR_PAD_RIGHT);
        $rif_cedula2 = str_pad($row["rif_cedula"], 8 , "0", STR_PAD_LEFT);
	 ?>
	 <form name="txt" method="POST" action="descargarN.php">
		<input name="PERSONAL[]" type="text" value="<?echo "V" . $rif_cedula2 . $row["nro_cuenta_bdv"] . $monto . $nombre_completo2;?>"  hidden  />
		<input name="tipo" type="text" value="PAGOA" hidden />
  <tr>
    <td><?echo $row['rif_cedula']?></td>
	<td><?echo $row['nombres']." ".$row['apellidos']?></td>
	<td><?echo $cargo?></td>
	<td><?echo $montoAlternado ?></td>
	
	
  </tr>
 <?}?>
  </tbody>
</table>
<input type="submit" value="descargar" name="descarga" style="padding: 7px; margin-left: 7%; margin-top: 5px; background-color: #07f0077d; border-radius: 48%;font-style: oblique;font-size: small;
		outline: none; 
              cursor: pointer;" class="no-imprimir"
       onmouseover="this.style.borderColor='red'; this.style.backgroundColor='#f0f8ff';" 
       onmouseout="this.style.borderColor='#07f0077d'; this.style.backgroundColor='#07f0077d';">
	</form>
<hr>
<?php
if($_SESSION[$bd_base.'_tipo']=='ADMINISTRATIVO' OR $_SESSION[$bd_base.'_jerarquia']=='0')
            {
?>
<form method="POST">
  <input type="submit" name="ejecutarPago" value="EJECUTAR PAGO" style="padding: 7px; margin-left: 7%; margin-top: 5px; background-color: #07f0077d; border-radius: 48%;font-style: oblique;font-size: small;
    outline: none; 
    cursor: pointer;" class="no-imprimir"
    onmouseover="this.style.borderColor='red'; this.style.backgroundColor='#f0f8ff';" 
    onmouseout="this.style.borderColor='#07f0077d'; this.style.backgroundColor='#07f0077d';">
</form>
<?php
}
?>
<?php
if(isset($_POST['ejecutarPago'])) {
  // Consulta para contar empleados activos
  $empleados = $bd->query("SELECT COUNT(*) as total FROM beneficiarios WHERE estado='ACTIVO' AND tipo='EMPLEADO' AND (id_cargo != '0' AND id_cargo IS NOT NULL)");
  $total_empleados = $empleados->fetch_assoc()['total'];

  // Calculo del monto total del pago
  $monto_base = $montoAlternado / 2;
  $monto_total = $monto_base * $total_empleados;

  echo "<br>Total de Empleados: $total_empleados";
  echo "<br>Monto Total Pago: $monto_total";

  $nrobd=$bd->query("SELECT * FROM movimientos ORDER BY nro_movimiento DESC");
  $nro_row=$nrobd->fetch_assoc();
  $nro_movimiento=$nro_row['nro_movimiento']+1;
  $cedula_usu=$_SESSION[$bd_base.'_cedula_usu'];
  $concepto= "PAGO POR CONCEPTO DE PAGO ESPECIAL DEL MES DE " . $nombreMes;
  $buscar_registro=$bd->query("SELECT * FROM movimientos WHERE concepto = '$concepto'");
  $id_movibd=$buscar_registro->fetch_assoc();
  $id_movi=$id_movibd['id_movimiento'];

  $consulta_partida = $bd->query("SELECT * FROM partidas WHERE cod_partida='$partida'");
  $partidarow = $consulta_partida->fetch_assoc();
  $partida=$partidarow['id_partida'];

  if($buscar_registro->num_rows <> 1){		
    $movi=$bd->query("INSERT INTO movimientos(fecha_movimiento,fecha_oficio,id_departamento,nro_oficio,id_operacion,nro_movimiento,id_beneficiario,concepto,fecha_reg,cedula_usu) VALUES ('$fecha','$fecha','1','1','3','$nro_movimiento','1','$concepto','$fecha','$cedula_usu')");

    if($movi){
      $validar=$bd->query("SELECT * FROM movimientos_detalles WHERE id_movimiento='$id_movi'");
      if($validar->num_rows == 0){
        $ultimo_movimiento = $bd->query("SELECT id_movimiento FROM movimientos ORDER BY id_movimiento DESC LIMIT 1");
        $row = $ultimo_movimiento->fetch_assoc();
        $id_movi = $row['id_movimiento'];

        $insertar_detalles = $bd->query("INSERT INTO movimientos_detalles (id_movimiento,id_partida, base,por_retencion,monto) VALUES ('$id_movi','$partida', '0.00', NULL, '$monto_total')");
        
        if($insertar_detalles){
          echo "<hr>REGISTRO EXITOSO<hr>";
        } else {
          echo "<hr>ERROR EN EL REGISTRO<hr>";
        }
      } else {
        echo "<hr>LOS DETALLES DEL PAGO CORRESPONDIENTE YA HAN SIDO REGISTRADOS Y NO SE PUEDEN DUPLICAR<hr>";
      }
    }
  }
}
?>

</body>
</html>