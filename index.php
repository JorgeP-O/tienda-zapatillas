<?php
// ACTIVAR ERRORES PARA DEBUG
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

// ... el resto de tu código
?>
<!--http://localhost/tienda-zapatillas/-->
<?php
//Incluimos archivo de config y contenido
require_once 'config.php';
include 'includes/header.php'; ?>
<main style="text-align: center; padding: 60px 20px;">
    <h1>SportShoes</h1>
    <p>Tu tienda de zapatillas deportivas</p>
    <br>
    <a href="cliente/catalogo.php" class="btn-admin-principal">
        Ver Catálogo de Productos
    </a>
</main>

<?php include 'includes/footer.php'; ?>