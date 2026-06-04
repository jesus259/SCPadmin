<?php
include("../login/logueado.php");
include("../funciones/funciones.php");

if (isset($_GET['id'])) {
    $bonoId = intval($_GET['id']);
    $query = "SELECT * FROM adicionales_nomina WHERE id = $bonoId AND estado='ACTIVO'";
    $result = $conf->query($query);

    if ($result && $row = $result->fetch_assoc()) {
        echo json_encode(['monto' => $row['monto'], 'partida' => $row['partida']]);   
    } else {
        echo json_encode(['monto' => null, 'partida' => null]);
    }
} else {
    echo json_encode(['monto' => null, 'partida' => null]);
}
?>