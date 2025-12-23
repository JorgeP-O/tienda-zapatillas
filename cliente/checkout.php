<?php
//Página para finalizar compra

//Incluir configuración y conexión
require_once '../config.php';

//Verificación usuario logueado
if (!isset($_SESSION['logueado']) || $_SESSION['logueado'] !== true) {
    // Si NO está logueado, redirigir a login
    header('Location: ' . BASE_URL . 'login.php');
    exit();
}

// Verificar que el carrito no esté vacío
if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    // Si el carrito está vacío, redirigir al catálogo
    header('Location: ' . BASE_URL . 'cliente/catalogo.php');
    exit();
}


//Header de navegación
include '../includes/header.php';
?>

<main class="checkout-container">
    <h1>Finalizar Compra</h1>
    
    <div class="checkout-resumen">
        <h2>Resumen de tu pedido</h2>
    
        <?php
        // Obtener detalles de productos del carrito
        if (isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])) {
        $ids_carrito = array_keys($_SESSION['carrito']);
            if (!empty($ids_carrito)) {
                $marcadores = implode(',', array_fill(0, count($ids_carrito), '?'));
                $sql = "SELECT id, nombre, precio FROM productos WHERE id IN ($marcadores)";
                $stmt = $conexion->prepare($sql);
                $tipos = str_repeat('i', count($ids_carrito));
                $stmt->bind_param($tipos, ...$ids_carrito);
                $stmt->execute();
                $resultado = $stmt->get_result();
                 // Mostrar productos
                while ($producto = $resultado->fetch_assoc()) {
                    $id = $producto['id'];
                    $cantidad = $_SESSION['carrito'][$id]['cantidad'];
                    $subtotal = $producto['precio'] * $cantidad;
                ?>
                <div class="producto-resumen">
                    <p>
                        <strong><?php echo $producto['nombre']; ?></strong> × 
                        <?php echo $cantidad; ?> = 
                        <?php echo number_format($subtotal, 2); ?>€
                    </p>
                </div>
                <?php
                }
                 // Calcular total
                $total = 0;
                $resultado->data_seek(0); // Volver al inicio del resultado
                while ($producto = $resultado->fetch_assoc()) {
                    $id = $producto['id'];
                    $cantidad = $_SESSION['carrito'][$id]['cantidad'];
                    $total += $producto['precio'] * $cantidad;
                }
                ?>
                <div class="checkout-total">
                    <h3>Total: <?php echo number_format($total, 2); ?>€</h3>
                </div>
        <?php                   
            }   
        }
        ?>
        <!-- Formulario checkout -->
        <div class="checkout-formulario">
        <h2>Datos de envío</h2>
    
        <form method="POST" action="procesar_pedido.php" class="form-envio">
            <div class="form-group">
                <label for="nombre">Nombre completo:</label>
                <input type="text" name="nombre" id="nombre" 
                   value="<?php echo $_SESSION['usuario_nombre'] ?? ''; ?>" 
                   required>
            </div>
        
            <div class="form-group">
                <label for="direccion">Dirección:</label>
                <textarea name="direccion" id="direccion" rows="3" required></textarea>
            </div>
            
            <div class="form-group">
                <label for="telefono">Teléfono:</label>
                <input type="tel" name="telefono" id="telefono" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" 
                    value="<?php echo $_SESSION['usuario_email'] ?? ''; ?>" 
                    required>
            </div>
        
        <button type="submit" class="btn-confirmar">Confirmar Pedido</button>
    </form>
</div>



    </div>
</main>


<?php
//Footer página
include '../includes/footer.php'; 
?>



