// Variable global para guardar los datos originales
let datosGlobales = [];
// Set para guardar los IDs de los cinturones seleccionados visualmente (antes de aplicar)
let seleccionadosTemp = new Set();
// Set para guardar los IDs de los filtros realmente aplicados
let filtrosAplicados = new Set();

document.addEventListener('DOMContentLoaded', () => {
    inicializarApp();
});

async function inicializarApp() {
    const contenedor = document.getElementById('contenedor-temario');
    const gridCinturones = document.getElementById('grid-cinturones');

    try {
        // 1. Obtener datos del PHP
        const response = await fetch('../api/temario.php');
        const data = await response.json();
        datosGlobales = data.datos || [];

        // 2. Renderizar contenido inicial (Muestra TODO al principio)
        renderizarTemario(datosGlobales);

        // 3. Generar opciones del filtro dinámicamente
        generarFiltrosVisuales();

        // 4. Configurar botones
        configurarBotones();

    } catch (error) {
        console.error('Error:', error);
        contenedor.innerHTML = '<p>Error al cargar datos.</p>';
        gridCinturones.innerHTML = '<p>Error de carga</p>';
    }
}

// --- LÓGICA DE VISUALIZACIÓN DEL TEMARIO ---
function renderizarTemario(listaDatos) {
    const contenedor = document.getElementById('contenedor-temario');
    contenedor.innerHTML = '';

    if (listaDatos.length === 0) {
        contenedor.innerHTML = '<p style="text-align:center;">No hay cinturones que coincidan con el filtro.</p>';
        return;
    }

    listaDatos.forEach((cinturon) => {
        // ... (Mismo código de generación de acordeón que tenías antes) ...
        const div = document.createElement('div');
        div.className = 'cinturon-wrapper';
        
        let htmlContenido = '';
        if(cinturon.contenidos && cinturon.contenidos.length > 0){
             htmlContenido = '<div class="content-list">';
             cinturon.contenidos.forEach((tema, i) => {
                let icon = tema.url.toLowerCase().endsWith('.pdf') ? '../imagenes/pdf.svg' : '../imagenes/enlace.svg';
                htmlContenido += `
                    <a href="${tema.url}" target="_blank" class="content-item">
                        <img src="${icon}" class="icon-type">
                        <span>Tema ${i+1}: Ver contenido</span>
                    </a>`;
             });
             htmlContenido += '</div>';
        } else {
            htmlContenido = '<div class="content-item"><span>Sin contenido</span></div>';
        }

        div.innerHTML = `
            <div class="accordion-header">
                <div class="header-left">
                    <img src="../imagenes/carpeta.svg" class="icon-folder">
                    <span>${cinturon.Titulo}</span>
                </div>
                <i class="fas fa-chevron-down icon-chevron"></i>
            </div>
            <div class="accordion-content">${htmlContenido}</div>
        `;
        
        contenedor.appendChild(div);

        // Evento acordeón
        const header = div.querySelector('.accordion-header');
        const content = div.querySelector('.accordion-content');
        const chevron = div.querySelector('.icon-chevron'); // Si usas fontawesome en JS
        
        header.addEventListener('click', () => {
            const isOpen = content.style.maxHeight;
            content.style.maxHeight = isOpen ? null : content.scrollHeight + "px";
            // Rotación simple con estilo inline o clase
            if(chevron) chevron.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';
        });
    });
}

// --- LÓGICA DE FILTROS ---

function generarFiltrosVisuales() {
    const grid = document.getElementById('grid-cinturones');
    grid.innerHTML = '';

    datosGlobales.forEach(cinturon => {
        const id = cinturon.id_Cinturon;
        const nombre = cinturon.nombre || cinturon.nombre_color; // Ajuste según tu JSON mixto
        
        // Crear elemento de opción
        const optionDiv = document.createElement('div');
        optionDiv.className = 'belt-option';
        optionDiv.dataset.id = id;
        optionDiv.dataset.name = nombre;

        // Determinar clase de color
        const claseColor = obtenerClaseColor(id);

        optionDiv.innerHTML = `
            <div class="belt-box ${claseColor}"></div>
            <span class="belt-name">${nombre}</span>
        `;

        // Evento click para seleccionar (SOLO VISUAL)
        optionDiv.addEventListener('click', () => {
            if (seleccionadosTemp.has(id)) {
                seleccionadosTemp.delete(id);
                optionDiv.classList.remove('selected');
            } else {
                seleccionadosTemp.add(id);
                optionDiv.classList.add('selected');
            }
        });

        grid.appendChild(optionDiv);
    });
}

function obtenerClaseColor(id) {
    // Mapeo basado en el orden usual de cinturones (ajusta los IDs si tu BD es diferente)
    const mapaColores = {
        1: 'bg-white',
        2: 'bg-white-yellow',
        3: 'bg-yellow',
        4: 'bg-yellow-green',
        5: 'bg-green',
        6: 'bg-green-blue',
        7: 'bg-blue',
        8: 'bg-blue-red',
        9: 'bg-red',
        10: 'bg-red-black',
        11: 'bg-black' // Por si acaso
    };
    return mapaColores[id] || 'bg-white';
}

function configurarBotones() {
    // 1. Marcar Todos
    document.getElementById('btn-marcar-todos').addEventListener('click', () => {
        const opciones = document.querySelectorAll('.belt-option');
        opciones.forEach(opt => {
            const id = parseInt(opt.dataset.id);
            seleccionadosTemp.add(id);
            opt.classList.add('selected');
        });
    });

    // 2. Restablecer (Limpia selección visual y filtros aplicados)
    document.getElementById('btn-restablecer').addEventListener('click', () => {
        seleccionadosTemp.clear();
        filtrosAplicados.clear();
        
        // Limpiar visual
        document.querySelectorAll('.belt-option').forEach(opt => opt.classList.remove('selected'));
        
        // Aplicar (mostrar todo)
        aplicarFiltrosReales();
    });

    // 3. Aplicar Filtro
    document.getElementById('btn-aplicar').addEventListener('click', () => {
        // Copiar los seleccionados temporales a los aplicados
        filtrosAplicados = new Set(seleccionadosTemp);
        aplicarFiltrosReales();
    });
}

function aplicarFiltrosReales() {
    // Si no hay filtros, mostramos todo
    let datosFiltrados = datosGlobales;

    if (filtrosAplicados.size > 0) {
        datosFiltrados = datosGlobales.filter(item => filtrosAplicados.has(item.id_Cinturon));
    }

    renderizarTemario(datosFiltrados);
    renderizarTags();
}

function renderizarTags() {
    const container = document.getElementById('active-tags-container');
    container.innerHTML = '';

    if (filtrosAplicados.size === 0) return;

    filtrosAplicados.forEach(id => {
        // Buscar nombre en los datos globales
        const cinturon = datosGlobales.find(d => d.id_Cinturon === id);
        if (!cinturon) return;

        const nombre = cinturon.nombre || cinturon.nombre_color;

        const tag = document.createElement('div');
        tag.className = 'filter-tag';
        tag.innerHTML = `
            ${nombre} 
            <span class="tag-close"><i class="fas fa-times"></i></span>
        `;
        
        // Click en la X para eliminar filtro
        tag.querySelector('.tag-close').addEventListener('click', () => {
            // 1. Quitar del Set de aplicados
            filtrosAplicados.delete(id);
            // 2. Quitar del Set temporal y actualizar UI del cuadro visual
            seleccionadosTemp.delete(id);
            const optVisual = document.querySelector(`.belt-option[data-id="${id}"]`);
            if(optVisual) optVisual.classList.remove('selected');

            // 3. Re-aplicar filtros
            aplicarFiltrosReales();
        });

        container.appendChild(tag);
    });
}