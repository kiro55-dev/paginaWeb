document.addEventListener('DOMContentLoaded', () => {
    // 1. Inicializamos estilos y estructura de modales
    iniciarSistemaModales();
    // 2. Cargamos los eventos
    cargarEventosProximos();
});

// --- LÓGICA DE EVENTOS (Tu código original con pequeña modificación en el botón) ---
async function cargarEventosProximos() {
    const contenedor = document.getElementById('eventosProximos');
    const urlApi = '../api/eventos.php'; 

    try {
        const respuesta = await fetch(urlApi);
        if (!respuesta.ok) throw new Error('Error al conectar con la API');
        
        const data = await respuesta.json();
        const eventos = data.datos;

        contenedor.innerHTML = '';

        if (!eventos || eventos.length === 0) {
            contenedor.innerHTML = '<p class="mensaje-vacio">No hay eventos próximos.</p>';
            return;
        }

        eventos.forEach((evento) => {
            const tarjeta = document.createElement('div');
            tarjeta.classList.add('evento-card');

            const colIzquierda = document.createElement('div');
            colIzquierda.classList.add('evento-info');

            const titulo = document.createElement('h3');
            titulo.classList.add('evento-titulo');
            titulo.textContent = evento.Titulo;

            const descripcion = document.createElement('p');
            descripcion.classList.add('evento-descripcion');
            descripcion.textContent = evento.Descripcion;

            const listaDatos = document.createElement('div');
            listaDatos.classList.add('evento-datos');

            const crearLineaDato = (etiqueta, valor) => {
                const div = document.createElement('div');
                div.classList.add('dato-fila');
                div.innerHTML = `<span class="dato-label">${etiqueta}:</span> ${valor}`;
                return div;
            };

            listaDatos.appendChild(crearLineaDato('Lugar', evento.Lugar_celebracion));
            listaDatos.appendChild(crearLineaDato('Fecha del evento', formatearFecha(evento.Fecha)));
            listaDatos.appendChild(crearLineaDato('Fecha límite', formatearFecha(evento.Fecha_inscripcion)));
            listaDatos.appendChild(crearLineaDato('Edad permitida', `${evento.Edad_min} - ${evento.Edad_max} años`));

            colIzquierda.appendChild(titulo);
            colIzquierda.appendChild(descripcion);
            colIzquierda.appendChild(listaDatos);

            const colDerecha = document.createElement('div');
            colDerecha.classList.add('evento-media');

            const imagen = document.createElement('img');
            imagen.classList.add('evento-imagen');
            imagen.src = evento.imagen;
            imagen.alt = `Imagen del evento ${evento.Titulo}`;

            const boton = document.createElement('button');
            boton.textContent = 'Inscríbete';
            boton.classList.add('cta-button'); 
            
            // --- MODIFICACIÓN AQUÍ ---
            boton.onclick = () => {
                // Llamamos a la función que abre el popup de alumnos
                abrirPopupSeleccionAlumnos(evento.id, evento.Titulo);
            };
            // -------------------------

            colDerecha.appendChild(imagen);
            colDerecha.appendChild(boton);

            tarjeta.appendChild(colIzquierda);
            tarjeta.appendChild(colDerecha);

            contenedor.appendChild(tarjeta);
        });

    } catch (error) {
        console.error(error);
        contenedor.innerHTML = '<p class="mensaje-error">Hubo un error cargando la información.</p>';
    }
}

function formatearFecha(fechaString) {
    if (!fechaString) return 'Por determinar';
    const fecha = new Date(fechaString);
    return fecha.toLocaleDateString('es-ES', { day: '2-digit', month: '2-digit', year: 'numeric' });
}

// =========================================================
// --- LÓGICA DE POPUPS E INSCRIPCIÓN (NUEVO CÓDIGO) ---
// =========================================================

// 1. Función para obtener usuarios y mostrar el popup de elección
async function abrirPopupSeleccionAlumnos(idEvento, tituloEvento) {
    const modalContent = document.getElementById('modal-content-dinamico');
    const modal = document.getElementById('modal-overlay');
    
    // Mostrar cargando
    modal.style.display = 'flex';
    modalContent.innerHTML = '<p>Cargando alumnos...</p>';

    try {
        // Pedimos los alumnos
        const respuesta = await fetch('../api/user.php');
        if (!respuesta.ok) throw new Error('Error al cargar usuarios');
        const data = await respuesta.json();
        const alumnos = data.datos;

        // Construimos el HTML del listado
        let html = `<h3>Inscribirse a: ${tituloEvento}</h3>`;
        html += `<p>Selecciona el alumno que deseas inscribir:</p>`;
        html += `<div class="lista-alumnos-popup">`;

        alumnos.forEach(alumno => {
            // Creamos un item clickable por cada alumno
            // Pasamos los datos como atributos data o directamente en el onclick
            html += `
                <div class="alumno-item" onclick="procesarInscripcion(${idEvento}, ${alumno.id}, '${alumno.Nombre} ${alumno.Apellidos}')">
                    <div class="alumno-avatar">
                        ${alumno.Imagen ? `<img src="${alumno.Imagen}" alt="${alumno.Nombre}">` : '<div class="avatar-placeholder">' + alumno.Nombre.charAt(0) + '</div>'}
                    </div>
                    <div class="alumno-info">
                        <strong>${alumno.Nombre} ${alumno.Apellidos}</strong>
                    </div>
                </div>
            `;
        });
        html += `</div>`;
        html += `<button class="btn-cerrar-modal" onclick="cerrarModal()">Cancelar</button>`;

        modalContent.innerHTML = html;

    } catch (error) {
        console.error(error);
        modalContent.innerHTML = `<p class="error">Error cargando alumnos.</p><button onclick="cerrarModal()">Cerrar</button>`;
    }
}

// 2. Función que envía la inscripción a la API
async function procesarInscripcion(idEvento, idAlumno, nombreCompletoAlumno) {
    const modalContent = document.getElementById('modal-content-dinamico');
    
    // Mostramos estado de "Enviando..."
    modalContent.innerHTML = '<p>Procesando inscripción...</p>';

    try {
        const respuesta = await fetch('../api/inscribirse.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            // Enviamos ID Evento y ID Alumno
            body: JSON.stringify({
                id_evento: idEvento,
                id_alumno: idAlumno
            })
        });

        // Asumimos que si la respuesta es OK, se inscribió. 
        // Si tu API devuelve JSON, podrías hacer: const result = await respuesta.json();
        
        if (respuesta.ok) {
            // --- ÉXITO: MOSTRAR SEGUNDO POPUP ---
            mostrarExitoInscripcion(nombreCompletoAlumno);
        } else {
            throw new Error('Error en la inscripción');
        }

    } catch (error) {
        console.error(error);
        modalContent.innerHTML = `
            <p class="error">Hubo un error al intentar inscribirse.</p>
            <button class="btn-cerrar-modal" onclick="cerrarModal()">Cerrar</button>
        `;
    }
}

// 3. Popup de éxito
function mostrarExitoInscripcion(nombreAlumno) {
    const modalContent = document.getElementById('modal-content-dinamico');
    
    modalContent.innerHTML = `
        <div class="mensaje-exito">
            <div style="font-size: 3rem; color: #4CAF50;">&#10003;</div>
            <h3>¡Inscripción realizada!</h3>
            <p>El alumno <strong>${nombreAlumno}</strong> se ha inscrito al evento correctamente.</p>
            <button class="cta-button" onclick="cerrarModal()">Entendido</button>
        </div>
    `;
}

// 4. Utilidades del Modal
function cerrarModal() {
    document.getElementById('modal-overlay').style.display = 'none';
}

// 5. Inyección de HTML y CSS necesarios para los popups
function iniciarSistemaModales() {
    // Si ya existe, no hacemos nada
    if (document.getElementById('modal-overlay')) return;

    // Crear CSS
    const estilo = document.createElement('style');
    estilo.innerHTML = `
        /* Fondo oscuro */
        #modal-overlay {
            display: none; /* Oculto por defecto */
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            z-index: 10000;
            justify-content: center;
            align-items: center;
        }
        /* Caja blanca del popup */
        .modal-box {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            width: 90%;
            max-width: 400px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            position: relative;
        }
        /* Lista de alumnos */
        .lista-alumnos-popup {
            margin: 20px 0;
            text-align: left;
            max-height: 300px;
            overflow-y: auto;
            border: 1px solid #eee;
            border-radius: 8px;
        }
        .alumno-item {
            display: flex;
            align-items: center;
            padding: 10px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            transition: background 0.2s;
        }
        .alumno-item:hover {
            background-color: #f5f5f5;
        }
        .alumno-item:last-child {
            border-bottom: none;
        }
        .alumno-avatar img, .avatar-placeholder {
            width: 40px; height: 40px;
            border-radius: 50%;
            margin-right: 15px;
            object-fit: cover;
        }
        .avatar-placeholder {
            background: #ddd;
            display: flex; align-items: center; justify-content: center;
            font-weight: bold; color: #555;
        }
        .btn-cerrar-modal {
            background: transparent;
            border: 1px solid #ccc;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }
        .btn-cerrar-modal:hover {
            background: #eee;
        }
        .error { color: red; }
    `;
    document.head.appendChild(estilo);

    // Crear HTML del Modal
    const modalDiv = document.createElement('div');
    modalDiv.id = 'modal-overlay';
    modalDiv.innerHTML = `
        <div class="modal-box">
            <div id="modal-content-dinamico">
                <!-- Aquí se inyecta el contenido JS -->
            </div>
        </div>
    `;
    
    // Cerrar si se pulsa fuera de la caja blanca
    modalDiv.addEventListener('click', (e) => {
        if (e.target.id === 'modal-overlay') cerrarModal();
    });

    document.body.appendChild(modalDiv);
}