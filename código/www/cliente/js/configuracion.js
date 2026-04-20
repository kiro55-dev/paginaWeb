document.addEventListener('DOMContentLoaded', () => {

    // Referencias a los elementos del DOM
    const switchCalendar = document.getElementById('switch-calendar');
    const selectPrivacidad = document.getElementById('select-privacidad');
    const selectNotificaciones = document.getElementById('select-notificaciones');

    // Función genérica para enviar datos a la API
    const actualizarConfiguracion = async (accion, valor) => {
        
        const formData = new FormData();
        formData.append('accion', accion);
        formData.append('valor', valor);

        try {
            // Ruta relativa basada en lo que me indicaste
            const response = await fetch('../api/config/actualizar_configuracion.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (data.status === 'success') {
                console.log(`✅ ${accion} actualizado a: ${valor}`);
                // Aquí podrías mostrar un pequeño "toast" o aviso visual de éxito
            } else {
                console.error(`❌ Error al actualizar ${accion}:`, data.msg);
                alert('Hubo un error al guardar la configuración.');
            }

        } catch (error) {
            console.error('Error de red:', error);
        }
    };

    // 1. EVENTO: Google Calendar (Switch)
    if (switchCalendar) {
        switchCalendar.addEventListener('change', (e) => {
            // Enviamos 'true' o 'false' dependiendo si está marcado
            actualizarConfiguracion('sincronizar_calendar', e.target.checked);
        });
    }

    // 2. EVENTO: Privacidad (Select)
    if (selectPrivacidad) {
        selectPrivacidad.addEventListener('change', (e) => {
            // Enviamos 'publico' o 'privado'
            actualizarConfiguracion('privacidad', e.target.value);
        });
    }

    // 3. EVENTO: Notificaciones (Select)
    if (selectNotificaciones) {
        selectNotificaciones.addEventListener('change', (e) => {
            // Enviamos 'todas', 'esenciales' o 'ninguna'
            actualizarConfiguracion('notificaciones', e.target.value);
        });
    }

});