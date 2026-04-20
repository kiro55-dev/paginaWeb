 document.addEventListener("DOMContentLoaded", function() {
        // 1. Referencias a los elementos del DOM
        const modal = document.getElementById('miModal');
        const btnCancelar = document.getElementById('cancelarBtn');
        const btnSalir = document.getElementById('eliminarBtn');
        
        // Variable para guardar la URL a la que el usuario quería ir
        let urlDestino = '';

        // 2. Función para mostrar el modal
        // Usamos 'flex' porque tu CSS tiene align-items: center y justify-content: center
        function mostrarPopup() {
            modal.style.display = 'flex';
        }

        // 3. Función para ocultar el modal
        function ocultarPopup() {
            modal.style.display = 'none';
            urlDestino = ''; // Limpiamos la URL guardada
        }

        // 4. Interceptar clics en todos los enlaces de la página
        // Esto detecta cuando el usuario intenta navegar a otra parte
        document.addEventListener('click', function(e) {
            // Buscamos si el elemento clicado (o sus padres) es un enlace <a>
            const enlace = e.target.closest('a');

            if (enlace) {
                const href = enlace.getAttribute('href');

                // Filtros para saber si debemos mostrar el aviso:
                // - Que tenga href
                // - Que no sea un enlace vacío o ancla interna (#)
                // - Que no sea un target="_blank" (abrir en nueva pestaña)
                // - Que no sea una llamada a javascript
                if (href && 
                    href !== '#' && 
                    !href.startsWith('#') && 
                    !href.startsWith('javascript') && 
                    enlace.target !== '_blank') {
                    
                    e.preventDefault(); // ¡ALTO! No cambies de página todavía
                    urlDestino = href;  // Guardamos a dónde quería ir
                    mostrarPopup();     // Mostramos tu modal personalizado
                }
            }
        });

        // 5. Configurar Botón CANCELAR
        btnCancelar.addEventListener('click', function() {
            ocultarPopup();
        });

        // 6. Configurar Botón SALIR
        btnSalir.addEventListener('click', function() {
            if (urlDestino) {
                // Ahora sí, redirigimos al usuario
                window.location.href = urlDestino;
            } else {
                // Si por alguna razón no hay URL (ej. lógica personalizada), solo cerramos
                ocultarPopup();
            }
        });

        // 7. (Opcional) Cerrar si se hace clic en el fondo oscuro fuera del modal
        window.addEventListener('click', function(e) {
            if (e.target === modal) {
                ocultarPopup();
            }
        });
    });
    // Agrega esto SOLO si quieres que salga el aviso nativo al cerrar la pestaña
window.addEventListener('beforeunload', function (e) {
    e.preventDefault();
    e.returnValue = ''; // Esto activa la alerta estándar del navegador
});