document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('student-form');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        // Collect fields by name
        const fd = new FormData(form);
        const data = Object.fromEntries(fd.entries());

        // Convert checkboxes to booleans/ints
        data.whatsapp = form.querySelector('input[name="whatsapp"]')?.checked ? 1 : 0;
        data.fotos = form.querySelector('input[name="fotos"]')?.checked ? 1 : 0;
        data.terminos = form.querySelector('input[name="terminos"]')?.checked ? true : false;

        // Map correo_cuenta to correo_tutor if not provided
        if (!data.correo_cuenta) data.correo_cuenta = data.correo_tutor || '';

        // Basic client-side validation for required fields
        const required = ['nombre_alumno','apellidos_alumno','dni_nif_alumno','sexo','fecha_nacimiento','nombre_tutor','apellidos_tutor','dni_nif_tutor','telefono_tutor','correo_tutor','correo_cuenta'];
        for (const key of required) {
            if (!data[key] || data[key].trim() === '') {
                alert('Falta el campo: ' + key.replace('_', ' '));
                return;
            }
        }
        if (!data.terminos) { alert('Debes aceptar términos y condiciones'); return; }

        try {
            const res = await window.API.submitFormulario(data);
            if (res && res.status === 'ok') {
                window.location.href = 'aceptado.html';
            } else {
                alert(res && res.error ? res.error : 'Respuesta inesperada de la API');
            }
        } catch (err) {
            console.error(err);
            alert(err.message || 'Error al enviar el formulario');
        }
    });
});
