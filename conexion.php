<!--http://localhost/tienda-zapatillas/conexion.php-->
<?php
//Conectar con la base de datos

//Datos de conexión
$servidor = "sql305.byethost7.com";
$usuario = "b7_40720392";
$password = "rtLnhipD*E4_fLJ";
$basedatos = "b7_40720392_ckzapatillas";

//Crear conexión
$conexion = new mysqli($servidor, $usuario, $password, $basedatos);

//Verificación en caso de error
if ($conexion->connect_error) {
    die("Error de conexión: ".$conexion->connect_error);
}

//Configuración codificación caracteres
$conexion->set_charset("utf8mb4");







?>