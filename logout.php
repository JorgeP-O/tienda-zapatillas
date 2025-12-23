<?php
// Archivo para eliminar la sesión existente

//Iniciar sesión (para poder acceder a $_SESSION)
require_once 'config.php';

//Vaciar TODOS los datos de $_SESSION
$_SESSION = [];

//Destruir la información de la sesión
if (session_destroy()) {
    echo "Sesión destruida<br>";
} else {
    echo "Error al destruir sesión<br>";
}

// 3. Forzar nueva sesión ID
session_regenerate_id(true);

//Redirigir a la página principal
header('Location: ' . BASE_URL . 'index.php');

exit();
?>