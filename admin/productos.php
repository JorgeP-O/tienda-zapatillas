<?php
require_once 'verificar_admin.php';
require_once '../config.php';

// Consultar productos
$sql = "SELECT id, nombre, precio, stock, imagen, categoria FROM productos ORDER BY fecha_creacion DESC";
$resultado = $conexion->query($sql);
?>
<?php include '../includes/header.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Productos - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>

<div class="admin-container">
    <h1>Gestión de Productos</h1>
    <?php if (isset($_GET['editado']) && $_GET['editado'] == 1): ?>
    <div class="mensaje-exito">Producto actualizado correctamente.</div>
    <br>
<?php endif; ?>
    <?php if (isset($_GET['creado']) && $_GET['creado'] == 1): ?>
    <div class="mensaje-exito">Producto creado correctamente.</div>
    <br>
<?php endif; ?>
<?php if (isset($_GET['eliminado']) && $_GET['eliminado'] == 1): ?>
    <div class="mensaje-exito">Producto eliminado correctamente.</div>
    <br>
<?php endif; ?>
    
    <nav class="admin-nav">
        <a href="index.php">← Panel Principal</a> | 
        <a href="crear_producto.php">➕ Nuevo Producto</a>
    </nav>
    
    <hr>
    
    <!-- Tabla de productos -->
    <h2>Productos en Tienda</h2>
    
    <?php if ($resultado->num_rows > 0): ?>
        <table class="tabla-carrito">
            <tr>
                <th>ID</th>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Categoría</th>
                <th>Acciones</th>
            </tr>
            
            <?php while ($producto = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?php echo $producto['id']; ?></td>
                <td>
                    <?php if ($producto['imagen']): ?>
                        <img src="../assets/img/<?php echo $producto['imagen']; ?>" width="50" height="50">
                    <?php else: ?>
                        <span>Sin imagen</span>
                    <?php endif; ?>
                </td>
                <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                <td><?php echo $producto['precio']; ?> €</td>
                <td><?php echo $producto['stock']; ?></td>
                <td><?php echo htmlspecialchars($producto['categoria']); ?></td>
                <td>
                    <a href="editar_producto.php?id=<?php echo $producto['id']; ?>">Editar</a>
                    <a href="eliminar_producto.php?id=<?php echo $producto['id']; ?>"
                       onclick="return confirm('¿Eliminar este producto?')">Eliminar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No hay productos registrados.</p>
    <?php endif; ?>
</div>

</body>
</html>

<?php include '../includes/footer.php'; ?>