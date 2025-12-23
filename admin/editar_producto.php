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
$sql = "SELECT nombre, descripcion, precio, stock, categoria, imagen FROM productos WHERE id = ?";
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
$descripcion = $producto['descripcion'];
$precio = $producto['precio'];
$stock = $producto['stock'];
$categoria = $producto['categoria'];
$imagen_actual = $producto['imagen'];

// Procesar actualización
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Recoger datos
    $nuevo_nombre = trim($_POST['nombre']);
    $nueva_descripcion = trim($_POST['descripcion']);
    $nuevo_precio = floatval($_POST['precio']);
    $nuevo_stock = intval($_POST['stock']);
    $nueva_categoria = trim($_POST['categoria']);
    
    // Manejar imagen
    $imagen_final = $imagen_actual; // Por defecto, mantener la actual
    
    if (isset($_FILES['nueva_imagen']) && $_FILES['nueva_imagen']['error'] === 0) {
        $imagen = $_FILES['nueva_imagen'];
        $extension = pathinfo($imagen['name'], PATHINFO_EXTENSION);
        $nuevo_nombre_imagen = uniqid() . '.' . $extension;
        $destino = '../assets/img/' . $nuevo_nombre_imagen;
        
        if (move_uploaded_file($imagen['tmp_name'], $destino)) {
            // Si se subió nueva imagen, usar esa
            $imagen_final = $nuevo_nombre_imagen;
            
            // Opcional: borrar la imagen anterior si existe
            if ($imagen_actual && file_exists('../assets/img/' . $imagen_actual)) {
                unlink('../assets/img/' . $imagen_actual);
            }
        }
    }
    
    // Actualizar en BD
    $sql_update = "UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, 
                   stock = ?, categoria = ?, imagen = ? WHERE id = ?";
    $stmt_update = $conexion->prepare($sql_update);
    $stmt_update->bind_param("ssdissi", $nuevo_nombre, $nueva_descripcion, $nuevo_precio, 
                            $nuevo_stock, $nueva_categoria, $imagen_final, $id);
    
    if ($stmt_update->execute()) {
        header('Location: productos.php?editado=1');
        exit();
    } else {
        $error = "Error al actualizar: " . $conexion->error;
    }
}


?>
<?php include '../includes/header.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>

<div class="admin-container">
    <h1>Editar Producto #<?php echo $id; ?></h1>
    
    <nav class="admin-nav">
        <a href="productos.php">← Volver a Productos</a>
    </nav>
    
    <hr>
    <?php if (isset($error)): ?>
        <div class="error-mensaje"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <div class="login-container">
        <form method="POST" action="" class="login-form" enctype="multipart/form-data">
            <div class="form-group">
                <label for="nombre">Nombre:</label>
                <input type="text" name="nombre" id="nombre" 
                       value="<?php echo htmlspecialchars($nombre); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="descripcion">Descripción:</label>
                <textarea name="descripcion" id="descripcion" rows="3"><?php echo htmlspecialchars($descripcion); ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="precio">Precio (€):</label>
                <input type="number" step="0.01" name="precio" id="precio" 
                       value="<?php echo $precio; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="stock">Stock:</label>
                <input type="number" name="stock" id="stock" 
                       value="<?php echo $stock; ?>">
            </div>
            
            <div class="form-group">
                <label for="categoria">Categoría:</label>
                <input type="text" name="categoria" id="categoria" 
                       value="<?php echo htmlspecialchars($categoria); ?>">
            </div>
            
            <div class="form-group">
                <label for="imagen">Imagen actual:</label>
                <?php if ($imagen_actual): ?>
                    <div>
                        <img src="../assets/img/<?php echo $imagen_actual; ?>" width="100">
                        <br>
                        <small><?php echo $imagen_actual; ?></small>
                    </div>
                <?php else: ?>
                    <p>Sin imagen</p>
                <?php endif; ?>
                
                <label for="nueva_imagen">Cambiar imagen</label>
                <input type="file" name="nueva_imagen" id="nueva_imagen" accept="image/*">
            </div>
            
            <div class="botones-formulario-admin">
                <button type="submit" class="btn-admin-principal">Guardar Cambios</button>
                <a href="productos.php" class="btn-admin-secundario">Cancelar</a>
            </div>
            
        </form>
    </div>
</div>

</body>
</html>

<?php include '../includes/footer.php'; ?>