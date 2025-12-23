<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

// Tu código actual...
?>
<?php
//Incluimos archivo de config y contenido
require_once 'config.php';
// --- PROCESAR LOGIN ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Recoger datos del formulario
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // 2. Buscamos usuario en DB, verificamos que exista junto con la contraseña y redirigimos el tipo.
    $sql = "SELECT id, nombre_completo, email, contraseña, tipo FROM usuarios WHERE email = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();
    if ($resultado->num_rows === 1) {
        $usuario = $resultado->fetch_assoc();
        if (md5($password) === $usuario['contraseña']) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre_completo'];
            $_SESSION['usuario_email'] = $usuario['email'];
            $_SESSION['usuario_tipo'] = $usuario['tipo']; // 'cliente' o 'admin'
            $_SESSION['logueado'] = true;
            
            if ($usuario['tipo'] === 'admin') {
                header('Location: admin/index.php');
            } else {
                header('Location: index.php');
            }
            exit();
        } else {
            $error = "Contraseña incorrecta";
        }
    } else {
        $error = "Usuario no encontrado";
    }
}

include 'includes/header.php';
if (isset($error)) {
    echo "<div class='error-mensaje'>$error</div>";
}
?>

<main>
    <main class="login-container">
    <h1>Iniciar sesión</h1>
    <br>

    
    <!-- Formulario de login -->
    <form method="POST" action="" class="login-form">
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required>
        </div>
        
        <div class="form-group">
            <label for="password">Contraseña:</label>
            <input type="password" name="password" id="password" required>
        </div>
        
        <button type="submit" class="btn-login">Entrar</button>
    </form>
    
    <p class="registro-link">
        ¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a>
    </p>
</main>
</main>

<?php include 'includes/footer.php'; ?>