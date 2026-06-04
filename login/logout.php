<?php                           
include("../main/conexion.php");
error_reporting(0);
ini_set('display_errors', '0');                                       
$usuario = $_SESSION[$bd_base.'_usuario'];
session_destroy();                              
header('Location: ../login/index.php');
?>                                       