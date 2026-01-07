document.addEventListener('DOMContentLoaded', () => {
    
    // 1. Ocultar/Mostrar el menú de autenticación (Dropdown)
    const authButton = document.getElementById('authButton');
    const authMenu = document.getElementById('authMenu');

    if (authButton && authMenu) {
        authButton.addEventListener('click', (e) => {
            e.preventDefault();
            authMenu.classList.toggle('show');
        });

        document.addEventListener('click', (e) => {
            if (!authButton.contains(e.target) && !authMenu.contains(e.target)) {
                authMenu.classList.remove('show');
            }
        });
    }

    // 2. Lógica de MOSTRAR/OCULTAR la consulta del equipo
    
    // Seleccionar el botón "Buscar" (es una etiqueta <a>)
    const buscarButton = document.querySelector('.encabezado .buscar-button');
    
    // Seleccionar la sección que queremos mostrar/ocultar
    const sectionConsulta = document.querySelector('.section-consulta');
    
    if (buscarButton && sectionConsulta) {
        buscarButton.addEventListener('click', (e) => {
            e.preventDefault(); // Evita que el enlace recargue la página
            
            // Lógica para mostrar la sección si está oculta
            if (sectionConsulta.style.display === 'none' || sectionConsulta.style.display === '') {
                // Aquí, 'block' fuerza que se muestre como un bloque.
                // Si quieres que mantenga el comportamiento flexible que definiste en CSS, 
                // usa 'block' o 'flex' dependiendo de cómo esté configurado el contenedor padre.
                sectionConsulta.style.display = 'block'; 
                
                // Opcional: Podrías cambiar el texto del botón si lo deseas.
                // buscarButton.textContent = 'Nueva Búsqueda'; 
            }
            
            // Si estuviéramos haciendo la consulta real (PHP), 
            // esta es la parte donde se enviaría la solicitud AJAX.
        });
    }
});