<?php
include 'conexion.php'; 
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Editar perfil</title>
    <link rel="preconnect" href="https://fonts.gstatic.com" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="infostyles.css" />
</head>

<body>
    <header>
        <div class="top-bar">
            <a href="index.html" class="logo">
                <img src="./aseets/logo.png" alt="Logo PC Extreme" class="logo-img">
                <h1>PC EXTREME</h1>
            </a>
            <nav class="main-nav">
                <ul>
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="consultaequipo.html">Consulta tu equipo</a></li>
                    <li><a href="productos.php">Productos</a></li>
                    <li><a href="#">Servicios</a></li>
                    <li><a href="misionyvision.html">Sobre nosotros</a></li>
                </ul>
            </nav>
            <div class="user-area">
                <div class="auth-dropdown">
                    <a href="#" class="login-button" id="authButton"> Cuenta </a>

                    <div class="auth-dropdown-menu" id="authMenu">
                        <a href="./login.html">Iniciar Sesión</a>
                        <a href="login.html?mode=registro">Registrarse</a>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <main><br><br>
        <section id="uno" class="general">
            <h2>Mi Perfil</h2>
            
            <div class="perfil-contenido-flex">
                
                <section id="dos" class="imagenes">
                    <img src="./aseets/registro.png" alt="imgperfil.png">
                </section>
                
                <section class="perfil-datos">
                    <div class="inputs-container">
                        <label>Ingresa tu Nombre:</label>
                        <input type="text" name="nombre" maxlength="50" required><br><br>

                        <label>Ingresa tu Apellido Paterno:</label>
                        <input type="text" name="ap" maxlength="50" required><br><br>

                        <label>Ingresa tu Apellido Materno:</label>
                        <input type="text" name="am" maxlength="50" required><br><br>

                        <label>Ingresa tu Teléfono:</label>
                        <input type="tel" name="telefono" maxlength="10" required><br><br>

                        <label>Ingresa tu Dirección:</label>
                        <input type="text" name="direccion" maxlength="150" required><br><br>

                        <label>Ingresa tu Correo Electrónico:</label>
                        <input type="email" name="email" maxlength="100" required><br><br>

                    </div>
                    <div class="boton-derecha">
                        <a href="perfil.html" class="edit-button boton-editar-perfil"> Cancelar</a>
                        <button type="submit" class="login-button boton-editar-perfil">Guardar</button>
                    </div>
                </section>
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