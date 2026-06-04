<?php
include ('../funciones/funciones.php');
// Año recibido desde formulario
$año = intval($_POST['anio']); // ejemplo: 2026
$nombre_bd = "scp_satrimez_" . $año;

// Conexión a MySQL
$conexion = @mysqli_connect('localhost', 'root', '');
if (!$conexion) {
    mensaje("error", "ERROR AL CONECTAR, CONSULTE AL ADMINISTRADOR DEL SISTEMA");
    exit;
}

// Base de datos origen (modelo)
$bd_origen = $bd_base; // AJUSTA este nombre a tu BD modelo
//echo $bd_base;exit;

// Crea la nueva base
mysqli_query($conexion, "DROP DATABASE IF EXISTS `$nombre_bd`");
mysqli_query($conexion, "CREATE DATABASE `$nombre_bd`");
mysqli_query($conexion, "ALTER DATABASE `$nombre_bd` DEFAULT CHARACTER SET utf8 COLLATE utf8_spanish_ci");

// Selecciona la nueva BD
mysqli_select_db($conexion, $nombre_bd);

// Obtiene todas las tablas de la BD origen
$res_tablas = mysqli_query($conexion, "SHOW TABLES FROM `$bd_origen`");
if (!$res_tablas) {
    mensaje("error", "No se pudo obtener las tablas de la BD origen: " . mysqli_error($conexion));
    exit;
}

// Tablas que deben quedar vacías
$tablas_limpias = [
    "conciliaciones",
    "facturas",
    "movimientos_detalles",
    "movimientos",
    "pagos_mov",
    "pagos",
    "retenciones",
    "requisiciones",
    "requisiciones_detalles",
    "partidas"
];

// Desactiva chequeo de claves foráneas
mysqli_query($conexion, "SET FOREIGN_KEY_CHECKS=0");

while ($row = mysqli_fetch_row($res_tablas)) {
    $tabla = $row[0];
    $res_create = mysqli_query($conexion, "SHOW CREATE TABLE `$bd_origen`.`$tabla`");
    if ($res_create) {
        $row_create = mysqli_fetch_assoc($res_create);
        $create_sql = $row_create['Create Table'];
        mysqli_query($conexion, $create_sql);

        if (!in_array($tabla, $tablas_limpias)) {
            mysqli_query($conexion, "INSERT INTO `$nombre_bd`.`$tabla` SELECT * FROM `$bd_origen`.`$tabla`");
        }
    }
}

// Reactiva chequeo de claves foráneas
mysqli_query($conexion, "SET FOREIGN_KEY_CHECKS=1");

mensaje("exito", "Base de datos '$nombre_bd' creada. Tablas configuradas copiadas y tablas de movimientos vacías.");
?>
