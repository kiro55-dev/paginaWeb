document.addEventListener('DOMContentLoaded', () => {
    
    // --- ELEMENTOS DEL DOM ---
    const modalOverlay = document.getElementById('modal-overlay');
    const popupCorreo = document.getElementById('popup-correo');
    const popupPass = document.getElementById('popup-pass');
    
    // Botones para abrir
    const btnEditarCorreo = document.getElementById('cambiar-correo');
    const btnEditarPass = document.getElementById('cambiar-contraseña');
    
    // Botones para cerrar
    const botonesCerrar = document.querySelectorAll('.cerrar-modal');

    // --- FUNCIONES DE APERTURA/CIERRE ---
    
    function abrirModal(tipo) {
        modalOverlay.style.display = 'flex';
        // Ocultamos ambos primero para asegurar
        popupCorreo.style.display = 'none';
        popupPass.style.display = 'none';

        if (tipo === 'correo') {
            popupCorreo.style.display = 'flex';
        } else {
            popupPass.style.display = 'flex';
            // Limpiar inputs de contraseña por seguridad al abrir
            document.getElementById('form-pass').reset();
        }
    }

    function cerrarModal() {
        modalOverlay.style.display = 'none';
    }

    // Listeners abrir
    btnEditarCorreo.addEventListener('click', () => abrirModal('correo'));
    btnEditarPass.addEventListener('click', () => abrirModal('pass'));

    // Listeners cerrar (botones y fondo)
    botonesCerrar.forEach(btn => btn.addEventListener('click', cerrarModal));
    modalOverlay.addEventListener('click', (e) => {
        if (e.target === modalOverlay) cerrarModal();
    });


    // --- LÓGICA 1: CAMBIAR CORREO ---
    const formCorreo = document.getElementById('form-correo');
    
    formCorreo.addEventListener('submit', async (e) => {
        e.preventDefault(); // Evitar recarga
        
        const email1 = document.getElementById('email-nuevo').value.trim();
        const email2 = document.getElementById('email-repetir').value.trim();
        const advFormato = document.getElementById('adv-email-formato');
        const advCoincide = document.getElementById('adv-email-coincide');

        // Reset advertencias
        advFormato.style.display = 'none';
        advCoincide.style.display = 'none';

        // 1. Validar formato (Regex simple)
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email1)) {
            advFormato.style.display = 'block';
            return;
        }

        // 2. Validar coincidencia
        if (email1 !== email2) {
            advCoincide.style.display = 'block';
            return;
        }

        // 3. Enviar a PHP
        enviarDatos({
            accion: 'cambiar_correo',
            nuevo_correo: email1
        });
    });


    // --- LÓGICA 2: CAMBIAR CONTRASEÑA ---
    const formPass = document.getElementById('form-pass');

    formPass.addEventListener('submit', async (e) => {
        e.preventDefault();

        const actual = document.getElementById('pass-actual').value;
        const nueva = document.getElementById('pass-nueva').value;
        const repetir = document.getElementById('pass-repetir').value;
        
        const advCoincide = document.getElementById('adv-pass-coincide');
        const advLongitud = document.getElementById('adv-pass-longitud');

        advCoincide.style.display = 'none';
        advLongitud.style.display = 'none';

        // 1. Validar Longitud mínima (ej: 6 caracteres)
        if (nueva.length < 6) {
            advLongitud.style.display = 'block';
            return;
        }

        // 2. Validar coincidencia de nuevas contraseñas
        if (nueva !== repetir) {
            advCoincide.style.display = 'block';
            return;
        }

        // 3. Enviar a PHP
        // Nota: Enviamos la contraseña actual sin hashear. 
        // El servidor hará el password_verify().
        enviarDatos({
            accion: 'cambiar_pass',
            pass_actual: actual,
            pass_nueva: nueva
        });
    });


    // --- FUNCIÓN GENÉRICA AJAX ---
    async function enviarDatos(datos) {
        const formData = new FormData();
        for (const key in datos) {
            formData.append(key, datos[key]);
        }

        try {
            // Ajusta esta ruta a donde tengas el archivo "seguridad_usuario.php"
            const response = await fetch('../api/config/seguridad_usuario.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.exito) {
                alert('✅ ' + result.mensaje);
                cerrarModal();
                // Opcional: Recargar página para ver cambios (especialmente correo)
                if(datos.accion === 'cambiar_correo') location.reload();
            } else {
                alert('❌ Error: ' + result.mensaje);
            }

        } catch (error) {
            console.error('Error:', error);
            alert('Error de conexión con el servidor.');
        }
    }
});