<?
/*
if (isset($_POST['descarga'])) {
    if (isset($_POST['empleado'])) {
        // Nombre del archivo
		$tipo=$_POST['tipo'];
		$hoy = date('m-d');
        $filename = $tipo . "_NOMINA_" . $hoy . ".txt";
        
        // Abrir el archivo para escribir
        $file = fopen($filename, "w");
        
        // Verificar si el archivo se abrió correctamente
        if ($file) {
            foreach ($_POST['empleado'] as $row) {
                // Escribir cada resultado en el archivo
                fwrite($file, $row . PHP_EOL);
            }
            // Cerrar el archivo
            fclose($file);
            
            // Forzar la descarga del archivo
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($filename));
            readfile($filename);
            exit;
        } else {
            echo "Error al abrir el archivo.";
        }
    } else {
        echo "error no hay datos";
    }
}*/

if (isset($_POST['descarga'])) {
    if (isset($_POST['PERSONAL'])) {
        // Nombre del archivo
		$tipo=$_POST['tipo'];
		$hoy = date('m-d');
		$directorio = "C:/Users/001/Downloads/";
        $filename = $directorio . $tipo . "_NOMINA_" . $hoy . ".txt";
        
        // Abrir el archivo para escribir
        $file = fopen($filename, "w");
        
        // Verificar si el archivo se abrió correctamente
        if ($file) {
            foreach ($_POST['PERSONAL'] as $row) {
                // Escribir cada resultado en el archivo
                fwrite($file, $row . PHP_EOL);
            }
            // Cerrar el archivo
            fclose($file);
            
            // Forzar la descarga del archivo
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($filename));
            readfile($filename);
            exit;
        } else {
            echo "Error al abrir el archivo.";
        }
    } else {
        echo "error no hay datos";
    }
}
?>