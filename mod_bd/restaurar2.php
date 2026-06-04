<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/></head>

<link type="text/css" rel="stylesheet" href="../main/estilo.php"/>
</head>

<body>
<table width="100%" height="100%">
  <tr>
    <td align="center">

<?php 
include("../funciones/funciones.php");

if (!isset($_FILES['archivo_sql']) || $_FILES['archivo_sql']['error'] !== UPLOAD_ERR_OK) {
    mensaje("error", "ERROR: No se recibió un archivo válido.");
    exit;
}

$archivo_tmp = $_FILES['archivo_sql']['tmp_name'];
$archivo_nombre = $_FILES['archivo_sql']['name'];

$array = explode("_", pathinfo($archivo_nombre, PATHINFO_FILENAME));
if (count($array) < 3) {
    mensaje("error", "ERROR: El nombre del archivo no tiene el formato esperado.");
    exit;
}

$nombre_bd = $array[0] . "_" . $array[1] . "_" . $array[2];
if (!preg_match('/^[a-zA-Z0-9_]+$/', $nombre_bd)) {
    mensaje("error", "ERROR: Nombre de base de datos inválido.");
    exit;
}

$conexion = @mysqli_connect('localhost', 'root', '');
if (!$conexion) {
    mensaje("error", "ERROR AL CONECTAR, CONSULTE AL ADMINISTRADOR DEL SISTEMA");
    exit;
}

mysqli_query($conexion, "DROP DATABASE IF EXISTS `$nombre_bd`");
mysqli_query($conexion, "CREATE DATABASE `$nombre_bd`");
mysqli_select_db($conexion, $nombre_bd);
mysqli_query($conexion, "ALTER DATABASE `$nombre_bd` DEFAULT CHARACTER SET utf8 COLLATE utf8_spanish_ci");

// Lee el archivo SQL
$sql = file_get_contents($archivo_tmp);
if ($sql === false) {
    mensaje("error", "ERROR: No se pudo leer el archivo SQL.");
    exit;
}

// Ejecuta múltiples sentencias
if (mysqli_multi_query($conexion, $sql)) {
    mensaje("exito", "IMPORTACIÓN DE BASE DE DATOS<br><br>'" . strtoupper($nombre_bd) . "'<br><br>EXITOSA");
} else {
    mensaje("error", "ERROR AL IMPORTAR BASE DE DATOS<br><br>'" . strtoupper($nombre_bd) . "'<br><br>Detalles: " . mysqli_error($conexion));
}
?>
  
	</td>
  </tr>
</table>    

</body>
</html>