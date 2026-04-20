document.addEventListener('DOMContentLoaded', () => {
    cargarPlanes();
});

async function cargarPlanes() {
    const contenedor = document.getElementById('contenedor-planes');

    try {
        const respuesta = await fetch('./json.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ route: 'turnos' })
        });

        if (!respuesta.ok) throw new Error('Error al cargar los datos');

        const planes = await respuesta.json();
        
        // Limpiar contenedor por si acaso
        contenedor.innerHTML = '';

        planes.forEach(plan => {
            const article = document.createElement('article');
            article.className = 'plan-card';
            article.id = `plan-card-${plan.id}`;

            article.innerHTML = `
                <div class="card-header">
                    <h2 class="plan-title" id="plan-title-${plan.id}">${plan.titulo}</h2>
                </div>
                <div class="card-body">
                    <p class="section-title" id="plan-audience-${plan.id}">${plan.audiencia}</p>
                    <div class="badge-divider">
                        <div class="badge">Horarios</div>
                    </div>
                    <div class="info-text" id="plan-schedule-${plan.id}">
                        ${plan.horarios}
                    </div>
                    <div class="badge-divider">
                        <div class="badge">Días disponibles</div>
                    </div>
                    <div class="info-text" id="plan-days-${plan.id}">
                        ${plan.dias}
                    </div>
                </div>
                <div class="card-footer">
                    <div class="price-circle">
                        <span class="price-text" id="plan-price-${plan.id}">${plan.precio}</span>
                    </div>
                    <button class="select-button" onclick="seleccionarPlan(${plan.id})">Seleccionar</button>
                </div>
            `;
            contenedor.appendChild(article);
        });

    } catch (error) {
        console.error('Hubo un error:', error);
        contenedor.innerHTML = '<p>Error al cargar los planes. Intente más tarde.</p>';
    }
}

// Función para obtener parámetros de la URL
function getParameterByName(name) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(name);
}

async function seleccionarPlan(id) {
    const dni = getParameterByName('DNI/NIF');
    const tituloElement = document.getElementById(`plan-title-${id}`);
    const nombrePlan = tituloElement ? tituloElement.innerText : 'este plan';

    if (!dni) {
        alert("Error: No se encontró el DNI del alumno en la URL.");
        return;
    }

    if (!confirm(`¿Estás seguro de que deseas inscribir al alumno ${dni} en ${nombrePlan}?`)) {
        return;
    }

    try {
        const respuesta = await fetch('./json.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                route: 'registrarTurno',
                dni_nif: dni,
                turno_id: id,
                correo: correoUsuario
            })
        });

        const resultado = await respuesta.json();

        if (resultado.success) {
            alert("Inscripción realizada con éxito.");
            // Opcional: redireccionar o refrescar
            // window.location.reload();
        } else {
            alert("Error: " + resultado.error);
        }
    } catch (error) {
        console.error('Error en la petición:', error);
        alert("Hubo un error al procesar la solicitud.");
    }
}