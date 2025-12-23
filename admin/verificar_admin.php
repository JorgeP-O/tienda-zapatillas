<?php
// includes/admin/verificar_admin.php

session_start();

if (!isset($_SESSION['logueado']) || $_SESSION['logueado'] !== true) {
    header('Location: /tienda-zapatillas/login.php');
    exit();
}

if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'admin') {
    header('Location: /tienda-zapatillas/index.php');
    exit();
}

?>