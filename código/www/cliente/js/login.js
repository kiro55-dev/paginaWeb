// login.js

const apiEndpoint = `./json.php`; // Asegúrate de que la ruta relativa sea correcta desde inicioSesion.html

document.getElementById('formLogin').addEventListener('submit', function(e) {
    e.preventDefault(); // Evita que la página se recargue

    // 1. Obtener datos del formulario
    const correo = document.getElementById('correo').value;
    const contrasena = document.getElementById('contrasena').value;
    const divError = document.getElementById('mensajeError');
    const btn = document.getElementById('btnIngresar');

    // Limpiar errores previos y deshabilitar botón
    divError.style.display = 'none';
    divError.innerText = '';
    btn.disabled = true;
    btn.innerText = "Verificando...";

    // 2. Petición Fetch al Router (json.php) con la ruta /api/login
    fetch(apiEndpoint, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ 
            route: '/api/login', // Ruta para el switch de PHP
            correo: correo,
            contrasena: contrasena
        })
    })
    .then(res => res.text()) // Pedimos texto para debuggear como en tu ejemplo
    .then(textoRecibido => {
        // console.log("Debug Login:", textoRecibido); // Descomentar si hay fallos

        try {
            return JSON.parse(textoRecibido);
        } catch (e) {
            throw new Error("Error del servidor (no JSON): " + textoRecibido);
        }
    })
    .then(json => {
        // 3. Manejar la respuesta lógica del PHP
        if (json.error) {
            // Si el PHP devolvió un error (401, 403, 404, etc.)
            throw new Error(json.error);
        }

        if (json.status === 'ok') {
            // ==========================================
            // LOGIN EXITOSO
            // ==========================================
            
            // A. Guardamos la sesión
            sessionStorage.setItem('cuenta', correo);

            // B. Redirección inteligente
            // Verificamos si habíamos guardado la URL de donde venía el usuario
            const urlDestino = sessionStorage.getItem('urlDestino');

            if (urlDestino) {
                // Borramos la variable temporal y vamos a la página anterior
                sessionStorage.removeItem('urlDestino');
                window.location.href = urlDestino;
            } else {
                // Si entró directo al login, lo mandamos al index o dashboard
                window.location.href = 'index.html'; 
            }
        }
    })
    .catch(error => {
        // Mostrar error en pantalla
        divError.innerText = error.message;
        divError.style.display = 'block';
    })
    .finally(() => {
        // Rehabilitar botón
        btn.disabled = false;
        btn.innerText = "Ingresar";
    });
});