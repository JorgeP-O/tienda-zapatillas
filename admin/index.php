<?php
require_once 'verificar_admin.php';
require_once '../config.php';

// Estadísticas
$sql_usuarios = "SELECT COUNT(*) as total FROM usuarios";
$sql_productos = "SELECT COUNT(*) as total FROM productos";

$total_usuarios = $conexion->query($sql_usuarios)->fetch_assoc()['total'];
$total_productos = $conexion->query($sql_productos)->fetch_assoc()['total'];
?>

<?php include '../includes/header.php'; ?>

<div class="admin-panel">
    
    <div class="panel-header">
        <h1>Panel de Administración</h1>
        <p class="welcome-text">Bienvenido, <?php echo $_SESSION['usuario_nombre']; ?></p>
    </div>
    
    <div class="panel-section">
        <h2>Resumen General</h2>
        
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-info">
                    <h3>Usuarios</h3>
                    <p class="stat-number"><?php echo $total_usuarios; ?></p>
                </div>
                <a href="usuarios.php" class="stat-link">Ver todos →</a>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">👟</div>
                <div class="stat-info">
                    <h3>Productos</h3>
                    <p class="stat-number"><?php echo $total_productos; ?></p>
                </div>
                <a href="productos.php" class="stat-link">Ver todos →</a>
            </div>
        </div>
    </div>
    
    <div class="panel-section">
        <h2>Acciones Rápidas</h2>
        
        <div class="actions-grid">
            <a href="usuarios.php" class="action-card">
                <div class="action-icon">📋</div>
                <h3>Ver Usuarios</h3>
                <p>Gestionar todos los usuarios registrados</p>
            </a>
            
            <a href="crear_usuario.php" class="action-card">
                <div class="action-icon">➕</div>
                <h3>Nuevo Usuario</h3>
                <p>Crear un nuevo usuario (cliente o admin)</p>
            </a>
            
            <a href="productos.php" class="action-card">
                <div class="action-icon">👟</div>
                <h3>Ver Productos</h3>
                <p>Gestionar productos de la tienda</p>
            </a>
            
            <a href="crear_producto.php" class="action-card">
                <div class="action-icon">🖼️</div>
                <h3>Nuevo Producto</h3>
                <p>Añadir nuevo producto con imagen</p>
            </a>
        </div>
    </div>
    
    <div class="panel-section">
        <h2>Enlaces Rápidos</h2>
        
        <div class="quick-links">
            <a href="../index.php" class="quick-link">🏪 Ir a la tienda</a>
            <a href="../logout.php" class="quick-link">🚪 Cerrar sesión</a>
        </div>
    </div>
    
</div>

<?php include '../includes/footer.php'; ?>