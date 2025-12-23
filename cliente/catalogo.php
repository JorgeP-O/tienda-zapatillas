
<!--http://localhost/tienda-zapatillas/-->
<?php
//Incluimos archivo de config y contenido
require_once '../config.php';

include '../includes/header.php';

//Consulta para obtener productos
$sql = "SELECT * FROM productos WHERE activo = 1 ORDER BY nombre";
$resultado = $conexion->query($sql);
 ?>

<main>
    <h1 class="catalogo-titulo">Bienvenido a SportShoes - Catálogo</h1>
<!--Se muestran los productos al catálogo desde la base de datos-->
    <?php if ($resultado->num_rows > 0): ?>
        <div class="productos-grid">
            <?php while($producto = $resultado->fetch_assoc()): ?>
                <div class="producto-card">
                    <!--Agregar opcion para carrito-->
                    <form method="POST" action="<?php echo BASE_URL; ?>añadir_carrito.php" class="form-carrito">
                        <input type="hidden" name="producto_id" value="<?php echo $producto['id']; ?>">
                        <button type="submit" class="btn-carrito" title="Añadir al carrito">🛒</button>
                    </form>
                    <h3><?php echo $producto['nombre'];?></h3>
                    <p class="precio"><?php echo $producto['precio'];?>€</p>
                    <p class="categoria"><?php echo $producto['categoria']; ?></p>
                    <p class="descripcion"><?php echo $producto['descripcion'];?></p>
                    <div class="producto-imagen-container">
                    <img src="<?php echo BASE_URL; ?>assets/img/<?php echo $producto['imagen'];?>"
                    alt="<?php echo $producto['nombre']; ?>" class="producto-imagen">
                    </div>
                </div>    
            <?php endwhile; ?>    
        </div>
    <?php else: ?>
        <p>No hay productos disponibles en este momento.</p>
    <?php endif; ?>            
    <!-- Solo el contenido ESPECÍFICO de la página principal -->
</main>

<?php include '../includes/footer.php'; ?>