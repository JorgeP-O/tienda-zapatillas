<!DOCTYPE html>

<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda de zapatillas</title>
    <link rel="stylesheet" href="<?php echo BASE_URL;?>assets/css/style.css?v=<?php echo time(); ?>">
    
</head>
<body>
<!--ENCABEZADO CON LOGO Y TÍTULO-->
    <header class="header">
        <div class="logo">
            <img src="<?php echo BASE_URL;?>assets/img/logo.png" alt="SportShoes - Tienda de zapatillas" class="logo-img">
            <div class="logo-text">
            <h1>SportShoes</h1>
            <p class="tagline">Tu tienda de zapatillas deportivas</p>
            </div>
        </div>
    </header>  


<!--MENU DE NAVEGACIÓN-->
    <nav>
        <ul>
            <li><a href="<?php echo BASE_URL;?>index.php">Inicio</a></li>
            <li><a href="<?php echo BASE_URL;?>cliente/catalogo.php">Catálogo</a></li>
            <?php if (!empty($_SESSION['logueado']) && $_SESSION['logueado'] && isset($_SESSION['usuario_nombre'])): ?>
            <!-- SI el usuario está logueado, muestra esto. -->
            <li><a href="#"><?php echo $_SESSION['usuario_nombre']; ?></a></li>
            
            <!--Si es admin, mostrar enlace al panel -->
            <?php if ($_SESSION['usuario_tipo'] === 'admin'): ?>
                <li><a href="<?php echo BASE_URL; ?>admin/">Panel Admin</a></li>
            <?php endif; ?>
            
            <li><a href="<?php echo BASE_URL; ?>logout.php?t=<?php echo time(); ?>">Cerrar sesión</a></li>
        <?php else: ?>
            <!-- SI NO está logueado, muestra login/registro. -->
            <li><a href="<?php echo BASE_URL; ?>login.php">Login</a></li>
            <li><a href="<?php echo BASE_URL; ?>registro.php">Registro</a></li>
            <?php endif; ?>
            <li><a href="<?php echo BASE_URL;?>cliente/carrito.php">Carrito</a></li>
        </ul>
    </nav>