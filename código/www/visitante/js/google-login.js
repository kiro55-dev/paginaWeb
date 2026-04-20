/* Archivo: js/google-login.js FINAL */

function decodeJwtResponse(token) {
    var base64Url = token.split('.')[1];
    var base64 = base64Url.replace(/-/g, '+').replace(/_/g, '/');
    var jsonPayload = decodeURIComponent(window.atob(base64).split('').map(function(c) {
        return '%' + ('00' + c.charCodeAt(0).toString(16)).slice(-2);
    }).join(''));
    return JSON.parse(jsonPayload);
}

function handleCredentialResponse(response) {
    try {
        // 1. Decodificar datos de Google
        const data = decodeJwtResponse(response.credential);
        console.log("📡 Conectando con base de datos para:", data.email);

        // 2. ENVIAR A PHP
        // (Asegúrate de que la ruta a api/login_google.php sea correcta desde donde está este JS)
        fetch('api/login_google.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(res => res.json())
        .then(serverResp => {
            console.log("Respuesta del servidor:", serverResp);

            if (serverResp.success) {
                
                // ==========================================
                // 💾 GUARDAR SESIÓN (IMPORTANTE)
                // ==========================================
                // Guardamos el email para que las otras páginas sepan quién eres
                const emailAGuardar = serverResp.email || data.email;
                sessionStorage.setItem('cuenta', emailAGuardar);

                // ==========================================
                // 🚦 REDIRECCIÓN
                // ==========================================
                
                if (serverResp.is_new_user) {
                    // Si es nuevo, va al formulario de registro
                    console.log("Usuario nuevo -> Formulario de estudiante");
                    window.location.href = 'student-form.html';
                } else {
                    // Si ya existe, va al turno (Ruta solicitada)
                    console.log("Usuario existente -> Turno");
                    window.location.href = '../cliente/paginas/turno.html';
                }

            } else {
                // Error devuelto por PHP (ej: fallo de conexión BD)
                console.error("Error del servidor:", serverResp.message);
                alert("Error al acceder: " + serverResp.message);
            }
        })
        .catch(error => {
            console.error("Error de comunicación con PHP:", error);
            alert("Error de conexión. Revisa la consola (F12).");
        });

    } catch (error) {
        console.error("❌ Error general en JS:", error);
    }
}

// Exponer la función globalmente
window.handleCredentialResponse = handleCredentialResponse;