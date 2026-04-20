// main.js (o dentro de tu script en la página principal)

// 1. Intentamos obtener el correo de la sesión
const correoUsuario = sessionStorage.getItem('cuenta');




    
/* =========================================
   2. OBTENER NOTIFICACIONES (Círculo Rojo)
   ========================================= */
if (correoUsuario) {
// 1. Primer Fetch: Obtener perfiles asociados a la cuenta
fetch('./json.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ 
        route: '/api/perfiles', 
        correo: correoUsuario 
    })
})
.then(res => res.json())
.then(data => {
    // Verificamos si la respuesta de perfiles es correcta
    if (data.status !== 'ok' || !data.perfiles) {
        throw new Error('No se pudieron obtener los perfiles');
    }

    // 2. Filtramos solo los que son alumnos (los profesores no pagan turnos en esta lógica)
    const alumnos = data.perfiles.filter(perfil => perfil.tipo === 'alumno');

    // Si no hay alumnos, terminamos simulando 0 notificaciones
    if (alumnos.length === 0) {
        return []; // Retorna array vacío a la siguiente promesa
    }

    // 3. Creamos un array de promesas (peticiones) por cada alumno
    const peticionesDePagos = alumnos.map(alumno => {
        return fetch('./json.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ 
                route: '/api/turnos-a-pagar', 
                alumno_dni_nif: alumno.id // 'id' viene del PHP de perfiles (es el DNI)
            })
        })
        .then(res => res.json())
        .then(jsonPagos => {
            // Devolvemos el array de turnos si existe, o array vacío si no
            return (jsonPagos.status === 'ok' && jsonPagos.turnos) ? jsonPagos.turnos : [];
        })
        .catch(err => {
            console.error(`Error buscando pagos para ${alumno.nombre}:`, err);
            return []; // Si falla uno, retornamos array vacío para no romper el resto
        });
    });

    // 4. Promise.all espera a que TODAS las peticiones de los alumnos terminen
    return Promise.all(peticionesDePagos);
})
.then(resultados => {
    // 'resultados' es un array de arrays (ej: [ [turno1, turno2], [], [turno3] ])
    
    // 5. Aplanamos y contamos el total de pagos pendientes
    // flat() une los subarrays en uno solo.
    const todosLosPagos = resultados.flat(); 
    const numNotificaciones = todosLosPagos.length;

    // 6. Actualizamos el UI (Tu código original adaptado)
    const badge = document.getElementById('notif-badge');
    
    if (badge) {
        if (numNotificaciones > 0) {
            badge.textContent = numNotificaciones;
            badge.style.display = 'flex';
        } else {
            badge.style.display = 'none';
        }
    }
})
.catch(error => {
    console.error('Error cargando notificaciones de pagos:', error);
    const badge = document.getElementById('notif-badge');
    if (badge) badge.style.display = 'none';
});
}