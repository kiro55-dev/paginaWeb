const formulario = document.getElementById('formularioFacturacion');
const checkbox = document.getElementById('guardarParaProximaVez');

// Función para llamar a la API de forma asíncrona
async function guardarEnApi(datos) {
    // Obtenemos el estado del checkbox
    const recordadValor = document.getElementById('guardarParaProximaVez').checked ? 1 : 0;

    const datosParaEnviar = {
        ...datos,
        recordad: recordadValor,
        route: 'datosFacturacion'
    };

    try {
        const respuesta = await fetch('./json.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(datosParaEnviar)
        });

        // --- CAMBIO PARA DEPURAR EL ERROR ---
        // 1. Obtenemos la respuesta como texto plano primero
        const textoRespuesta = await respuesta.text(); 
        
        console.log("🔥 RESPUESTA CRUDA DEL PHP:", textoRespuesta); // <--- MIRA ESTO EN LA CONSOLA

        // 2. Intentamos convertirlo a JSON manualmente
        try {
            const resultadoApi = JSON.parse(textoRespuesta);
            console.log("Respuesta JSON parseada:", resultadoApi);
            return resultadoApi.success;
        } catch (e) {
            console.error("❌ El PHP no devolvió JSON válido. Probablemente hay un error de código en PHP.");
            return false;
        }
        // ------------------------------------
        
    } catch (error) {
        console.error("❌ Error de red o ejecución:", error);
        return false; 
    }
}

// Escuchar el evento de envío del formulario
formulario.addEventListener('submit', async (e) => { // Usamos 'async' aquí
    e.preventDefault(); 

    console.log("📧 Correo detectado:", correoUsuario); 

    // 1. Recolección de Datos del Formulario
    const Facturación = {
        nombre: document.getElementById('nombre').value,
        apellidos: document.getElementById('apellidos').value,
        direccion: document.getElementById('direccion').value,
        infoAdicional: document.getElementById('info-adicional').value,
        pais: document.getElementById('pais').value,
        localidad: document.getElementById('localidad').value,
        codigoPostal: document.getElementById('codigo-postal').value,
        email: correoUsuario,
        telefono: document.getElementById('telefono').value,
    };

    // 2. **Guardado en la Sesión (SIEMPRE)**
    sessionStorage.setItem('datosFacturación', JSON.stringify(Facturación));
    console.log("✅ Datos guardados en sessionStorage.");
    
    // 3. **Guardado a través de la API (CONDICIONAL)**
    let debeRedirigir = true;

    if (checkbox.checked) {
        console.log("Preparando para guardar datos permanentemente...");
        // Esperamos (await) la respuesta de la función fetch
        const apiExitosa = await guardarEnApi(Facturación); 
        
        if (apiExitosa) {
            console.log("💾 Datos guardados en la API exitosamente.");
        } else {
            console.error("❌ No se pudieron guardar los datos permanentemente. Continuar con el proceso.");
            // Si el guardado falla, podríamos optar por no redirigir o mostrar un error más claro.
            // Por simplicidad, aquí mantenemos la redirección.
        }
    } else {
        console.log("🚫 Guardado permanente no solicitado.");
    }
    
    // 4. Redirección al proceso de pago después de todas las operaciones
    if (debeRedirigir) {
        console.log("Redirigiendo a procesodePagoDos.html...");
        window.location.href = 'procesodePagoDos.html';
    }
});

// Opcional: Función para precargar los datos de sessionStorage al cargar la página
document.addEventListener('DOMContentLoaded', () => {
    const datosGuardados = sessionStorage.getItem('datosFacturación');
    if (datosGuardados) {
        const Facturación = JSON.parse(datosGuardados);
        
        document.getElementById('nombre').value = Facturación.nombre || '';
        document.getElementById('apellidos').value = Facturación.apellidos || '';
        document.getElementById('direccion').value = Facturación.direccion || '';
        document.getElementById('info-adicional').value = Facturación.infoAdicional || '';
        document.getElementById('pais').value = Facturación.pais || '';
        document.getElementById('localidad').value = Facturación.localidad || '';
        document.getElementById('codigo-postal').value = Facturación.codigoPostal || '';
        document.getElementById('email').value = Facturación.email || '';
        document.getElementById('telefono').value = Facturación.telefono || '';

        console.log("Cargados datos de sessionStorage para rellenar el formulario.");
    }
});

