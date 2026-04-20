// Función para simular el latido (la línea amarilla)
function getPulseIcon() {
    return `
    <svg class="pulse-icon" viewBox="0 0 50 30">
        <path class="pulse-path" d="M0,15 L15,15 L20,5 L25,25 L30,15 L50,15"></path>
    </svg>`;
}

// Función auxiliar para parsear fechas DD/MM/YYYY a objeto Date
function parseDate(dateString) {
    if (!dateString) return null;
    const parts = dateString.split('/');
    // parts[0] = día, parts[1] = mes, parts[2] = año
    return new Date(parts[2], parts[1] - 1, parts[0]);
}

// Formatear hora (HH:MM:SS -> HH:MM)
function formatTime(timeString) {
    return timeString.substring(0, 5);
}

async function cargarPanel() {
    try {
        // En un entorno real llamarías a tu PHP, aquí uso el nombre del archivo
        // Asegúrate de que la ruta sea correcta
        const response = await fetch('../api/detalleTurno.php'); 
        
        if (!response.ok) throw new Error("Error al cargar API");

        const data = await response.json();
        const info = data.datos;

        /* --------------------------------------
           1. CARGAR HORARIO
        -------------------------------------- */
        const turno = info.Turno;
        const h = turno.Horario;
        const tbody = document.getElementById('tabla-horario-body');
        
        // Creamos la fila del horario
        // Asumimos mapeo: L=1, M=2, X=3, J=4, V=5
        // El PHP devuelve: Dia_1_semana_id, etc.
        
        // Extraemos los días activos en un array simple
        const diasActivos = [
            parseInt(h.Dia_1_semana_id), 
            parseInt(h.Dia_2_semana_id), 
            parseInt(h.Dia_3_semana_id)
        ].filter(d => !isNaN(d)); // Filtrar si alguno viene nulo

        const horaInicio = formatTime(h.Hora_comienzo);
        const horaFin = formatTime(h.Hora_fin);

        // Generamos las celdas (Lunes a Viernes son índices 1 a 5)
        let celdasHTML = `<td class="time-cell">${horaInicio} - ${horaFin}</td>`;
        
        for (let i = 1; i <= 5; i++) {
            if (diasActivos.includes(i)) {
                celdasHTML += `<td>${getPulseIcon()}</td>`;
            } else {
                celdasHTML += `<td></td>`; // Celda vacía
            }
        }

        const row = document.createElement('tr');
        row.innerHTML = celdasHTML;
        tbody.appendChild(row);

        /* --------------------------------------
           2. CARGAR EXAMENES
        -------------------------------------- */
        const divExamen = document.getElementById('info-examen');
        if (turno.Fecha) {
            divExamen.textContent = `Prueba de nivel: ${turno.Fecha}, gimnasio ${turno.Nombre}`;
        } else {
            divExamen.textContent = "Sin exámenes programados";
        }

        /* --------------------------------------
           3. CARGAR EVENTOS
        -------------------------------------- */
        const containerActivos = document.getElementById('eventos-activos');
        const containerProximos = document.getElementById('eventos-proximos');
        
        const hoy = new Date(); // Fecha actual
        // Para pruebas, si hoy es 2025 descomenta esto: 
        // const hoy = new Date(2025, 11, 10); 

        if (info.Eventos && info.Eventos.length > 0) {
            info.Eventos.forEach(evento => {
                const fechaEvento = parseDate(evento.Fecha);
                
                // Calculamos diferencia en días
                const diffTime = fechaEvento - hoy;
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

                const htmlEvento = `
                    <div class="event-item">
                        ${evento['Descripción']}: ${evento.Fecha}
                    </div>
                `;

                // Lógica: Si faltan entre 0 y 7 días -> Activo. Si más -> Próximo
                // Si ya pasó (diffDays < 0), no lo mostramos (o podrías ponerlo en históricos)
                if (diffDays >= 0 && diffDays <= 7) {
                    containerActivos.innerHTML += htmlEvento;
                } else if (diffDays > 7) {
                    containerProximos.innerHTML += htmlEvento;
                }
            });
        }
        
        // Mensajes vacíos si no hay nada
        if (containerActivos.innerHTML === "") containerActivos.innerHTML = "<div>No hay eventos activos</div>";
        if (containerProximos.innerHTML === "") containerProximos.innerHTML = "<div>No hay eventos próximos</div>";


        /* --------------------------------------
           4. CARGAR PROFESORES
        -------------------------------------- */
        const containerProfes = document.getElementById('lista-profesores');
        if (info.Profesores) {
            info.Profesores.forEach(prof => {
                containerProfes.innerHTML += `
                    <div class="profesor-item">
                        <div class="avatar">
                            <img src="../imagenes/login.svg" alt="profesor" class="profeicono">
                        </div>
                        <div class="prof-info">
                            <h4>${prof.Nombre}</h4>
                            <a href="mailto:${prof.Correo}">${prof.Correo}</a>
                        </div>
                    </div>
                `;
            });
        }

        /* --------------------------------------
           5. CARGAR LOGRO
        -------------------------------------- */
        if (info.Logro && info.Logro.Descripcion) {
            document.getElementById('logro-texto').textContent = info.Logro.Descripcion;
        }

    } catch (error) {
        console.error("Error:", error);
    }
}

// Iniciar
cargarPanel();