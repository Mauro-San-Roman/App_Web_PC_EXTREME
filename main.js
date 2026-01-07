/* =========================================
   1. LÓGICA DEL MENÚ DROPDOWN (HEADER)
   ========================================= */
const authButton = document.getElementById('authButton');
const authMenu = document.getElementById('authMenu');

if (authButton && authMenu) {
    authButton.addEventListener('click', function(event) {
        event.preventDefault(); 
        authMenu.classList.toggle('show');
    });

    window.addEventListener('click', function(event) {
        if (!authButton.contains(event.target) && !authMenu.contains(event.target)) {
            authMenu.classList.remove('show');
        }
    });
}

/* =========================================
   2. LÓGICA DE LOGIN vs REGISTRO
   ========================================= */
document.addEventListener('DOMContentLoaded', () => {
    
    // Elementos
    const mainCard = document.querySelector('.contenido-login-card');
    const bloqueLogin = document.getElementById('bloque-login');
    const bloqueRegistro = document.getElementById('bloque-registro');
    const btnIrRegistro = document.getElementById('ir-a-registro');
    const btnIrLogin = document.getElementById('ir-a-login');

    // Validación para evitar errores en otras páginas
    if (!bloqueLogin || !bloqueRegistro || !mainCard) {
        return; 
    }

    // Funciones
    function mostrarRegistro() {
        bloqueLogin.classList.add('oculto');
        bloqueRegistro.classList.remove('oculto');
        // Aquí se activa la animación de anchura
        mainCard.classList.add('modo-registro'); 
        document.title = "Registrarse — PC EXTREME";
    }

    function mostrarLogin() {
        bloqueRegistro.classList.add('oculto');
        bloqueLogin.classList.remove('oculto');
        // Aquí vuelve al tamaño original
        mainCard.classList.remove('modo-registro');
        document.title = "Iniciar Sesión — PC EXTREME";
    }

    // Event Listeners
    if (btnIrRegistro) {
        btnIrRegistro.addEventListener('click', (e) => {
            e.preventDefault();
            mostrarRegistro();
        });
    }

    if (btnIrLogin) {
        btnIrLogin.addEventListener('click', (e) => {
            e.preventDefault();
            mostrarLogin();
        });
    }

    // Detectar URL
    const params = new URLSearchParams(window.location.search);
    if (params.get('mode') === 'registro') {
        mostrarRegistro();
    }
});