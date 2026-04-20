// Función para formatear fecha de YYYY-MM-DD a DD/MM/YYYY
function formatearFecha(fechaString) {
    if (!fechaString) return "No consta";
    // Aseguramos que solo tomamos la parte de la fecha si viene con hora
    const fechaParte = fechaString.split(' ')[0];
    const [year, month, day] = fechaParte.split('-');
    return `${day}/${month}/${year}`;
}

// Función para quitar los segundos de la hora
// Y manejar el caso de que venga formato Date (YYYY-MM-DD HH:MM:SS)
function formatearHora(horaString) {
    if (!horaString) return "";
    
    // Si la cadena incluye un espacio (ej: "2024-01-01 18:30:00"), tomamos la segunda parte
    if (horaString.includes(' ')) {
        horaString = horaString.split(' ')[1];
    }
    
    // Devolvemos los primeros 5 caracteres (HH:MM)
    return horaString.substring(0, 5);
}

// Cargar datos
// Cargar datos
async function cargarDatos() {
    // 1. OBTENER EL DNI DE LA URL
    const params = new URLSearchParams(window.location.search);
    
    // Mantenemos el parámetro 'DNI/NIF'
    const dniBusqueda = params.get('DNI/NIF');

    // Validación: Si no hay DNI en la URL, paramos la ejecución
    if (!dniBusqueda) {
        console.error("No se ha proporcionado un DNI en la URL");
        document.querySelector('.container').innerHTML = "<h1>Error: No se especificó ningún alumno.</h1>";
        return;
    }

    try {
        const response = await fetch('./json.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ 
                route: '/api/visualizar-alumno', 
                alumno_dni_nif: dniBusqueda 
            })
        });

        // --- CAMBIO PARA DEBUG (SOLUCIÓN DEL ERROR) ---
        
        // 1. Leemos la respuesta como texto plano primero
        const textoRespuesta = await response.text();
        
        // 2. Intentamos parsear ese texto a JSON
        let dataJson;
        try {
            dataJson = JSON.parse(textoRespuesta);
        } catch (e) {
            // SI FALLA AQUÍ es porque PHP devolvió HTML (el error que tienes)
            console.error("CRITICAL ERROR: El servidor no devolvió JSON.");
            console.log("RESPUESTA RECIBIDA DEL SERVIDOR:", textoRespuesta); // <--- MIRA ESTO EN LA CONSOLA
            throw new Error("El servidor devolvió un error (HTML) en lugar de datos JSON. Revisa la consola para ver el mensaje de PHP.");
        }

        // 3. Verificamos si la respuesta HTTP fue exitosa
        if (!response.ok) {
            throw new Error(`Error HTTP: ${response.status} - ${dataJson.error || 'Error desconocido'}`);
        }
        
        // 4. Verificamos si hay error lógico del backend (ej: alumno no encontrado)
        if (dataJson.error) {
            alert(dataJson.error);
            return;
        }

        // --- FIN DEL CAMBIO DE DEBUG ---

        // Extraemos el objeto alumno
        const alumno = dataJson.alumno;

        if (!alumno) {
            alert("Alumno no encontrado en la respuesta");
            return;
        }

        // 1. RELLENAR DATOS PERSONALES
        const elementosNombre = document.querySelectorAll('.alumno-nombre');

        elementosNombre.forEach(elemento => {
            elemento.textContent = alumno.nombre; 
        });

        if (alumno.imagen){
            document.getElementById('foto-perfil').src = alumno.imagen;
        }

        document.getElementById('alumno-dni').textContent = alumno.dni_nif;
        document.getElementById('alumno-sexo').textContent = alumno.sexo === 'M' ? 'Mujer' : 'Hombre';
        document.getElementById('alumno-nacimiento').textContent = formatearFecha(alumno.fecha_nacimiento);
        document.getElementById('alumno-telefono').textContent = alumno.telefono;

        // 2. RELLENAR TUTOR
        const tutor = dataJson.tutor;
        if (tutor) {
            document.getElementById('tutor-nombre').textContent = tutor.nombre;
            document.getElementById('tutor-dni').textContent = tutor.dni_nif;
            document.getElementById('tutor-telefono').textContent = tutor.telefono;
        } else {
            document.getElementById('tutor-nombre').textContent = "-";
            document.getElementById('tutor-dni').textContent = "-";
            document.getElementById('tutor-telefono').textContent = "-";
        }

        // 3. RELLENAR SALUD
        document.getElementById('salud-discapacidad').textContent = alumno.discapacidad || "";
        document.getElementById('salud-enfermedades').textContent = alumno.enfermedades || "";
        document.getElementById('salud-otro').textContent = alumno.otro || "";

        // 4. CORREO
        document.getElementById('alumno-correo').textContent = alumno.correo;

        // 5. GIMNASIOS (SEDES)
        const contenedorGimnasios = document.getElementById('container-gimnasios');
        contenedorGimnasios.innerHTML = ""; 
        const sedes = dataJson.sedes;

        if (sedes && sedes.length > 0) {
            sedes.forEach(sede => {
                contenedorGimnasios.innerHTML += `<div class="gym-name">${sede.nombre}</div>`;
            });
        } else {
            contenedorGimnasios.innerHTML = `<div class="gym-name">Sin gimnasio asignado</div>`;
        }

        // 6. TURNOS
        const contenedorTurnos = document.getElementById('container-turnos');
        contenedorTurnos.innerHTML = "";
        const turnos = dataJson.turnos;

        if (turnos && turnos.length > 0) {
            turnos.forEach(turno => {
                const html = `
                    <div class="list-row">
                        <span>Turno de ${turno.tipo_arte_marcial}</span>
                        <div class="row-details">
                            Sede: ${turno.sede}<br>
                            Hora de ${formatearHora(turno.hora_comienzo)} a ${formatearHora(turno.hora_fin)}
                        </div>
                    </div>`;
                contenedorTurnos.innerHTML += html;
            });
        }

        // 7. EVENTOS
        const contenedorEventos = document.getElementById('container-eventos');
        contenedorEventos.innerHTML = "";
        const eventos = dataJson.eventos;

        if (eventos && eventos.length > 0) {
            eventos.forEach(evento => {
                const html = `
                    <div class="list-row">
                        <span>${evento.titulo}</span>
                        <span class="row-details">Fecha: ${formatearFecha(evento.fecha)}</span>
                    </div>`;
                contenedorEventos.innerHTML += html;
            });
        }

        // 8. CINTURÓN
        if (alumno.cinturon) {
            document.getElementById('cinturon-nombre').textContent = `Cinturón ${alumno.cinturon}`;
            document.getElementById('cinturon-fecha').textContent = ""; 
        }

        // 9. LOGROS
        const contenedorLogros = document.getElementById('container-logros');
        contenedorLogros.innerHTML = "";
        const logros = dataJson.logros;

        if (logros && logros.length > 0) {
            logros.forEach(logro => {
                const html = `
                    <div class="list-row">
                        <span>${logro.descripcion}</span>
                        <span class="row-details">Obtenido el día: ${formatearFecha(logro.fecha_obtencion)}</span>
                    </div>`;
                contenedorLogros.innerHTML += html;
            });
        }

    } catch (error) {
        console.error("Error cargando los datos:", error);
        // Mostramos el error en pantalla para que sea visible rápidamente
        document.querySelector('.container').innerHTML = `<div style="color:red; padding:20px;">
            <h1>Error de Sistema</h1>
            <p>${error.message}</p>
            <p>Abre la consola (F12) para ver el detalle exacto del error.</p>
        </div>`;
    }
}

// Iniciar carga
cargarDatos();