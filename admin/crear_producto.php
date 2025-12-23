<?php
require_once 'verificar_admin.php';
require_once '../config.php';

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Recoger datos
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $precio = floatval($_POST['precio']);
    $stock = intval($_POST['stock']);
    $categoria = trim($_POST['categoria']);
    $imagen_nombre = '';
    
    // Procesar imagen
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
        $imagen = $_FILES['imagen'];
        $extension = pathinfo($imagen['name'], PATHINFO_EXTENSION);
        $imagen_nombre = uniqid() . '.' . $extension;
        $destino = '../assets/img/' . $imagen_nombre;
        
        // Mover archivo
        if (move_uploaded_file($imagen['tmp_name'], $destino)) {
            // Imagen subida correctamente
        } else {
            $error = "Error al subir la imagen.";
        }
    }
    
    // Insertar en BD
    $sql = "INSERT INTO productos (nombre, descripcion, precio, stock, categoria, imagen) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ssdiss", $nombre, $descripcion, $precio, $stock, $categoria, $imagen_nombre);
    
    if ($stmt->execute()) {
        header('Location: productos.php?creado=1');
        exit();
    } else {
        $error = "Error al crear producto: " . $conexion->error;
    }
}

?>
<?php include '../includes/header.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Producto - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>

<div class="admin-container">
    <h1>Crear Nuevo Producto</h1>
    
    <nav class="admin-nav">
        <a href="productos.php">← Volver a Productos</a>
    </nav>
        
    <?php if (isset($error)): ?>
        <div class="error-mensaje"><?php echo $error; ?></div>
    <?php endif; ?>

    <hr>
    
    <div class="login-container">
        <form method="POST" action="" class="login-form" enctype="multipart/form-data">
            
            <div class="form-group">
                <label for="nombre">Nombre del producto:</label>
                <input type="text" name="nombre" id="nombre" required>
            </div>
            
            <div class="form-group">
                <label for="descripcion">Descripción:</label>
                <textarea name="descripcion" id="descripcion" rows="3"></textarea>
            </div>
            
            <div class="form-group">
                <label for="precio">Precio (€):</label>
                <input type="number" step="0.01" name="precio" id="precio" required>
            </div>
            
            <div class="form-group">
                <label for="stock">Stock disponible:</label>
                <input type="number" name="stock" id="stock" value="0">
            </div>
            
            <div class="form-group">
                <label for="categoria">Categoría:</label>
                <input type="text" name="categoria" id="categoria">
            </div>
            
            <div class="form-group">
                <label for="imagen">Imagen:</label>
                <input type="file" name="imagen" id="imagen" accept="image/*">
            </div>
            
            <div class="botones-formulario-admin">
                <button type="submit" class="btn-admin-principal">Crear Producto</button>
                <a href="productos.php" class="btn-admin-secundario">Cancelar</a>
            </div>
            
        </form>
    </div>
</div>

</body>
</html>

<?php include '../includes/footer.php'; ?>