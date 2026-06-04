<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

if(isset ($_POST['reg_adi'])){
	$descripcion=$_POST['desc'];
	$resolucion=$_POST['resolucion'];
	$monto=$_POST['monto'];
	$estado = "ACTIVO";
	$tipo = $_POST['tipo'];
	$acro = $_POST['acro'];
  $partida = $_POST['partida'];
	
	$reg= $conf->query("INSERT INTO adicionales_nomina (descripcion,resolucion,estado,monto,tipo,acronimo,partida) VALUES ('$descripcion','$resolucion','$estado','$monto','$tipo','$acro','$partida')");
	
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

<STYLE>
.container2 {
    position: relative; /* Para posicionar la nota de ayuda */
}

.nota {
    display: none; /* Oculta la nota de ayuda por defecto */
    background-color: #f9f9f9;
    border: 1px solid #ccc;
    padding: 10px;
    position: absolute; /* Posiciona la nota de ayuda */
    top: 40px; /* Ajusta la posición vertical */
    left: 0;
    width: 250px; /* Ancho de la nota de ayuda */
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    z-index: 10; /* Asegura que la nota esté por encima de otros elementos */
}
</STYLE>
</head>

<body>

<table width="100%" height="100%">
  <tr>
    <td>
    <form method="POST" name="formulario" id="formulario" onSubmit="return confirm('¿ESTA SEGURO QUE DESEA CONTINUAR?')" >
  <table width="400" align="center" class="tabla_formulario">
    <thead><tr>
      <td>REGISTRAR ADICIONAL A NOMINA</td>
    </tr></thead>
    <tr>
      <td align="center">&nbsp;</td>
    </tr>
    <tr>
      <td align="center"><strong>DESCRIPCION&nbsp;</strong>
        <input name="desc" type="text" required /></td>
    </tr>
      <tr>
        <td align="center"><strong>RESOLUCION</strong> &nbsp;
          <input name="resolucion" type="text" required /></td>
      </tr>
      <tr>
        <td align="center"><strong>MONTO</strong>
          <input name="monto" type="number" required /></td>
      </tr>
	  <tr>
        <td align="center"><strong>TIPO</strong>
		<div class="container2">
			<label for="inputAyuda"></label>
          <input name="tipo" type="number" id="inputAyuda" required /></td>
		  <div id="notaAyuda" class="nota">EL TIPO DE ADICIONAL DEFINE EL DESTINO DEL MISMO A FIN DEL CALCULO DE NOMINA; Y EN LA IMPRESION DEL CORRESPONDIENTE REPORTE, SIENDO UNO (1) PARA BONOS Y DOS (2) PARA ADICIONALES</div>
		</DIV>
      </tr>
	  <tr>
        <td align="center"><strong>ACRONIMO</strong>
		<div class="container2">
			<label for="inputAyuda"></label>
          <input name="acro" type="text" id="inputAyuda" required /></td>
		  <div id="notaAyuda" class="nota">EL ACRONIMO AYUDA A SINTETIZAR LA DESCRIPCION CON LA FINALIDAD DE BRINDAR UNA MEJOR ESTRUCTURACION EN EL REPORTE NOMINA, TENGA EN CUENTA QUE LA LONGITUD DEL ACRONIMO AFECTARA EL TAMAÑO DE LA CELDA EN EL REPORTE NOMINA, SE RECOMIENDA USAR SIGLAS Y PUNTOS PARA ACORTAR FRASES</div>
		</DIV>
      </tr>
	  <tr>
        <td align="center"><strong>PARTIDA DE CARGA</strong>
          <select name="partida">
            <?$partidasbd = $bd->query("SELECT * FROM partidas");
				$partidas = $partidasbd->fetch_all(MYSQLI_ASSOC); // Obtener todas las filas de una vez
				foreach ($partidas as $partida) { ?>
					<option value="<? echo $partida['cod_partida']; ?>"><? echo $partida['partida']." - ".$partida['cod_partida']; ?></option>
				<?php } ?>
          </select>
		</td>
      </tr>
        <tr>
          <td align="center">&nbsp;</td>
        </tr>
        <tfoot>
        <tr>
      <td align="center"><input name="reg_adi" type="submit" value="REGISTRAR"/></td>
    </tr></tfoot>
    </table>
</form>

</td>
  </tr>
</table>
<script>
        const input = document.getElementById('inputAyuda');
        const nota = document.getElementById('notaAyuda');

        input.addEventListener('focus', () => {
            nota.style.display = 'block'; // Muestra la nota de ayuda al hacer clic
        });

        input.addEventListener('blur', () => {
            nota.style.display = 'none'; // Oculta la nota de ayuda al salir del input
        });
    </script>
</body>
</html>