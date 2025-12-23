<?php
// Verificar que es admin
require_once 'verificar_admin.php';

// Conectar a la base de datos
require_once '../config.php';


// Consultar usuarios
$sql = "SELECT id, nombre_completo, email, tipo, fecha_registro FROM usuarios ORDER BY fecha_registro DESC";
$resultado = $conexion->query($sql);
?>

<?php include '../includes/header.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios - Panel Admin</title>
    <!-- Mensaje de éxito al eliminar -->
    <?php if (isset($_GET['eliminado']) && $_GET['eliminado'] == 1): ?>
    <div class="mensaje-exito">Usuario eliminado correctamente.</div>
    <br>
<?php endif; ?>
</head>
<body>

<div class="titulo-pagina">
    <h1>👥 Gestión de Usuarios</h1>
    <p class="descripcion-pagina">
        Administra todos los usuarios registrados en la tienda. 
        Puedes crear, editar o eliminar usuarios según sea necesario.
    </p>
</div>
<nav class="admin-nav">
    <a href="index.php">← Panel Principal</a>
</nav>

<!-- Botón crear nuevo -->
<a href="crear_usuario.php" class="btn-crear-nuevo">➕ Crear Nuevo Usuario</a>

<div class="table-container">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Tipo</th>
                <th>Fecha Registro</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($usuario = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?php echo $usuario['id']; ?></td>
                <td><?php echo htmlspecialchars($usuario['nombre_completo']); ?></td>
                <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                <td>
                    <span class="badge <?php echo $usuario['tipo'] == 'admin' ? 'badge-admin' : 'badge-cliente'; ?>">
                        <?php echo $usuario['tipo']; ?>
                    </span>
                </td>
                <td><?php echo $usuario['fecha_registro']; ?></td>
                <td>
                    <div class="acciones-tabla">
                        <a href="editar_usuario.php?id=<?php echo $usuario['id']; ?>" 
                           class="btn-accion btn-editar">Editar</a>
                        <a href="eliminar_usuario.php?id=<?php echo $usuario['id']; ?>" 
                           class="btn-accion btn-eliminar"
                           onclick="return confirm('¿Seguro que quieres eliminar a <?php echo htmlspecialchars(addslashes($usuario['nombre_completo'])); ?>?')">
                           Eliminar
                        </a>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>

<?php include '../includes/footer.php'; ?>