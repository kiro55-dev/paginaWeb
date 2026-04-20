/* Archivo: js/validacionGoogle.js MODIFICADO */

document.addEventListener('DOMContentLoaded', function() {

    // Solo ejecutamos la comprobación si estamos en student-form.html
    if (window.location.pathname.includes('student-form.html')) {
        
        // 1. Preguntamos al servidor: "¿Estoy logueado en PHP?"
        fetch('api/get_session.php')
            .then(response => response.json())
            .then(data => {
                
                if (data.isLoggedIn === true) {
                    // --- ESTAMOS LOGUEADOS ---
                    console.log("✅ Sesión PHP confirmada:", data.email);

                    // Rellenar el formulario automáticamente con los datos de PHP
                    const emailInput = document.querySelector('input[name="correo_tutor"]');
                    if (emailInput) {
                        emailInput.value = data.email || '';
                        emailInput.readOnly = true;
                        emailInput.style.backgroundColor = "#e9ecef";
                    }

                    const nombreInput = document.querySelector('input[name="nombre_tutor"]');
                    if (nombreInput && data.name) {
                        nombreInput.value = data.name;
                    }

                    // (Opcional) Actualizamos sessionStorage para que otras partes del JS lo sepan
                    sessionStorage.setItem('isLoggedIn', 'true');
                    sessionStorage.setItem('googleEmail', data.email);

                } else {
                    // --- NO ESTAMOS LOGUEADOS ---
                    // Intentamos ver si era un login antiguo por JS (fallback)
                    const isJsLoggedIn = sessionStorage.getItem('isLoggedIn') === 'true';
                    
                    if (!isJsLoggedIn) {
                        console.warn("⛔ Ni sesión PHP ni JS detectada. Redirigiendo...");
                        alert("Por favor, regístrate o inicia sesión primero.");
                        window.location.href = 'register.html';
                    }
                }
            })
            .catch(error => {
                console.error("Error verificando sesión:", error);
            });
    }
});