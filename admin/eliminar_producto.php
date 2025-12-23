<?php
require_once 'verificar_admin.php';
require_once '../config.php';

// Obtener ID
$id = $_GET['id'] ?? 0;
if ($id == 0) {
    header('Location: productos.php');
    exit();
}

// Obtener datos del producto
$sql = "SELECT nombre, imagen FROM productos WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    header('Location: productos.php');
    exit();
}

$producto = $resultado->fetch_assoc();
$nombre = $producto['nombre'];
$imagen = $producto['imagen'];

// Procesar eliminación si se confirmó
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar'])) {
    
    // Eliminar imagen si existe
    if ($imagen && file_exists('../assets/img/' . $imagen)) {
        unlink('../assets/img/' . $imagen);
    }
    
    // Eliminar de BD
    $sql_delete = "DELETE FROM productos WHERE id = ?";
    $stmt_delete = $conexion->prepare($sql_delete);
    $stmt_delete->bind_param("i", $id);
    
    if ($stmt_delete->execute()) {
        header('Location: productos.php?eliminado=1');
        exit();
    } else {
        $error = " Error al eliminar: " . $conexion->error;
    }
}
?>
<?php include '../includes/header.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Producto - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>

<div class="admin-container">
    <h1>Eliminar Producto</h1>
    
    <nav class="admin-nav">
        <a href="productos.php">← Volver a Productos</a>
    </nav>
    
    <hr>
    
    <div class="mensaje-advertencia">
        <h2>¿Estás seguro de que quieres eliminar este producto?</h2>
        
        <div class="usuario-info">
            <p><strong>Nombre:</strong> <?php echo htmlspecialchars($nombre); ?></p>
            <p><strong>ID:</strong> <?php echo $id; ?></p>
            <?php if ($imagen): ?>
                <p><strong>Imagen:</strong> <?php echo $imagen; ?></p>
                <img src="../assets/img/<?php echo $imagen; ?>" width="100">
            <?php endif; ?>
        </div>
        
        <p class="advertencia-texto">
             Esta acción no se puede deshacer. El producto será eliminado permanentemente.
        </p>
        
        <form method="POST" action="">
            <div class="botones-formulario-admin">
                <button type="submit" name="confirmar" class="btn-admin-principal">
                    Sí, eliminar producto
                </button>
                <a href="productos.php" class="btn-admin-secundario">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

</body>
</html>

<?php include '../includes/footer.php'; ?>