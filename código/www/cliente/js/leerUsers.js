const main = document.querySelector('main');

// Activamos el grid CSS
main.classList.add('principal');

// IMPORTANTE: Correo del usuario (sin contraseña, como pediste)
//CAMBIAR A CORREO DE SESION




// DEFINICIÓN DEL ROUTER CENTRAL
// Asegúrate de que este archivo es el que contiene el switch($ruta)
const apiEndpoint = `./json.php`; 

// 1. PRIMERA PETICIÓN: Obtener Perfiles
// Enviamos la ruta 'perfiles' dentro del JSON
fetch(apiEndpoint, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ 
        route: '/api/perfiles', 
        correo: correoUsuario 
    })
})
.then(res => res.text()) // <--- CAMBIO 1: Pedimos texto, no JSON directo
.then(textoRecibido => {
    console.log("RESPUESTA DEL SERVIDOR:", textoRecibido); // <--- CAMBIO 2: Veremos el error en la consola
    
    // Intentamos convertirlo a JSON manualmente para que el resto del script funcione si no hay error
    try {
        return JSON.parse(textoRecibido);
    } catch (e) {
        throw new Error("El servidor no devolvió JSON válido. Mira el log de arriba.");
    }
})
.then(json => {
    // Verificamos si la respuesta tiene la propiedad 'perfiles'
    // A veces la API devuelve array directo o {perfiles: [...]}, ajusta según tu PHP
    const listaPerfiles = json.perfiles || json; 
    
    // Filtramos solo los que son tipo 'alumno'
    const alumnos = Array.isArray(listaPerfiles) ? listaPerfiles.filter(p => p.tipo === 'alumno') : [];

    if (!alumnos || alumnos.length === 0) {
        main.textContent = 'No hay alumnos asociados a esta cuenta.';
        return;
    }

    // 2. BUCLE: Crear tarjeta para cada alumno
    alumnos.forEach(alumno => {
        
        // --- TARJETA PRINCIPAL ---
        const card = document.createElement('div');
        card.className = 'tarjeta';

        // --- CABECERA ---
        const header = document.createElement('div');
        header.className = 'alumno';
        
        // Imagen perfil
        const imgContainer = document.createElement('a');
        // Asumimos que alumno.id es el DNI
        imgContainer.href = `../paginas/perfilAlumno.html?DNI/NIF=${alumno.id}`; 
        const img = document.createElement('img');
        
        img.src = alumno.foto ? alumno.foto : '../imagenes/alumno.svg';
        img.onerror = () => { img.src = '../imagenes/alumno.svg'; };

        imgContainer.appendChild(img);
        header.appendChild(imgContainer);

        // Nombre
        const nombre = document.createElement('h2');
        nombre.textContent = alumno.nombre; 
        nombre.className = 'Nombre_alumno';
        header.appendChild(nombre);

        card.appendChild(header);

        // --- CONTENIDO (Turnos) ---
        const content = document.createElement('div');
        content.className = 'contenedor';
        content.innerHTML = '<div style="padding:10px; color:gray;">Cargando turnos...</div>';
        card.appendChild(content);

        // --- BOTÓN PLUS (+) ---
        const plusContainer = document.createElement('a');
        plusContainer.href = `../paginas/nuevoTurno.html?DNI/NIF=${alumno.id}`;
        plusContainer.className = 'boton-plus-container'; 
        
        const plus = document.createElement('img');
        plus.src = '../imagenes/boton.svg';
        plus.className = 'boton_foto'; 
        
        plusContainer.appendChild(plus);
        card.appendChild(plusContainer);

        main.appendChild(card);

        // 3. SEGUNDA PETICIÓN: Obtener Turnos Específicos
        // Enviamos la ruta 'turnos-alumno' dentro del JSON
        fetch(apiEndpoint, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ 
                route: '/api/turnos-alumno', // <--- Clave para tu switch PHP
                alumno_dni_nif: alumno.id 
            }) 
        })
        .then(res => res.json())
        .then(jsonTurnos => {
            content.innerHTML = ''; // Limpiar "Cargando..."
            
            const turnos = jsonTurnos.turnos || jsonTurnos; // Ajuste por si devuelve array directo

            if (turnos && turnos.length > 0) {
                turnos.forEach((turno, index) => {
                    const turnoDiv = document.createElement('a');
                    turnoDiv.href = `../paginas/detalleTurno.html?id=${turno.id_turno}`;
                    turnoDiv.className = 'turno'; 

                    // Etiqueta Amarilla
                    const nombreTurno = document.createElement('div');
                    nombreTurno.textContent = `Turno de ${turno.tipo_arte_marcial}`;
                    nombreTurno.className = 'Recuadro';
                    turnoDiv.appendChild(nombreTurno);

                    // Hora y Detalles
                    const edadHora = document.createElement('div');
                    const hora_comienzo = turno.hora_comienzo ? turno.hora_comienzo.substring(0, 5) : '00:00';
                    const hora_fin = turno.hora_fin ? turno.hora_fin.substring(0, 5) : '00:00';
                    
                    edadHora.innerHTML = `
                        Sede: ${turno.sede}<br>
                        Hora de ${hora_comienzo} a ${hora_fin}
                    `;
                    edadHora.className = 'texto_turno';
                    turnoDiv.appendChild(edadHora);

                    content.appendChild(turnoDiv);

                    // Separador visual
                    if (index < turnos.length - 1) {
                        const separator = document.createElement('hr');
                        separator.className = 'separador';                
                        content.appendChild(separator);
                    }
                });
            } else {
                content.innerHTML = '<div style="padding:10px; text-align:center;">Sin turnos activos</div>';
            }
        })
        .catch(err => {
            console.error('Error cargando turnos:', err);
            content.innerHTML = '<div style="padding:10px; color:red;">Error al cargar datos</div>';
        });

    });
})
.catch(err => {
    console.error(err);
    main.textContent = 'Error al conectar con el servidor.';
});