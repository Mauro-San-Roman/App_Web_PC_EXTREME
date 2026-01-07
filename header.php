<?php
// Verificamos si la sesión no está iniciada antes de iniciarla
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<header>
    <div class="top-bar">
        <a href="index.php" class="logo">
            <img src="./aseets/logo.png" alt="Logo PC Extreme" class="logo-img">
            <h1>PC EXTREME</h1>
        </a>
        <nav class="main-nav">
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="consultaequipo.php">Consulta tu equipo</a></li>
                <li><a href="productos.php">Productos</a></li>
                <li><a href="#">Servicios</a></li>
                <li><a href="misionyvision.php">Sobre nosotros</a></li>
            </ul>
        </nav>
        <div class="user-area">
            <div class="auth-dropdown">
                
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <a href="#" class="login-button" id="authButton" style="background-color: #2d2d2d; border: 1px solid #76c838;"> 
                        Hola, <?php echo $_SESSION['usuario_nombre']; ?> 
                    </a>
                    
                    <div class="auth-dropdown-menu" id="authMenu">
                        <a href="#">Mi Perfil</a>
                        <a href="logout.php" style="color: #ff6b6b;">Cerrar Sesión</a>
                    </div>

                <?php else: ?>
                    <a href="#" class="login-button" id="authButton"> Cuenta </a>
                    
                    <div class="auth-dropdown-menu" id="authMenu">
                        <a href="./login.html">Iniciar Sesión</a>
                        <a href="login.html?mode=registro">Registrarse</a>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</header>