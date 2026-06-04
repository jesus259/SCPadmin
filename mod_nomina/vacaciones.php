<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

if (isset($_POST['vacacionesP'])) {
    
    // Obtener empleados activos
    $consulta_personal = $bd->query("SELECT * FROM beneficiarios WHERE tipo='EMPLEADO' AND estado='ACTIVO'");

    if ($consulta_personal->num_rows > 0) {
        $anio_actual = date('Y');
        $empleados_registrados = 0; // Contador de empleados registrados

        while ($row_personal = $consulta_personal->fetch_assoc()) {
            $id_empleado = $row_personal['id_beneficiario'];

            // Verificar si el empleado ya tiene vacaciones planificadas este año
            $consulta_vacaciones = $bd->query("SELECT * FROM planificacion_vacaciones 
                                               WHERE id_empleado = '$id_empleado' 
                                               AND YEAR(fecha_fuero) = '$anio_actual'");

            if ($consulta_vacaciones->num_rows == 0) {
                // Reiniciar la fecha de fuero para cada empleado
                $fecha_fuero = date('Y-m-d'); // Fecha inicial (hoy)

                while (true) {
                    // Calcular fecha de retorno (15 días después)
                    $fecha_retorno = date('Y-m-d', strtotime($fecha_fuero . ' + 15 days'));

                    // Verificar si ya hay 2 empleados en el mismo rango de fechas
                    $consulta_rango = $bd->prepare("SELECT COUNT(*) AS total_registros 
                                                    FROM planificacion_vacaciones 
                                                    WHERE (fecha_fuero <= ? AND fecha_retorno >= ?)");
                    $consulta_rango->bind_param("ss", $fecha_retorno, $fecha_fuero);
                    $consulta_rango->execute();
                    $resultado_rango = $consulta_rango->get_result();
                    $row_rango = $resultado_rango->fetch_assoc();
                    $total_registros = $row_rango['total_registros'];

                    if ($total_registros < 2) {
                        // Insertar el registro
                        $sql_insert = $bd->prepare("INSERT INTO planificacion_vacaciones (id_empleado, fecha_fuero, fecha_retorno) 
                                                    VALUES (?, ?, ?)");
                        $sql_insert->bind_param("iss", $id_empleado, $fecha_fuero, $fecha_retorno);

                        if ($sql_insert->execute()) {
                            //echo "Empleado {$id_empleado} registrado con éxito en el rango {$fecha_fuero} - {$fecha_retorno}.<br>";
                            $empleados_registrados++;
                        } else {
                            echo "Error al registrar al empleado {$id_empleado}: " . $sql_insert->error . "<br>";
                        }
                        break; // Salir del bucle `while (true)` después de registrar al empleado
                    } else {
                        // Si ya hay 2 empleados en el rango, avanzar a la siguiente fecha
                        $fecha_fuero = date('Y-m-d', strtotime($fecha_fuero . ' + 1 day'));
                    }
                }
            }
        }

        echo "<br>Total de empleados registrados: {$empleados_registrados}.";
    } else {
        echo "No hay empleados activos para registrar.";
    }

    
}
// Consulta para obtener datos de vacaciones y empleados
$consulta_vacaciones = $bd->query("SELECT pv.fecha_fuero, pv.fecha_retorno, pv.id_empleado, 
                                         b.nombres, b.apellidos, b.rif_cedula
                                  FROM planificacion_vacaciones pv
                                  INNER JOIN beneficiarios b ON pv.id_empleado = b.id_beneficiario
                                  ORDER BY pv.fecha_fuero DESC");

$datos_vacaciones = array();

if ($consulta_vacaciones->num_rows > 0) {
    while ($row = $consulta_vacaciones->fetch_assoc()) {
        $datos_vacaciones[] = array(
            'fecha_fuero' => $row['fecha_fuero'],
            'fecha_retorno' => $row['fecha_retorno'], 
            'nombres' => $row['nombres'],
            'apellidos' => $row['apellidos'],
            'cedula' => $row['rif_cedula']
        );
    }
}

if(isset($_POST['eliminar'])){
	$del=$bd->query("DELETE FROM planificacion_vacaciones");
	if($del){header ('location: vacaciones.php');}
}

?>

<html>
<head>

<link href="../main/estilo.php" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<body>
<style>
.container {
  width: auto;
  display: flex;
  justify-content: space-around;
  padding: 20px;
}

.box {
  width: 45%;
  height: 100px;
  border: 2px solid #ccc;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  background: #f9f9f9;
  transition: all 0.3s ease;
}

.box:hover {
  transform: scale(1.02);
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.box h2 {
  font-size: 20px;
  color: #333;
  text-align: center;
}

/* Estilos Modal */
.modal {
  display: none;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.5);
}

.modal-content {
  background: #fff;
  width: 90%;
  /*max-width: 800px;*/
  margin: 50px auto;
  padding: 20px;
  border-radius: 8px;
  position: relative;
}

.close {
  position: absolute;
  right: 20px;
  top: 10px;
  font-size: 28px;
  cursor: pointer;
}

/* Estilos Tabla */
.tabla-vacaciones {
  width: 100%;
  border-collapse: collapse;
  margin-top: 20px;
}

.tabla-vacaciones th, .tabla-vacaciones td {
  padding: 12px;
  text-align: left;
  border-bottom: 1px solid #ddd;
}

.tabla-vacaciones th {
  background: #f5f5f5;
}

/* Estilos Calendario */
.calendario {
  width: 100%;
  /*max-width: 600px;*/
  margin: 20px auto;
}
</style>

<div class="container">
  <div class="box" onclick="abrirModalPlanificacion()">
    <h2>PLANIFICACIÓN DE VACACIONES</h2>
  </div>
  
  <div class="box" onclick="abrirModalEjecucion()">
    <h2>EJECUTAR PAGO DE VACACIONES</h2>
  </div>
</div>
<BR><HR><BR>
<div>
    <form method="POST">
        <input type="submit" name="vacacionesP" value="PLANIFICAR VACACIONES DEL EMPLEADO">
        <input type="submit" name="eliminar" value="ELIMINAR REGISTRO DE PLANIFICACION">
    </form>
    <? // Imprimir la lista de empleados sin vacaciones planificadas
        if (!empty($empleados_sin_vacaciones)) {
            echo "<h3>Empleados sin vacaciones planificadas para el año $anio_actual:</h3>";
            echo "<ul>";
            foreach ($empleados_sin_vacaciones as $empleado) {
                echo "<li>" . htmlspecialchars($empleado['nombre']) . " " . htmlspecialchars($empleado['apellido']) . htmlspecialchars($empleado['id']) ."</li>"; // Usar htmlspecialchars para evitar XSS
            }
            echo "</ul>";
        }?>
</div>

<?
            if (!empty($datos_vacaciones)) {
                echo "<h3>Empleados en Vacaciones:</h3>";
                echo "<ul>";
                foreach ($datos_vacaciones as $vacacion) {
                    $color = '#' . substr(md5($vacacion['cedula']), 0, 6);
                    $estilo = "background-color: $color; color: white; width: 40%; font-size: small;";
                    echo "<table class='tabla_lista' width='80%' align='center'><tbody><tr><td style='width:33%;'>". 
                         htmlspecialchars($vacacion['nombres']) . " " . 
                         htmlspecialchars($vacacion['apellidos']) . " - CI: ".
                         //htmlspecialchars($vacacion['cedula']) .
                         //"<br>Desde: " . htmlspecialchars($vacacion['fecha_fuero']) .
                         //" Hasta: " . htmlspecialchars($vacacion['fecha_retorno']) .
                         "</td>";
                    echo "<td style ='text-align: center; width:33%; $estilo'>".htmlspecialchars($vacacion['cedula'])."</td>";
                    echo "<td style='width:33%;'>". 
                         "<br>Desde: " . htmlspecialchars($vacacion['fecha_fuero']) .
                         " Hasta: " . htmlspecialchars($vacacion['fecha_retorno']) .
                         "</td></tr></tbody></table>";
                }
                echo "</ul>";
            } else {
                echo "<p>No hay empleados en período de vacaciones</p>";
            }
            ?>
<!-- Modal Planificación -->
<div id="modalPlanificacion" class="modal">
  <div class="modal-content">
    <span class="close" onclick="cerrarModal('modalPlanificacion')">&times;</span>
    <h2>Planificación de Vacaciones</h2>
    <div class="calendario">
      <div id="calendar">
        <div class="calendario-anual" style="max-height: 600px; overflow-y: auto;">
            <?php
            $year = date('Y');
            $meses = array('Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 
                        'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre');
            
            echo "<div style='display: flex; flex-wrap: wrap; justify-content: space-between;'>";
            
            for($mes = 1; $mes <= 12; $mes++) {
                if($mes % 4 == 1) {
                    echo "<div style='display: flex; width: 100%; justify-content: space-between; margin-bottom: 20px;'>";
                }
                
                echo "<div class='mes' style='width: 30%;'>";
                echo "<h3>" . $meses[$mes-1] . " " . $year . "</h3>";
                echo "<table class='calendario-tabla' style='border-collapse: collapse; width: 100%;'>";
                echo "<thead><tr>
                        <th style='border: 1px solid #ddd; padding: 8px; width: 14%;'>Lun</th>
                        <th style='border: 1px solid #ddd; padding: 8px; width: 14%;'>Mar</th>
                        <th style='border: 1px solid #ddd; padding: 8px; width: 14%;'>Mie</th>
                        <th style='border: 1px solid #ddd; padding: 8px; width: 14%;'>Jue</th>
                        <th style='border: 1px solid #ddd; padding: 8px; width: 14%;'>Vie</th>
                        <th style='border: 1px solid #ddd; padding: 8px; width: 14%;'>Sab</th>
                        <th style='border: 1px solid #ddd; padding: 8px; width: 14%;'>Dom</th>
                        </tr></thead>";
                echo "<tbody>";
                
                $primerDia = date('N', strtotime("$year-$mes-01"));
                $diasEnMes = date('t', strtotime("$year-$mes-01"));
                
                $dia = 1;
                $semanas = ceil(($primerDia + $diasEnMes - 1) / 7);
                
                for($s = 0; $s < $semanas; $s++) {
                    echo "<tr>";
                    for($d = 1; $d <= 7; $d++) {
                        if(($s == 0 && $d < $primerDia) || ($dia > $diasEnMes)) {
                            echo "<td style='border: 1px solid #ddd; padding: 8px; text-align: center; height: 30px;'></td>";
                        } else {
                            $fecha_actual = date('Y-m-d', strtotime("$year-$mes-$dia"));
                            $estilo = '';
                            $inicial = '';
                            $color = '';
                            
                            if(!empty($datos_vacaciones)) {
                                foreach($datos_vacaciones as $vacacion) {
                                    $fecha_inicio = $vacacion['fecha_fuero'];
                                    $fecha_fin = $vacacion['fecha_retorno'];
                                    
                                    if($fecha_actual >= $fecha_inicio && $fecha_actual <= $fecha_fin) {
                                        $inicial = '(' . substr($vacacion['nombres'], 0, 1) . ')';
                                        // Generar color aleatorio pero consistente para cada empleado
                                        $color = '#' . substr(md5($vacacion['cedula']), 0, 6);
                                        $estilo = "background-color: $color; color: white;";
                                        break;
                                    }
                                }
                            }
                            
                            echo "<td style='border: 1px solid #ddd; padding: 8px; text-align: center; height: 30px; $estilo'>$dia$inicial</td>";
                            $dia++;
                        
                        }
                    }
                    echo "</tr>";
                }
                
                echo "</tbody></table></div>";
                
                if($mes % 4 == 0) {
                    echo "</div>";
                }
            }
            
            if($mes % 4 != 0) {
                echo "</div>";
            }
            
            echo "</div>";
            ?>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Ejecución -->
<div id="modalEjecucion" class="modal">
  <div class="modal-content">
    <span class="close" onclick="cerrarModal('modalEjecucion')">&times;</span>
    <h2>Ejecución de Pago de Vacaciones</h2>
    <table class="tabla-vacaciones">
      <thead>
        <tr>
          <th>Cédula</th>
          <th>Nombre y Apellido</th>
          <th>Cargo</th>
          <th>Monto</th>
          <th>Acción</th>
        </tr>
      </thead>
      <tbody>
        <?php/*
        $query = "SELECT * FROM empleados WHERE estado='ACTIVO'";
        $result = $conf->query($query);
        
        while($row = $result->fetch_assoc()) {
          echo "<tr>";
          echo "<td>".$row['cedula']."</td>";
          echo "<td>".$row['nombres']." ".$row['apellidos']."</td>";
          echo "<td>".$row['cargo']."</td>";
          echo "<td>".number_format($row['sueldo_base'], 2)."</td>";
          echo "<td><button onclick='imprimir(".$row['id'].")'>Imprimir</button></td>";
          echo "</tr>";
        }*/
        ?>
      </tbody>
    </table>
  </div>
</div>

<script>
document.getElementById('campoEmpleado').addEventListener('click', function() {
    var nota = document.getElementById('notaEmpleado');
    nota.style.display = nota.style.display === 'block' ? 'none' : 'block';
});

function abrirModalPlanificacion() {
  document.getElementById('modalPlanificacion').style.display = 'block';
}

function abrirModalEjecucion() {
  document.getElementById('modalEjecucion').style.display = 'block';
}

function cerrarModal(modalId) {
  document.getElementById(modalId).style.display = 'none';
}

function imprimir(id) {
  // Función para imprimir el recibo de vacaciones
  window.open('imprimir_vacaciones.php?id=' + id, '_blank');
}

// Cerrar modal al hacer clic fuera del contenido
window.onclick = function(event) {
  if (event.target.className === 'modal') {
    event.target.style.display = 'none';
  }
}

</script>

<!-- Incluir FullCalendar -->


</body> 
</html>
