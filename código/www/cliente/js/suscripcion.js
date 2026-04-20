document.addEventListener('DOMContentLoaded', () => {
    // 1. Obtener datos del usuario y contenedor
    // Asegúrate de que 'cuenta' se guardó en el login (como vimos en el ejemplo anterior)
    const correoUsuario = sessionStorage.getItem('cuenta'); 
    const container = document.getElementById('pagos-container');

    // Función principal
    async function cargarPagosPendientes() {
        // Limpiamos contenedor por si acaso
        container.innerHTML = '';

        if (!correoUsuario) {
            container.innerHTML = '<p>No se ha encontrado la sesión del usuario.</p>';
            return;
        }

        try {
            // ---------------------------------------------------------
            // PASO 1: Obtener los perfiles (Alumnos) de la cuenta
            // ---------------------------------------------------------
            const resPerfiles = await fetch('./json.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ 
                    route: '/api/perfiles', 
                    correo: correoUsuario 
                })
            });

            if (!resPerfiles.ok) throw new Error('Error al conectar con perfiles');
            const dataPerfiles = await resPerfiles.json();

            // Validamos que haya perfiles y filtramos solo ALUMNOS
            if (dataPerfiles.status !== 'ok' || !dataPerfiles.perfiles) {
                throw new Error('No se pudieron cargar los perfiles.');
            }

            const alumnos = dataPerfiles.perfiles.filter(p => p.tipo === 'alumno');

            if (alumnos.length === 0) {
                container.innerHTML = '<p>No hay alumnos asociados a esta cuenta.</p>';
                document.dispatchEvent(new Event('pagosCargados'));
                return;
            }

            // ---------------------------------------------------------
            // PASO 2: Buscar pagos pendientes por cada alumno (Paralelo)
            // ---------------------------------------------------------
            const promesasDePagos = alumnos.map(async (alumno) => {
                try {
                    const resTurnos = await fetch('./json.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ 
                            route: 'turnosPagar', 
                            alumno_dni_nif: alumno.id // El ID del perfil es el DNI
                        })
                    });
                    
                    // Obtenemos primero el texto plano
const textoRespuesta = await resTurnos.text();
let jsonTurnos;

try {
    // Intentamos convertirlo a JSON
    jsonTurnos = JSON.parse(textoRespuesta);
} catch (e) {
    // Si falla, mostramos qué devolvió el servidor realmente
    console.error(`Error de servidor en alumno ${alumno.nombre}:`, textoRespuesta);
    return []; // Retornamos array vacío para que no rompa todo el Promise.all
}

                    if (jsonTurnos.status === 'ok' && jsonTurnos.turnos) {
                        // Mapeamos los datos para unificarlos con el nombre del alumno
                        // y devolver un objeto fácil de leer en el HTML
                        return jsonTurnos.turnos.map(turno => ({
                            id_Pago_Pendiente: turno.id_pago_pendiente, // Cambiado para que coincida con el PHP nuevo
                            Nombre_arte: turno.tipo_turno,
                            Nombre_completo: alumno.nombre,
                            Precio: turno.precio,
                            Sede: turno.sede
                        }));
                    }
                    return []; // Si no tiene pagos, devolvemos array vacío
                } catch (err) {
                    console.error(`Error obteniendo pagos de ${alumno.nombre}`, err);
                    return [];
                }
            });

            // Esperamos a que todas las peticiones terminen
            const resultadosArrays = await Promise.all(promesasDePagos);
            
            // "Aplanamos" el array de arrays en una sola lista simple
            const todosLosPagos = resultadosArrays.flat();

            // ---------------------------------------------------------
            // PASO 3: Renderizar los resultados
            // ---------------------------------------------------------
            
            if (todosLosPagos.length === 0) {
                container.innerHTML = '<p>No hay pagos pendientes en este momento.</p>';
                document.dispatchEvent(new Event('pagosCargados'));
                return;
            }

            todosLosPagos.forEach(pago => {
                // Tu PHP 'turnos-a-pagar' solo devuelve los NO pagados,
                // por lo tanto, siempre serán pendientes (no "En vigor").
                
                const pagoDiv = document.createElement('div');
                pagoDiv.classList.add('pago-pendiente');

                // Dataset para que tu lógica de "resumenPago.js" pueda leerlo
                pagoDiv.dataset.idPago = pago.id_Pago_Pendiente;

                pagoDiv.innerHTML = `
                    <div class="pago-info">
                        <span class="nombre-arte">${pago.Nombre_arte}</span>
                        <span class="separador">—</span> 
                        <span class="nombre-alumno">${pago.Nombre_completo}</span>
                    </div>
                    
                    <div class="precio-circulo">
                        <span>${pago.Precio}€</span>
                        <input 
                            type="checkbox" 
                            class="marcar-pago" 
                            data-id="${pago.id_Pago_Pendiente}"
                            data-precio="${pago.Precio}"
                            data-nombre-arte="${pago.Nombre_arte}"
                            data-nombre-alumno="${pago.Nombre_completo}"
                        >
                    </div>
                `;

                container.appendChild(pagoDiv);
            });

            // Notificamos que terminó la carga
            document.dispatchEvent(new Event('pagosCargados'));

        } catch (error) {
            console.error('Ha ocurrido un error general:', error);
            container.innerHTML = `<p>Error cargando datos: ${error.message}</p>`;
        }
    }

    // Iniciar el proceso
    cargarPagosPendientes();
});