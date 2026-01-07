<?php
// Incluir la conexión a la base de datos
require_once 'conexion.php';

// Función para obtener productos agrupados por categoría
function obtenerProductosPorCategoria($conn) {
    // AÑADIMOS EL CAMPO 'nombre' a la consulta SQL
    $sql = "SELECT nombre, descripcion, precio, categoria FROM tblproductos ORDER BY categoria, idProducto";
    $resultado = $conn->query($sql);
    
    $productosAgrupados = [];
    
    if ($resultado && $resultado->num_rows > 0) {
        while ($producto = $resultado->fetch_assoc()) {
            $categoria = $producto['categoria'];
            
            // Usamos el NOMBRE y la CATEGORÍA para obtener una imagen más específica
            $imagen = obtenerImagenDeEjemplo($producto['nombre'], $categoria); 
            
            // Almacenar el producto bajo su categoría
            $productosAgrupados[$categoria][] = [
                'descripcion' => $producto['descripcion'],
                'precio' => $producto['precio'],
                'imagen' => $imagen // Ruta específica para este producto
            ];
        }
    }
    return $productosAgrupados;
}

// Función para asignar una imagen basándose en el nombre del producto
function obtenerImagenDeEjemplo($nombreProducto, $categoria) {
    // Normalizamos la categoría para construir la ruta base
    $categoria_dir = strtoupper(str_replace(' ', '', $categoria));
    
    // Usamos el campo 'nombre' de la tabla para buscar la imagen (ej: 'teclado1', 'mouse1', 'Monitor1')
    $nombre_base = strtolower($nombreProducto);

    // Lógica de asignación de rutas específicas:
    switch ($categoria_dir) {
        case 'PERIFERICOS':
            if ($nombre_base == 'teclado1') return "./aseets/Productos/PERIFERICOS/teclado1.webp";
            if ($nombre_base == 'mouse1') return "./aseets/Productos/PERIFERICOS/mouse1.webp";
            if ($nombre_base == 'audifono1') return "./aseets/Productos/PERIFERICOS/audifono1.webp";
            break;

        case 'MONITORES':
            if ($nombre_base == 'monitor1') return "./aseets/Productos/MONITORES/Monitor1.webp";
            if ($nombre_base == 'monitor2') return "./aseets/Productos/MONITORES/Monitor2.webp";
            if ($nombre_base == 'monitor3') return "./aseets/Productos/MONITORES/Monitor3.webp";
            break;
            
        case 'COMPONENTES':
            if ($nombre_base == 'tarjetagrafica3') return "./aseets/Productos/COMPONENTES/Tarjeta-Grafica/tarjetagrafica3.webp";
            if ($nombre_base == 'tarjetamadre2') return "./aseets/Productos/COMPONENTES/Tarjeta-Madre/tarjetamadre2.webp";
            if ($nombre_base == 'ram1') return "./aseets/Productos/COMPONENTES/Ram/ram1.webp";
            break;
            
        case 'LIMPIEZA':
            if ($nombre_base == 'pastatermica2') return "./aseets/Productos/LIMPIEZA/pastatermica2.webp";
            if ($nombre_base == 'airecomprimido1') return "./aseets/Productos/LIMPIEZA/airecomprimido1.webp";
            if ($nombre_base == 'toallas1') return "./aseets/Productos/LIMPIEZA/toallas1.webp";
            break;
    }
    
    // Retorna una imagen por defecto si no se encuentra coincidencia 
    return './aseets/default.webp'; 
}

$productosPorCategoria = obtenerProductosPorCategoria($conn);

// Obtener las categorías únicas para generar los botones y las secciones
$categorias = array_keys($productosPorCategoria);

// Cierra la conexión
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Productos</title>
    <link rel="preconnect" href="https://fonts.gstatic.com" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="styleProductos.css" />
</head>
<body>
    <?php include 'header.php'; ?>
    <main><br><br>
        <h2>¡¡ PC Extreme te ofrece productos de alta calidad !!</h2>
        <script src="productos.js"></script>
        
        <nav class="tabs-nav"> 
            <?php foreach ($categorias as $index => $categoria): ?>
                <?php 
                    $categoriaId = str_replace(' ', '_', $categoria);
                    $activeClass = ($index === 0) ? 'active' : '';
                ?>
                <button id="btn-<?= $categoriaId ?>" class="productos-button <?= $activeClass ?>">
                    <?= strtoupper($categoria) ?>
                </button>
            <?php endforeach; ?>
        </nav>

        <section class="seccion-productos">
            <?php foreach ($productosPorCategoria as $categoria => $productos): ?>
                <?php 
                    $categoriaId = str_replace(' ', '_', $categoria);
                    $activeClass = (array_keys($productosPorCategoria)[0] === $categoria) ? 'active' : '';
                ?>
                <div id="contenido-<?= $categoriaId ?>" class="contenedor-productos <?= $activeClass ?>">
                    
                    <?php foreach ($productos as $producto): ?>
                        <div class="producto">
                            <img src="<?= $producto['imagen'] ?>" alt="Imagen de <?= $producto['descripcion'] ?>"> 
                            <div class="contenido-producto">
                                <h3><?= $producto['descripcion'] ?></h3><br>
                                <h3>$<?= $producto['precio'] ?></h3>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                </div>
            <?php endforeach; ?>
        </section>
    </main>
    <footer class="pie-de-pagina">

        <div class="fondo-footer-negro">

            <div class="contenido-footer-centrado">

                <div class="columna-info">
                    <div class="logo-footer">
                        <img src="./aseets/logo.png" alt="Logo PC Extreme">
                        <h2>PC EXTREME</h2>
                    </div>
                    <p>Con años de trabajo que nos respaldan...</p>
                    <p>Síguenos en nuestras redes sociales:</p>
                    <div class="redes-sociales">
                        <a href="#"><img src="./aseets/Logos/Social/Instagram.png" alt="Instagram"></a>
                        <a href="#"><img src="./aseets/Logos/Social/LinkedIn.png" alt="LinkedIn"></a>
                        <a href="#"><img src="./aseets/Logos/Social/X.png" alt="X"></a>
                    </div>
                </div>

                <div class="contenedor-enlaces-footer">
                    <div class="columna-enlaces">
                        <h3>Features</h3>
                        <ul>
                            <li><a href="#">Productos</a></li>
                            <li><a href="#">Servicios</a></li>
                        </ul>
                    </div>
                    <div class="columna-enlaces">
                        <h3 class="subrayado">Sobre Nosotros</h3>
                        <ul>
                            <li><a href="misionyvision.html">Misión y Vision</a></li>
                        </ul>
                    </div>
                    <div class="columna-enlaces">
                        <h3 class="subrayado">Soporte</h3>
                        <ul>
                            <li><a href="contacto.html">Contáctanos</a></li>
                            <li><a href="ubicacion.html">Ubicación</a></li>
                            <li><a href="#">Legal</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <script src="main.js"></script>
</body>
</html>