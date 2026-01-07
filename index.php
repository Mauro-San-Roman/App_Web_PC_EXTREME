<?php
include 'conexion.php'; 

// --- 1. CARGAR PORTADA ---
$sql_inicio = "SELECT * FROM tbl_inicio LIMIT 1";
$resultado_inicio = $conn->query($sql_inicio);
$portada = $resultado_inicio->fetch_assoc(); 

// --- 2. CARGAR SERVICIOS (Las 3 tarjetas) ---
$sql_servicios = "SELECT * FROM tbl_servicios";
$resultado_servicios = $conn->query($sql_servicios);

// --- 3. CARGAR MARCAS (Usando tu tabla real 'tblprovedores') ---
$sql_marcas = "SELECT * FROM tblProvedores"; 
$resultado_marcas = $conn->query($sql_marcas);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>PC EXTREME — Mantenimiento y Optimización</title>
    <link rel="preconnect" href="https://fonts.gstatic.com" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="styles.css" />
</head>

<body>
    <?php include 'header.php'; ?>
    <main>
        <section class="seccion-principal">
            <div class="contenido-principal">
                <h2><?php echo isset($portada['titulo']) ? $portada['titulo'] : 'Bienvenido a PC Extreme'; ?></h2>
                
                <p><?php echo isset($portada['descripcion']) ? $portada['descripcion'] : ''; ?></p>

                <a href="contacto.html" class="boton-contacto">
                    <img src="./aseets/WhatsApp.svg.webp" alt="WhatsApp" class="icono-whatsapp">
                    <?php echo isset($portada['texto_boton']) ? $portada['texto_boton'] : 'Contáctanos'; ?>
                </a>
            </div>

            <div class="imagen-principal">
                <?php if(isset($portada['imagen_fondo'])): ?>
                    <img src="./aseets/<?php echo $portada['imagen_fondo']; ?>" alt="Imagen Principal">
                <?php endif; ?>
            </div>
        </section>

        <section class="seccion-servicios">
            <div class="contenedor-tarjetas">
                
                <?php 
                if ($resultado_servicios && $resultado_servicios->num_rows > 0) {
                    while($servicio = $resultado_servicios->fetch_assoc()) {
                ?>
                    <div class="tarjeta">
                        <img src="./aseets/<?php echo $servicio['imagen']; ?>" alt="<?php echo $servicio['titulo']; ?>">
                        
                        <div class="contenido-tarjeta">
                            <h3><?php echo $servicio['titulo']; ?></h3>
                            <p><?php echo $servicio['descripcion']; ?></p>
                        </div>
                    </div>
                <?php 
                    } 
                } else {
                    echo "<p style='text-align:center; width:100%;'>No hay servicios cargados.</p>";
                }
                ?>

            </div>
        </section>

        <section class="seccion-marcas">
            <div class="carrusel-logos">
                <div class="logos-deslizables">
                    <?php 
                    $marcasArray = [];
                    if ($resultado_marcas && $resultado_marcas->num_rows > 0) {
                        while($row = $resultado_marcas->fetch_assoc()) {
                            $marcasArray[] = $row;
                        }
                    }
                    
                    // Repetimos 3 veces el bucle para efecto infinito
                    for ($i = 0; $i < 3; $i++) { 
                        foreach ($marcasArray as $marca) {
                            // Limpiamos la ruta por si en la BD se guardó la URL completa vieja
                            $logoNombre = basename($marca['logo_url']);
                            ?>
                            <img src="./aseets/Logos/logos-grises/<?php echo $logoNombre; ?>" alt="<?php echo $marca['nombre']; ?>">
                            <?php
                        }
                    }
                    ?>
                </div>
            </div>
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