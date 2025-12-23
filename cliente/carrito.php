
<?php
// Incluimos archivo de config y contenido
require_once '../config.php';

// --- PROCESAR ACCIONES DEL CARRITO ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
    if ($_POST['accion'] === 'vaciar') {
        // Vaciar el carrito
        $_SESSION['carrito'] = [];
        echo "<div class='mensaje-exito'>✅ Carrito vaciado correctamente</div>";
    }
}

 include '../includes/header.php'; ?>
<main class="carrito-container">
    <h1>🛒 Tu Carrito de Compra</h1>
    <?php
    // Verificar si hay carrito
    if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
        echo "<div class='carrito-vacio'>";
        echo "<p>Tu carrito está vacío</p>";
        echo "<a href='catalogo.php' class='btn-ver-productos'>Ver productos</a>";
        echo "</div>";
    } else {
        $ids_carrito = array_keys($_SESSION['carrito']);

        // 2. Consultar BD para obtener detalles
        if (!empty($ids_carrito)) {
        // Crear marcadores: (?, ?, ?)
            $marcadores = implode(',', array_fill(0, count($ids_carrito), '?'));
            $sql = "SELECT id, nombre, precio, imagen FROM productos WHERE id IN ($marcadores)";
    
        // Preparar consulta
            $stmt = $conexion->prepare($sql);
    
         // Vincular parámetros
            $tipos = str_repeat('i', count($ids_carrito)); // 'iii' para 3 IDs
            $stmt->bind_param($tipos, ...$ids_carrito);
    
        // Ejecutar
            $stmt->execute();
            $resultado = $stmt->get_result();
    
            // Crear array vacío para productos combinados
            $productos_combinados = [];

        // Recorrer cada producto de la BD
        while ($producto_bd = $resultado->fetch_assoc()) {
        $id = $producto_bd['id']; // Ejemplo: 2
    
        // Obtener cantidad del carrito
        $cantidad = $_SESSION['carrito'][$id]['cantidad'];
    
        // Calcular subtotal
        $subtotal = $producto_bd['precio'] * $cantidad;
    
        // Guardar producto combinado
         $productos_combinados[] = [
        'id' => $id,
        'nombre' => $producto_bd['nombre'],
        'precio' => $producto_bd['precio'],
        'imagen' => $producto_bd['imagen'],
        'cantidad' => $cantidad,
        'subtotal' => $subtotal
    ];
}

    // Mostrar tabla con productos
    echo "<table class='tabla-carrito'>";
    echo "<thead>
            <tr>
                <th>Imagen</th>
                <th>Producto</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
            </tr>
        </thead>";
    echo "<tbody>";
        
    // Recorrer productos combinados
    foreach ($productos_combinados as $producto) {
    echo "<tr>";
    
    // Columna 1: Imagen
    echo "<td>";
    echo "<img src='" . BASE_URL . "assets/img/" . $producto['imagen'] . "' 
     alt='" . $producto['nombre'] . "' class='imagen-carrito'>";
    echo "</td>";
    
    // Columna 2: Nombre
    echo "<td>" . $producto['nombre'] . "</td>";
    
    // Columna 3: Precio unitario
    echo "<td>" . $producto['precio'] . "€</td>";
    
    // Columna 4: Cantidad
    echo "<td>" . $producto['cantidad'] . "</td>";
    
    // Columna 5: Subtotal
    echo "<td><strong>" . $producto['subtotal'] . "€</strong></td>";
    
    echo "</tr>";
    }

    echo "</tbody>";
    echo "</table>";
    
    // Calcular TOTAL
    $total = 0;
    foreach ($productos_combinados as $producto) {
        $total += $producto['subtotal'];
    }

    // Mostrar total
    echo "<div class='total-carrito'>";
    echo "<h3>Total: " . number_format($total, 2) . "€</h3>";
    echo "</div>";

    // Botones de acción
    echo "<div class='botones-carrito'>";
    echo "<form method='POST' action='' style='display:inline;'>";
    echo "<input type='hidden' name='accion' value='vaciar'>";
    echo "<button type='submit' class='btn-vaciar'>Vaciar Carrito</button>";
    echo "</form>";
    echo "<a href='checkout.php' class='btn-comprar'>Continuar Compra</a>";
    echo "<a href='catalogo.php' class='btn-seguir-compra'>Seguir comprando</a>";
    echo "</div>";



    // Mostrar resumen
    $total_productos = count($_SESSION['carrito']);
    echo "<p class='resumen'>Total productos: " . $total_productos . "</p>";
    }
}
    ?>
</main>

<?php include '../includes/footer.php'; ?>