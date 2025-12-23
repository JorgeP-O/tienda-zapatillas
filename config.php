<?php
// DATOS BYETHOST
$host = "sql305.byethost7.com";
$usuario = "b7_40720392";
$password = "rtLnhipD*E4_fLJ";
$bd = "b7_40720392_ckzapatillas";


$conexion = new mysqli($host, $usuario, $password, $bd);

if ($conexion->connect_error) {
    die("Error BD: " . $conexion->connect_error);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Configurar hora
date_default_timezone_set('Europe/Madrid');
$conexion->query("SET time_zone = '+01:00';");
$conexion->set_charset("utf8mb4");

define('BASE_URL', 'https://ckzapatillas.byethost7.com/');
?>