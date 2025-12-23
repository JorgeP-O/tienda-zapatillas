<?php
// añadir_carrito.php

// Iniciar sesión
session_start();

// Definir BASE_URL si no está definido
if (!defined('BASE_URL')) {
    define('BASE_URL', 'https://ckzapatillas.byethost7.com/');
}
// Verificación llegada producto
if (!isset($_POST['producto_id'])) {
    header('Location: ' . BASE_URL . 'cliente/catalogo.php');
    exit();
}

$producto_id = intval($_POST['producto_id']);

// Si usuario NO está logueado
if (!isset($_SESSION['logueado']) || $_SESSION['logueado'] !== true) {
    // Guardar producto pendiente
    $_SESSION['producto_pendiente'] = $producto_id;
    
    // Redirigir a login
    header('Location: ' . BASE_URL . 'login.php?msg=carrito');
    exit();
}

// Usuario SÍ está logueado - Inicializar carrito
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Añadir/actualizar producto en carrito
if (isset($_SESSION['carrito'][$producto_id])) {
    $_SESSION['carrito'][$producto_id]['cantidad'] += 1;
} else {
    $_SESSION['carrito'][$producto_id] = [
        'cantidad' => 1,
        'fecha' => date('Y-m-d H:i:s')
    ];
}

// Redirigir al carrito
header('Location: ' . BASE_URL . 'cliente/carrito.php');
exit();
?>





?>