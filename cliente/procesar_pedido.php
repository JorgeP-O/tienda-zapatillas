<?php
// procesar_pedido.php - Procesa el formulario de checkout

//Incluir configuración
require_once '../config.php';

//Verificar que se envió por POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'cliente/catalogo.php');
    exit();
}

// Verificar que el usuario está logueado
if (!isset($_SESSION['logueado']) || $_SESSION['logueado'] !== true) {
    header('Location: ' . BASE_URL . 'login.php');
    exit();
}

// Verificar que el carrito no esté vacío
if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    header('Location: ' . BASE_URL . 'cliente/catalogo.php');
    exit();
}

// Recoger y validar datos del formulario
$nombre = trim($_POST['nombre'] ?? '');
$direccion = trim($_POST['direccion'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$email = trim($_POST['email'] ?? '');

// Validaciones básicas
$errores = [];

if (empty($nombre)) {
    $errores[] = "El nombre es obligatorio";
}

if (empty($direccion)) {
    $errores[] = "La dirección es obligatoria";
}

if (empty($telefono)) {
    $errores[] = "El teléfono es obligatorio";
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "El email no es válido";
}

// Mostrar errores si los hay
if (!empty($errores)) {
    echo "<h2>❌ Errores:</h2>";
    foreach ($errores as $error) {
        echo "<p>$error</p>";
    }
    echo "<p><a href='checkout.php'>Volver a corregir</a></p>";
    exit();
}

// Calcular total del pedido
require_once '../conexion.php';

$ids_carrito = array_keys($_SESSION['carrito']);
$total = 0;

if (!empty($ids_carrito)) {
    $marcadores = implode(',', array_fill(0, count($ids_carrito), '?'));
    $sql = "SELECT id, precio FROM productos WHERE id IN ($marcadores)";
    $stmt = $conexion->prepare($sql);
    $tipos = str_repeat('i', count($ids_carrito));
    $stmt->bind_param($tipos, ...$ids_carrito);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    while ($producto = $resultado->fetch_assoc()) {
        $id = $producto['id'];
        $cantidad = $_SESSION['carrito'][$id]['cantidad'];
        $total += $producto['precio'] * $cantidad;
    }
}


// Guardar pedido en la base de datos
try {
    // Iniciar transacción
    $conexion->begin_transaction();


    // Insertar pedido
    $sql_pedido = "INSERT INTO pedidos (usuario_id, total, direccion_envio) 
                VALUES (?, ?, ?)";

    $stmt_pedido = $conexion->prepare($sql_pedido);

    if (!$stmt_pedido) {
    echo "<p>Error preparando consulta: " . $conexion->error . "</p>";
    exit();
    }

    $stmt_pedido->bind_param("ids", 
    $_SESSION['usuario_id'],
    $total,                  
    $direccion                
    );


    $ejecutado = $stmt_pedido->execute();


    if (!$ejecutado) {
        echo "<p>Error ejecutando consulta: " . $stmt_pedido->error . "</p>";
        exit();
    }

    $pedido_id = $conexion->insert_id;

    // Guardar los productos del pedido en detalles_pedido

    
    // Consulta para insertar cada producto
    $sql_detalle = "INSERT INTO detalles_pedido (pedido_id, producto_id, cantidad, precio_unitario) 
                    VALUES (?, ?, ?, ?)";
    
    // Preparar la sentencia UNA vez (más eficiente)
    $stmt_detalle = $conexion->prepare($sql_detalle);
    
    if (!$stmt_detalle) {
        throw new Exception("Error preparando detalles: " . $conexion->error);
    }

}  catch (Exception $e) {
        $conexion->rollback();
    // Página de error
    ?>
    <!DOCTYPE html>
    <html>
    <head><title>Error</title></head>
    <body>
        <h1>Error en el pedido</h1>
        <p><?php echo htmlspecialchars($e->getMessage()); ?></p>
        <p><a href="checkout.php">Volver al checkout</a></p>
    </body>
    </html>
    <?php
    
    exit();
}
       // Recorrer cada producto en el carrito
    foreach ($_SESSION['carrito'] as $producto_id => $item) {

        
        
        // Obtener precio actual del producto desde BD
        $sql_precio = "SELECT precio FROM productos WHERE id = ?";
        $stmt_precio = $conexion->prepare($sql_precio);
        $stmt_precio->bind_param("i", $producto_id);
        $stmt_precio->execute();
        $resultado_precio = $stmt_precio->get_result();
        $producto = $resultado_precio->fetch_assoc();
        
        $precio_actual = $producto['precio'];
        $cantidad = $item['cantidad'];

        // Vincular parámetros para insertar en detalles_pedido
        $stmt_detalle->bind_param("iiid",
            $pedido_id,
            $producto_id,
            $cantidad,
            $precio_actual
        );
        
        // Ejecutar inserción
        if (!$stmt_detalle->execute()) {
            throw new Exception("Error insertando producto $producto_id: " . $stmt_detalle->error);
        }
            // Confirmar todos los cambios en la BD
    $conexion->commit();

    
    
    // Vaciar el carrito (ya se procesó)
    $_SESSION['carrito'] = [];
        
    }
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Pedido Confirmado - SportShoes</title>
        <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    </head>
    <body>
        <?php include '../includes/header.php'; ?>
        
        <main class="confirmacion-container">
            <div class="confirmacion-icono">🎉</div>
            <h1>¡Pedido Confirmado!</h1>
            
            <div class="confirmacion-detalles">
                <p><strong>Número de pedido:</strong> #<?php echo $pedido_id; ?></p>
                <p><strong>Total:</strong> <?php echo number_format($total, 2); ?>€</p>
                <p><strong>Dirección de envío:</strong><br><?php echo nl2br(htmlspecialchars($direccion)); ?></p>
                <p><strong>Email de confirmación:</strong> <?php echo htmlspecialchars($email); ?></p>
            </div>
            
            <div class="confirmacion-mensaje">
                <p>Hemos enviado un email de confirmación a <strong><?php echo htmlspecialchars($email); ?></strong></p>
                <p>Tu pedido será procesado en 24-48 horas.</p>
            </div>
            
            <div class="btn-confirmacion">
                <a href="catalogo.php" class="btn-seguir-comprando">Seguir Comprando</a>

            </div>
        </main>
        
        <?php include '../includes/footer.php'; ?>
    </body>
    </html>
<?php
exit();
    
?>