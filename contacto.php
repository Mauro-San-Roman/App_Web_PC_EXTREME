<?php
include 'conexion.php'; 
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>PC EXTREME — Mantenimiento y Optimización</title>
    <link rel="preconnect" href="https://fonts.gstatic.com" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="infostyles.css" />
</head>

<body>
    <?php include 'header.php'; ?>
    <main class="contacto-main">

        <section class="contacto-contenedor">

            <h2>Contáctanos</h2>

            <div class="contacto-contenido">

                <div class="contacto-imagen">
                    <img src="./aseets/iconoubicacion.png" alt="Imagen de contacto">
                </div>

                <ul class="contacto-lista">

                    <li class="contacto-item">

                        <div class="gmail-imagen">
                            <img src="./aseets/email.png" alt="gmail-imagen">
                        </div>

                        <strong>Email:</strong>
                        <a href="mailto:pcextremepcextreme@gmail.com">
                            pcextremepcextreme@gmail.com
                        </a>
                    </li>

                    <li class="contacto-item">
                        <div class="teléfono-imgen">
                            <img src="./aseets/iconotel.png" alt="teléfono-imgen">
                        </div>
                        <strong>Teléfono:</strong>
                        <a href="tel:7714579875">7714579875</a>
                    </li>

                    <li class="contacto-item">
                        <div class="whatsapp-img">
                            <img src="./aseets/iconowhats.webp" alt="whatsApp-imgen">
                        </div>
                        <strong>WhatsApp:</strong>
                        <a href="https://wa.me/527714579875" target="_blank" class="whatsapp-link">
                            Enviar mensaje
                        </a>
                    </li>

                    <li class="contacto-item ubicacion-item">
                        <strong>Ubicación:</strong>
                        <div class="ubicacion-img">
                            <img src="./aseets/iconoubicacion.png" alt="ubicacion">
                        </div>
                        <a href="https://maps.app.goo.gl/MUAaG4ih2XJhDfnt6" target="_blank">
                            Ver en el mapa
                        </a>
                    </li>

                </ul>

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
                            <li><a href="#">Core features</a></li>
                            <li><a href="#">Pro experience</a></li>
                            <li><a href="#">Integrations</a></li>
                        </ul>
                    </div>
                    <div class="columna-enlaces">
                        <h3 class="subrayado">Sobre Nosotros</h3>
                        <ul>
                            <li><a href="#">Blog</a></li>
                            <li><a href="#">Misión y Vision</a></li>
                            <li><a href="#">Certificados o experiencia</a></li>
                        </ul>
                    </div>
                    <div class="columna-enlaces">
                        <h3 class="subrayado">Soporte</h3>
                        <ul>
                            <li><a href="#">Contáctanos</a></li>
                            <li><a href="#">Support</a></li>
                            <li><a href="#">Legal</a></li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </footer>
</body>

</html>