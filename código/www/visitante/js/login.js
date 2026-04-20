document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('login-form');
    const emailInput = document.getElementById('login-email');
    const passInput = document.getElementById('login-password');
    const btnLogin = document.getElementById('btn-login');

    // Referencias a los divs de error
    const errorEmail = document.getElementById('error-email');
    const errorPass = document.getElementById('error-password');
    const errorGeneral = document.getElementById('error-general');

    // Función para limpiar errores visuales
    const clearErrors = () => {
        errorEmail.style.display = 'none';
        errorPass.style.display = 'none';
        errorGeneral.style.display = 'none';
        emailInput.style.borderColor = '#ccc'; // Color original
        passInput.style.borderColor = '#ccc';
    };

    if (!form) return; // Seguridad

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        clearErrors();

        const correo = emailInput.value.trim();
        const contrasena = passInput.value.trim();
        let hasError = false;

        // --- 1. Validación Frontend Básica ---
        
        // Validar formato de correo
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(correo)) {
            errorEmail.innerText = "• El formato del correo no es válido.";
            errorEmail.style.display = 'block';
            emailInput.style.borderColor = 'red';
            hasError = true;
        }

        if (contrasena === "") {
            errorPass.innerText = "• Introduce tu contraseña.";
            errorPass.style.display = 'block';
            passInput.style.borderColor = 'red';
            hasError = true;
        }

        if (hasError) return; 

        // --- 2. Envío al Servidor (AJAX / Fetch) ---
        btnLogin.disabled = true;
        btnLogin.innerText = "Verificando...";

        try {
            const response = await fetch('api/login.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `correo=${encodeURIComponent(correo)}&contrasena=${encodeURIComponent(contrasena)}`
            });

            // Leer texto primero para evitar errores de JSON
            const rawText = await response.text();
            let data;

            try {
                data = JSON.parse(rawText);
            } catch (jsonError) {
                console.error("Respuesta cruda del servidor (Error PHP):", rawText);
                throw new Error("Error técnico en el servidor. Revisa la consola.");
            }

            // --- 3. Procesar respuesta lógica ---
            if (data.success) {
                
                // Guardar en sessionStorage
                const emailAGuardar = data.email || correo;
                sessionStorage.setItem('cuenta', emailAGuardar);

                // --- CAMBIO PRINCIPAL AQUÍ ---
                // Verificamos si es admin (1) o alumno (0)
                // data.role viene del PHP que acabamos de modificar
                if (data.role == 1) {
                    // SI ES ADMIN: Redirigir a carpeta admin
                    // (Ajusta la ruta '../admin/' si tu carpeta se llama diferente)
                    window.location.href = '../admin/webClubTaekwondo/paginas/InicioTurnosProfesor.html'; 
                } else {
                    // SI ES ALUMNO: Redirigir a turno
                    window.location.href = '../cliente/paginas/turno.html'; 
                }

            } else {
                // Errores devueltos por PHP
                if (data.type === 'password') {
                    errorPass.innerText = "• " + data.message;
                    errorPass.style.display = 'block';
                    passInput.style.borderColor = 'red';
                } else if (data.type === 'email') {
                    errorEmail.innerText = "• " + data.message;
                    errorEmail.style.display = 'block';
                    emailInput.style.borderColor = 'red';
                } else {
                    errorGeneral.innerText = data.message;
                    errorGeneral.style.display = 'block';
                }
            }

        } catch (error) {
            console.error(error);
            errorGeneral.innerText = error.message || "Error de conexión con el servidor.";
            errorGeneral.style.display = 'block';
        } finally {
            btnLogin.disabled = false;
            btnLogin.innerText = "Continuar";
        }
    });
    
    // Limpiar inputs al escribir
    emailInput.addEventListener('input', () => {
        errorEmail.style.display = 'none';
        emailInput.style.borderColor = '#ccc';
    });
    passInput.addEventListener('input', () => {
        errorPass.style.display = 'none';
        passInput.style.borderColor = '#ccc';
    });
});