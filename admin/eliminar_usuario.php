<?php
// 1. Verificar admin
require_once 'verificar_admin.php';

// 2. Conexión BD
require_once '../config.php';

// 3. Obtener ID del usuario a eliminar
$id = $_GET['id'] ?? 0;

// 4. Verificar que el ID es válido
if ($id == 0) {
    header('Location: usuarios.php');
    exit();
}

// 5. Obtener datos del usuario para mostrar
$sql = "SELECT nombre_completo, email FROM usuarios WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    header('Location: usuarios.php');
    exit();
}

$usuario = $resultado->fetch_assoc();
$nombre = $usuario['nombre_completo'];
$email = $usuario['email'];

//  Procesar eliminación si se confirmó
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar'])) {
    
    // Eliminar de la base de datos
    $sql_delete = "DELETE FROM usuarios WHERE id = ?";
    $stmt_delete = $conexion->prepare($sql_delete);
    $stmt_delete->bind_param("i", $id);
    
    if ($stmt_delete->execute()) {
        // Redirigir a usuarios.php con mensaje de éxito
        header('Location: usuarios.php?eliminado=1');
        exit();
    } else {
        $error = "Error al eliminar el usuario: " . $conexion->error;
    }
}



?>
<?php include '../includes/header.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Usuario - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>

<div class="admin-container">
    <h1>Eliminar Usuario</h1>
    
    <nav class="admin-nav">
        <a href="usuarios.php">← Volver a Usuarios</a>
    </nav>
    
    <hr>
    
    <div class="mensaje-advertencia">
        <h2>¿Estás seguro de que quieres eliminar este usuario?</h2>
        
        <div class="usuario-info">
            <p><strong>Nombre:</strong> <?php echo htmlspecialchars($nombre); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
            <p><strong>ID:</strong> <?php echo $id; ?></p>
        </div>
        
        <p class="advertencia-texto">
            Esta acción no se puede deshacer. El usuario será eliminado permanentemente.
        </p>
        
        <!-- Formulario con dos botones: Confirmar y Cancelar -->
        <form method="POST" action="">
            <div class="botones-formulario-admin">
                <button type="submit" name="confirmar" class="btn-admin-principal">
                    Sí, eliminar usuario
                </button>
                <a href="usuarios.php" class="btn-admin-secundario">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

</body>
</html>

<?php include '../includes/footer.php'; ?>