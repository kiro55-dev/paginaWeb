/* Archivo: js/contact.js - VERSIÓN FINAL DEFINITIVA */

document.addEventListener('DOMContentLoaded', function() {

    // 1. OBTENER ELEMENTOS DEL HTML
    const form = document.getElementById('contactForm');
    const modal = document.getElementById('successModal');
    const btnEnviar = document.getElementById('btnEnviar');
    const btnCerrar = document.getElementById('btnCerrarModal');
    
    const emailInput = document.getElementById('emailInput');
    const emailFeedback = document.getElementById('emailFeedback');
    const emailLoading = document.getElementById('emailLoading');

    // =================================================================
    // 👇👇 ZONA EDITABLE: PEGA TU CLAVE AQUÍ ENTRE LAS COMILLAS 👇👇
    // =================================================================
    const API_KEY = "d06fa00f5ecd48efa6e7221b32f767a7"; 
    // Ejemplo: const API_KEY = "3849238492...";

    // FUNCIÓN AUXILIAR: VALIDAR FORMATO VISUAL (REGEX)
    // Esto es un filtro rápido antes de molestar a la API
    function esFormatoValido(email) {
        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
    }

    // FUNCIÓN PRINCIPAL: CONSULTAR A LA API
    // Aquí es donde el 'email' entra como parámetro (la pelota que le pasamos)
    async function verificarEmailReal(email) {
        
        // Preparar interfaz (mostrar "cargando", bloquear botón)
        if (emailLoading) emailLoading.style.display = 'block';
        if (emailFeedback) emailFeedback.style.display = 'none';
        if (btnEnviar) btnEnviar.disabled = true;
        if (emailInput) emailInput.style.borderColor = ''; 

        try {
            // 1. CONSTRUIMOS LA URL
            // Usamos encodeURIComponent por seguridad (por si el email tiene símbolos raros)
            const url = `https://emailvalidation.abstractapi.com/v1/?api_key=${API_KEY}&email=${encodeURIComponent(email)}`;
            
            console.log("🔍 Consultando a la API para:", email);

            // 2. HACEMOS LA PETICIÓN
            const response = await fetch(url);
            const data = await response.json();

            // Ocultar cargando
            if (emailLoading) emailLoading.style.display = 'none';

            // 3. SEGURIDAD: Comprobar si la API nos ha dado un error (ej: clave mal puesta)
            if (data.error) {
                console.warn("⚠️ La API dio error (dejamos pasar al usuario):", data.error);
                // Si la API falla, desbloqueamos para que el formulario siga funcionando
                if (btnEnviar) btnEnviar.disabled = false;
                return;
            }

            // 4. ANALIZAR RESPUESTA DE LA API
            // ¿Existe el correo? (DELIVERABLE = Existe, UNDELIVERABLE = No existe)
            if (data.deliverability === "UNDELIVERABLE") {
                throw new Error("Este correo no existe o está inactivo.");
            }
            
            // ¿Es un correo temporal basura?
            if (data.is_disposable_email && data.is_disposable_email.value === true) {
                throw new Error("No se permiten correos temporales.");
            }

            // 5. SI LLEGAMOS AQUÍ, TODO ESTÁ BIEN
            console.log("✅ Correo válido y existente.");
            if (btnEnviar) btnEnviar.disabled = false;
            if (emailInput) emailInput.style.borderColor = 'green';

        } catch (error) {
            // MANEJO DE ERRORES (Usuario o Red)
            console.error("❌ Error de validación:", error);
            
            if (emailLoading) emailLoading.style.display = 'none';
            if (emailFeedback) {
                emailFeedback.innerText = error.message || "Error al validar correo.";
                emailFeedback.style.display = 'block';
            }
            if (emailInput) emailInput.style.borderColor = 'red';
            if (btnEnviar) btnEnviar.disabled = true;
        }
    }

    // EVENTO 1: CUANDO EL USUARIO DEJA DE ESCRIBIR (AL SALIR DEL CAMPO)
    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            // AQUÍ CAPTURAMOS EL EMAIL DEL INPUT
            const email = emailInput.value.trim();

            // Si está vacío, no hacemos nada
            if (email.length === 0) return;

            // Primero filtro visual básico
            if (!esFormatoValido(email)) {
                if (emailFeedback) {
                    emailFeedback.innerText = "Formato de correo incorrecto.";
                    emailFeedback.style.display = 'block';
                }
                emailInput.style.borderColor = 'red';
                btnEnviar.disabled = true;
                return;
            }

            // Si pasa el filtro visual, SE LO PASAMOS a la función (aquí viaja el dato)
            verificarEmailReal(email);
        });

        // EVENTO 2: LIMPIAR ERRORES MIENTRAS ESCRIBE
        emailInput.addEventListener('input', function() {
            if (emailFeedback) emailFeedback.style.display = 'none';
            if (emailLoading) emailLoading.style.display = 'none';
            emailInput.style.borderColor = '';
        });
    }

    // EVENTO 3: ENVÍO DEL FORMULARIO
    if(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault(); // Paramos el envío normal

            // Si el botón sigue bloqueado, no enviamos
            if (btnEnviar && btnEnviar.disabled) return;

            const textoOriginal = btnEnviar ? btnEnviar.innerText : 'Enviar';
            if (btnEnviar) {
                btnEnviar.innerText = "Enviando...";
                btnEnviar.disabled = true;
            }

            // Enviamos los datos
            fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { 'Accept': 'application/json' }
            })
            .then(response => {
                if (response.ok) {
                    if (modal) modal.style.display = 'flex'; // Mostrar modal éxito
                    form.reset(); // Limpiar formulario
                    if (emailInput) emailInput.style.borderColor = '';
                } else {
                    alert("Hubo un problema al enviar el formulario.");
                }
            })
            .catch(error => {
                alert("Error de conexión. Inténtelo más tarde.");
            })
            .finally(() => {
                if (btnEnviar) {
                    btnEnviar.innerText = textoOriginal;
                    btnEnviar.disabled = false;
                }
            });
        });
    }

    // CERRAR MODAL
    if(btnCerrar) {
        btnCerrar.addEventListener('click', function() {
            modal.style.display = 'none';
        });
    }
    
    // Cerrar si clic fuera del modal
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    }
});