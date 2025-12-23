
<?php
require_once 'config.php';

$errores = [];
$nombre = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Validaciones
    if (empty($nombre)) $errores[] = "El nombre está vacío";
    if (empty($email)) $errores[] = "El email está vacío";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errores[] = "El email no es válido";
    if (empty($password)) $errores[] = "La contraseña está vacía";
    elseif (strlen($password) < 6) $errores[] = "La contraseña debe tener al menos 6 caracteres";

    // Si no hay errores de validación, verificar email en BD
    if (empty($errores)) {
        $sql_check = "SELECT id FROM usuarios WHERE email = ?";
        $stmt_check = $conexion->prepare($sql_check);
        $stmt_check->bind_param("s", $email);
        $stmt_check->execute();
        $stmt_check->store_result();
        
        if ($stmt_check->num_rows > 0) {
            $errores[] = "El email <strong>" . htmlspecialchars($email) . "</strong> ya está registrado.";
        }
    }

    // Si NO hay errores después de todas las verificaciones, INSERTAR
    if (empty($errores)) {
        $password_encriptada = md5($password);
        //$password_encriptada = password_hash($password, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO usuarios(nombre_completo, email, contraseña) VALUES (?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("sss", $nombre, $email, $password_encriptada);
        
        if ($stmt->execute()) {
            // Éxito
            echo "<div class='mensaje-exito'>✅ Usuario registrado correctamente.<br>Redirigiendo al login...</div>";
            echo '<meta http-equiv="refresh" content="3;url=login.php">';
        } else {
            // Error inesperado en INSERT
            echo "<div class='error-mensaje'>❌ Error inesperado: " . $conexion->error . "</div>";
        }
    }
}

include 'includes/header.php'; 

// Si HAY errores, mostrar mensajes
if (!empty($errores)) {
    echo "<div class='error-mensaje'>";
    echo "❌ Errores encontrados:<br>";
    foreach ($errores as $error) {
        echo "- " . $error . "<br>";
    }
    echo "</div>";
}
?>

<!--Formulario para el registro-->
<main class="registro-container">
    <h1>Registro de usuario</h1>
    <br>
    <form method="POST" action="" class="registro-form">
        <div class="form-group">
            <label for="nombre">Nombre completo:</label>
            <input type="text" name="nombre" id="nombre" 
                   value="<?php echo htmlspecialchars($nombre); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" 
                   value="<?php echo htmlspecialchars($email); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="password">Contraseña:</label>
            <input type="password" name="password" id="password" required>
        </div>
        
        <div class="form-btn">
            <button type="submit" class="btn-registro">Registrarse</button>
            <button type="reset" class="btn-reset">Reset</button>
        </div>
    </form>
    <br>
    <p class="login-link">
        ¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a>
    </p>
</main>

<?php include 'includes/footer.php'; ?>