<?php
include 'conexion.php'; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Consulta tu equipo</title>
    <link rel="preconnect" href="https://fonts.gstatic.com" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="consultastyles.css">
</head>

<body>
   <?php include 'header.php'; ?>
    <main>
        <section id="principal" class="consulta">
            <h2>¡¡ Consulta tu Equipo !!</h2>
            
            <section class="">
                <div class="">
                    <img src="./aseets/Consultas/busqueda.png" alt="Icono de búsqueda" width="250" height="250">
                </div>
            </section><br><br>
            
            <div class="encabezado">
                <label class="encabezado">Ingresa el folio del registro:</label>
                <input class="encabezado" type="text" name="idFolio" maxlength="200" required>
                <a href="#" class="buscar-button">Buscar</a>
            </div><br><br><br>
            <script src="consultas.js"></script>
            <section class="section-consulta">
                <div id="contenido1">
                    <div class="contenido-consulta">
                        <img src="./aseets/Consultas/equipo1.png" alt="Equipo en reparación">
                    </div>
                    <div class="inputs-columna"> 
                        <label>Numero de Serie:</label>
                        <input type="text" name="numSerie" maxlength="50" value="JS8WVY" disabled><br><br><br>
                        <label>Modelo:</label>
                        <input type="text" name="modelo" maxlength="50" value="X1605" disabled><br><br><br>
                        <label>Marca:</label>
                        <input type="text" name="marca" maxlength="50" value="ASUS" disabled><br><br><br>
                    </div>
                </div>
                
                <div id="contenido2">
                    <div class="inputs-columna">
                        <label>Fecha de Ingreso:</label>
                        <input type="tel" name="fchIngreso" maxlength="10" value="12/12/2006" disabled><br><br><br>
                        <label>Estado del Equipo:</label>
                        <input type="email" name="estado" maxlength="100" value="DIAGNOSTICADO" disabled><br><br><br>
                    </div>
                    <div class="inputs-columna-larga">
                        <label>Detalles que Presenta:</label>
                        <input class="consulta-input" type="text" name="detalles" maxlength="150" value="ESTA SUCIA....MONOSBNJOIBUISUUUUUUUUUUUUUUUUUUUUUUUUUUUUUU" disabled><br><br>
                    </div>
                </div>
                
                <div id="contenido3">
                    <div class="inputs-columna">
                        <label>Diagostico:</label>
                        <input class="consulta-input" type="text" name="diagnostico" maxlength="150" value="CUIDALA LA TIENES QUE LIMPIAR" disabled>
                    </div>
                    <div class="input-costo">
                        <label>Costo:</label>
                        <input type="text" name="costo" maxlength="150" value="500" disabled><br><br><br>
                    </div>
                </div>
            </section>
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