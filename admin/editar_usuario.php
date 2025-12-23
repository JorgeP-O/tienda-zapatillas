
<?php
// Verificar admin
require_once 'verificar_admin.php';

// Conexión BD
require_once '../config.php';



// Obtener ID del usuario a editar
$id = $_GET['id'] ?? 0;

// Verificar que el ID es válido
if ($id == 0) {
    header('Location: usuarios.php');
    exit();
}

// Obtener datos del usuario desde la BD
$sql = "SELECT nombre_completo, email, tipo FROM usuarios WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    // Si no existe el usuario, volver a la lista
    header('Location: usuarios.php');
    exit();
}

// Guardar los datos en variables
$usuario = $resultado->fetch_assoc();
$nombre = $usuario['nombre_completo'];
$email = $usuario['email'];
$tipo = $usuario['tipo'];

// Procesar formulario si se envió
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Recoger datos del formulario
    $nuevo_nombre = trim($_POST['nombre']);
    $nuevo_email = trim($_POST['email']);
    $nuevo_tipo = $_POST['tipo'];
    
    // Verificar si el email ya existe (pero no para este mismo usuario)
    $sql_check = "SELECT id FROM usuarios WHERE email = ? AND id != ?";
    $stmt_check = $conexion->prepare($sql_check);
    $stmt_check->bind_param("si", $nuevo_email, $id);
    $stmt_check->execute();
    $stmt_check->store_result();
    
    if ($stmt_check->num_rows > 0) {
        $error = "El email ya está registrado por otro usuario.";
    } else {
        // Actualizar en la BD
        $sql_update = "UPDATE usuarios SET nombre_completo = ?, email = ?, tipo = ? WHERE id = ?";
        $stmt_update = $conexion->prepare($sql_update);
        $stmt_update->bind_param("sssi", $nuevo_nombre, $nuevo_email, $nuevo_tipo, $id);
        
        if ($stmt_update->execute()) {
            // Redirigir a usuarios.php después de 2 segundos
            header('Refresh: 2; URL=usuarios.php');
            $mensaje = "✅ Usuario actualizado correctamente. Redirigiendo a la lista de usuarios...";
            // Actualizar variables para mostrar en el formulario
            $nombre = $nuevo_nombre;
            $email = $nuevo_email;
            $tipo = $nuevo_tipo;
        } else {
            $error = " Error al actualizar: " . $conexion->error;
        }
    }
}
?>
<?php include '../includes/header.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>

<div class="admin-container">
    <h1>Editar Usuario #<?php echo $id;?>: <?php echo htmlspecialchars($nombre); ?></h1>
    
    <nav class="admin-nav">
        <a href="usuarios.php">← Volver a Usuarios</a>
    </nav>
    <?php if (isset($mensaje)): ?>
    <div class="mensaje-exito"><?php echo $mensaje; ?></div>
    <?php endif; ?>
    <?php if (isset($error)): ?>
    <div class="error-mensaje"><?php echo $error; ?></div>
    <?php endif; ?>
    <hr>
    
    <div class="login-container">
    <form method="POST" action="" class="login-form">
        
        <div class="form-group">
            <label for="nombre">Nombre Completo:</label>
            <input type="text" name="nombre" id="nombre" 
                   value="<?php echo htmlspecialchars($nombre); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" 
                   value="<?php echo htmlspecialchars($email); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="tipo">Tipo de Usuario:</label>
            <select name="tipo" id="tipo" class="form-control">
                <option value="cliente" <?php echo ($tipo == 'cliente') ? 'selected' : ''; ?>>Cliente</option>
                <option value="admin" <?php echo ($tipo == 'admin') ? 'selected' : ''; ?>>Administrador</option>
            </select>
        </div>
        
        <div class="botones-formulario-admin">
            <button type="submit" class="btn-admin-principal">Guardar Cambios</button>
            <a href="usuarios.php" class="btn-admin-secundario">Cancelar</a>
        </div>
        
    </form>
</div>
</div>

</body>
</html>

<?php include '../includes/footer.php'; ?>