<?php
// Verificar que es admin
require_once 'verificar_admin.php';

// Conexión a BD
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "Formulario enviado. Datos recibidos.";
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $tipo = $_POST['tipo'];
    
    // 5. Verificar si el email ya existe
    $sql_check = "SELECT id FROM usuarios WHERE email = ?";
    $stmt_check = $conexion->prepare($sql_check);
    $stmt_check->bind_param("s", $email);
    $stmt_check->execute();
    $stmt_check->store_result();
    
    if ($stmt_check->num_rows > 0) {
        // Email ya registrado
        echo "ERROR: El email ya está registrado.<br>";
        echo '<a href="crear_usuario.php">Volver</a>';
    } else {
        // Email disponible
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        // 7. Insertar en la base de datos
        $sql_insert = "INSERT INTO usuarios (nombre_completo, email, contraseña, tipo) VALUES (?, ?, ?, ?)";
        $stmt_insert = $conexion->prepare($sql_insert);
        $stmt_insert->bind_param("ssss", $nombre, $email, $password_hash, $tipo);

        if ($stmt_insert->execute()) {
            echo "Usuario creado correctamente.<br>";
            echo "ID del nuevo usuario: " . $stmt_insert->insert_id . "<br>";
            
            // Redirigir a la lista de usuarios después de 3 segundos
            echo '<br>Redirigiendo a la lista de usuarios en 3 segundos...';
            echo '<meta http-equiv="refresh" content="3;url=usuarios.php">';
        } else {
            echo " Error al crear el usuario: " . $conexion->error;
        }

        echo '<br><a href="usuarios.php">Ir a lista de usuarios ahora</a>';
            }
    exit();
}
?>
<?php include '../includes/header.php'; ?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Usuario - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="admin-container">

        <h1>Crear Nuevo Usuario</h1>

        <!-- Enlaces de navegación -->
        <nav class="admin-nav">
            <a href="usuarios.php">← Volver a Usuarios</a> | 
            <a href="index.php">Panel Principal</a>
        </nav>

        <hr>

        <!-- Formulario creacion usuarios -->
        <h2>Formulario de creación</h2>

        <div class="login-container">
            <form method="POST" action="" class="login-form">
                <div class="form-group">
                    <label for="nombre">Nombre Completo:</label>
                    <input type="text" name="nombre" id="nombre" required>
                </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required>
        </div>

        <div class="form-group">
            <label for="password">Contraseña:</label>
            <input type="password" name="password" id="password" required>
        </div>

        <div class="form-group">
            <label for="tipo">Tipo de Usuario:</label>
            <select name="tipo" id="tipo" class="form-control">
                <option value="cliente">Cliente</option>
                <option value="admin">Administrador</option>
            </select>
        </div class="botones-formulario-admin">
        <button type="submit" class="btn-admin-principal">Crear Usuario</button>
        <a href="usuarios.php" class="btn-admin-secundario">Cancelar</a>
            </form>
    </div>

</body>
</html>

<?php include '../includes/footer.php'; ?>