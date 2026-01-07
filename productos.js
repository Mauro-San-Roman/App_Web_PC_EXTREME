document.addEventListener('DOMContentLoaded', () => {
    // 1. Seleccionar todos los elementos necesarios
    const botones = document.querySelectorAll('.productos-button');
    const contenidos = document.querySelectorAll('.contenedor-productos');

    // Función para manejar el cambio de pestaña
    function cambiarPestana(botonClickeado) {
        
        // Desactivar todos los botones y contenidos
        botones.forEach(b => b.classList.remove('active'));
        contenidos.forEach(c => c.classList.remove('active'));
        
        // Activar el botón que fue clickeado
        botonClickeado.classList.add('active');
        
        // 2. Determinar el ID del contenido objetivo
        // El ID del botón es 'btn-NOMBRE' y el del contenido es 'contenido-NOMBRE'
        // El nombre (NOMBRE) ahora viene directamente de la categoría de la BD.
        const targetId = botonClickeado.id.replace('btn-', 'contenido-');
        const contenidoObjetivo = document.getElementById(targetId);
        
        // 3. Mostrar el contenido objetivo
        if (contenidoObjetivo) {
            contenidoObjetivo.classList.add('active');
        }
    }

    // 4. Inicialización (Asegurar que el primer elemento está activo al cargar)
    const primerBoton = document.querySelector('.tabs-nav .productos-button:first-child');
    if (primerBoton) {
        // Ejecutar la función para asegurar que el contenido inicial se muestre
        cambiarPestana(primerBoton); 
    }
    
    // 5. Asignar el evento de click a todos los botones
    botones.forEach(boton => {
        boton.addEventListener('click', function() {
            cambiarPestana(this); // 'this' se refiere al botón clickeado
        });
    });
    
    // Dropdown para la cuenta (copiado del original)
    const authButton = document.getElementById('authButton');
    const authMenu = document.getElementById('authMenu');

    if (authButton && authMenu) {
        authButton.addEventListener('click', (e) => {
            e.preventDefault();
            authMenu.classList.toggle('show');
        });

        // Ocultar el menú si se hace clic fuera
        document.addEventListener('click', (e) => {
            if (!authButton.contains(e.target) && !authMenu.contains(e.target)) {
                authMenu.classList.remove('show');
            }
        });
    }
});