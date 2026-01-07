<?php
include 'conexion.php'; 
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>PC Extreme</title>
    <link rel="preconnect" href="https://fonts.gstatic.com" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="loginstyle.css" />
</head>

<body>
    <?php include 'header.php'; ?>
    <main>
        <section class="seccion-principal seccion-login">

            <div class="contenido-principal contenido-login-card">

                <div id="bloque-login">
                    <h2>Iniciar Sesión</h2>
                    <form class="formulario-login" action="login.php" method="POST">
                        <label for="login-user">Nombre de Usuario:</label>
                        <input type="text" id="login-user" name="username" required />

                        <label for="login-pass">Contraseña:</label>
                        <input type="password" id="login-pass" name="password" required />

                        <button type="submit" class="login-button full-width">
                            Iniciar Sesión
                        </button>

                        <div class="texto-registro">
                            ¿No tienes una cuenta? <a href="#" id="ir-a-registro">Regístrate dando clic aquí.</a>
                        </div>
                    </form>
                </div>

                <div id="bloque-registro" class="oculto">
                    <h2>Crear Cuenta</h2>
                    <form class="formulario-login" action="register.php" method="POST">

                        <div class="form-grid-container">

                            <h3 class="subtitulo-form col-12">Datos Personales</h3>

                            <div class="col-12">
                                <label for="reg-nombre">Nombre(s):</label>
                                <input type="text" id="reg-nombre" name="nombre" required />
                            </div>

                            <div class="col-6">
                                <label for="reg-paterno">Apellido Paterno:</label>
                                <input type="text" id="reg-paterno" name="ap_paterno" required />
                            </div>
                            <div class="col-6">
                                <label for="reg-materno">Apellido Materno:</label>
                                <input type="text" id="reg-materno" name="ap_materno" required />
                            </div>

                            <div class="col-12">
                                <label for="reg-telefono">Teléfono:</label>
                                <input type="tel" id="reg-telefono" name="telefono" required />
                            </div>

                            <h3 class="subtitulo-form col-12">Dirección</h3>

                            <div class="col-8"> <label for="reg-calle">Calle y Número:</label>
                                <input type="text" id="reg-calle" name="calle" required />
                            </div>
                            <div class="col-4">
                                <label for="reg-colonia">Colonia:</label>
                                <input type="text" id="reg-colonia" name="colonia" required />
                            </div>

                            <div class="col-4">
                                <label for="reg-ciudad">Ciudad:</label>
                                <input type="text" id="reg-ciudad" name="ciudad" required />
                            </div>
                            <div class="col-4">
                                <label for="reg-estado">Estado:</label>
                                <input type="text" id="reg-estado" name="estado" required />
                            </div>
                            <div class="col-4">
                                <label for="reg-cp">C.P.:</label>
                                <input type="text" id="reg-cp" name="cp" required />
                            </div>

                            <h3 class="subtitulo-form col-12">Datos de Cuenta</h3>

                            <div class="col-12">
                                <label for="reg-email">Correo Electrónico:</label>
                                <input type="email" id="reg-email" name="email" required />
                            </div>

                            <div class="col-6">
                                <label for="reg-pass">Contraseña:</label>
                                <input type="password" id="reg-pass" name="password" required />
                            </div>
                            <div class="col-6">
                                <label for="reg-pass-confirm">Confirmar:</label>
                                <input type="password" id="reg-pass-confirm" name="password_confirm" required />
                            </div>

                        </div> <button type="submit" class="login-button full-width" style="margin-top: 20px;">
                            Registrarse
                        </button>

                        <div class="texto-registro">
                            ¿Ya tienes una cuenta? <a href="#" id="ir-a-login">Inicia Sesión aquí.</a>
                        </div>
                    </form>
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