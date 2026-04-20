document.addEventListener('DOMContentLoaded', () => {
    const contenedor = document.getElementById('contenedorRanking');
    const inputBusqueda = document.getElementById('inputBusqueda');
    const btnDescargar = document.getElementById('descargar');
    
    // Elementos nuevos para filtros
    const btnAbrirFiltros = document.getElementById('btnAbrirFiltros');
    const modalFiltros = document.getElementById('modalFiltros');
    const btnAplicar = document.getElementById('btnAplicar');
    const btnCancelar = document.getElementById('btnCancelar');
    const contenedorTags = document.getElementById('contenedorTags');
    
    // Inputs del modal
    const selectGenero = document.getElementById('selectGenero');
    const inputEdadMin = document.getElementById('inputEdadMin');
    const inputEdadMax = document.getElementById('inputEdadMax');

    let todosLosAlumnos = [];
    
    // ESTADO DE LOS FILTROS
    let filtrosActivos = {
        texto: '',
        genero: '', // 'M', 'F' o ''
        edadMin: '',
        edadMax: ''
    };

    // 1. Cargar datos
    fetch('../api/ranking.php')
        .then(response => response.json())
        .then(data => {
            todosLosAlumnos = data.datos ? data.datos : data;
            if (Array.isArray(todosLosAlumnos)) {
                aplicarFiltrosGlobales(); // Renderiza inicial
            }
        })
        .catch(error => console.error('Error:', error));

    // --- LÓGICA DE FILTRADO CENTRALIZADA ---
    function aplicarFiltrosGlobales() {
        let resultado = todosLosAlumnos;

        // 1. Filtro Texto
        if (filtrosActivos.texto) {
            const termino = filtrosActivos.texto.toLowerCase();
            resultado = resultado.filter(a => a.Nombre.toLowerCase().includes(termino));
        }

        // 2. Filtro Género
        if (filtrosActivos.genero) {
            resultado = resultado.filter(a => a.sexo === filtrosActivos.genero);
        }

        // 3. Filtro Edad Mínima
        if (filtrosActivos.edadMin) {
            resultado = resultado.filter(a => a.edad >= parseInt(filtrosActivos.edadMin));
        }

        // 4. Filtro Edad Máxima
        if (filtrosActivos.edadMax) {
            resultado = resultado.filter(a => a.edad <= parseInt(filtrosActivos.edadMax));
        }

        renderizarRanking(resultado);
        renderizarTags(); // Actualizar visualmente los tags
    }

    // --- RENDERIZADO DE TAGS ---
    function renderizarTags() {
        contenedorTags.innerHTML = '';

        // Tag Género
        if (filtrosActivos.genero) {
            const texto = filtrosActivos.genero === 'M' ? 'Masculino' : 'Femenino';
            crearTag(`Género: ${texto}`, () => {
                filtrosActivos.genero = '';
                selectGenero.value = '';
                aplicarFiltrosGlobales();
            });
        }

        // Tag Edad
        if (filtrosActivos.edadMin || filtrosActivos.edadMax) {
            let texto = 'Edad: ';
            if (filtrosActivos.edadMin && filtrosActivos.edadMax) texto += `${filtrosActivos.edadMin} - ${filtrosActivos.edadMax}`;
            else if (filtrosActivos.edadMin) texto += `> ${filtrosActivos.edadMin}`;
            else if (filtrosActivos.edadMax) texto += `< ${filtrosActivos.edadMax}`;

            crearTag(texto, () => {
                filtrosActivos.edadMin = '';
                filtrosActivos.edadMax = '';
                inputEdadMin.value = '';
                inputEdadMax.value = '';
                aplicarFiltrosGlobales();
            });
        }
    }

    function crearTag(texto, onRemove) {
        const div = document.createElement('div');
        div.classList.add('tag');
        div.innerHTML = `
            <span>${texto}</span>
            <span class="tag-cerrar">&times;</span>
        `;
        div.querySelector('.tag-cerrar').addEventListener('click', onRemove);
        contenedorTags.appendChild(div);
    }

    // --- EVENTOS DEL BUSCADOR ---
    inputBusqueda.addEventListener('input', (e) => {
        filtrosActivos.texto = e.target.value;
        aplicarFiltrosGlobales();
    });

    // --- EVENTOS DEL MODAL ---
    btnAbrirFiltros.addEventListener('click', () => {
        modalFiltros.classList.remove('hidden');
    });

    btnCancelar.addEventListener('click', () => {
        modalFiltros.classList.add('hidden');
    });

    // Cerrar si haces click fuera del cuadro blanco
    modalFiltros.addEventListener('click', (e) => {
        if (e.target === modalFiltros) modalFiltros.classList.add('hidden');
    });

    btnAplicar.addEventListener('click', () => {
        filtrosActivos.genero = selectGenero.value;
        filtrosActivos.edadMin = inputEdadMin.value;
        filtrosActivos.edadMax = inputEdadMax.value;
        
        aplicarFiltrosGlobales();
        modalFiltros.classList.add('hidden');
    });


    // --- FUNCIÓN RENDERIZAR RANKING (Tu función original con un pequeño fix) ---
    function renderizarRanking(alumnos) {
        contenedor.innerHTML = '';
        if (alumnos.length === 0) {
            contenedor.innerHTML = '<p style="padding:10px; text-align:center;">No se encontraron resultados.</p>';
            return;
        }

        alumnos.forEach((alumno, index) => {
            const divRanking = document.createElement('div');
            divRanking.classList.add('ranking');

            // IZQUIERDA
            const divIzquierda = document.createElement('div');
            divIzquierda.classList.add('ranking-izquierda');

            const spanPuesto = document.createElement('span');
            spanPuesto.classList.add('puesto-alumno');
            spanPuesto.textContent = index + 1;

            const imgPerfil = document.createElement('img');
            imgPerfil.classList.add('img-perfil');
            imgPerfil.src = (alumno.Imagen && alumno.Imagen.trim() !== "") ? alumno.Imagen : '../imagenes/login.svg';

            const spanNombre = document.createElement('span');
            spanNombre.classList.add('nombre-alumno');
            spanNombre.textContent = alumno.Nombre;

            let imgMedalla = null;
            if (index === 0) imgMedalla = crearImagenMedalla('../imagenes/ranking/oro.svg', 'Oro');
            else if (index === 1) imgMedalla = crearImagenMedalla('../imagenes/ranking/plata.svg', 'Plata');
            else if (index === 2) imgMedalla = crearImagenMedalla('../imagenes/ranking/bronce.svg', 'Bronce');

            divIzquierda.appendChild(spanPuesto);
            divIzquierda.appendChild(imgPerfil);
            divIzquierda.appendChild(spanNombre);
            if (imgMedalla) divIzquierda.appendChild(imgMedalla);

            // DERECHA
            const divDerecha = document.createElement('div');
            divDerecha.classList.add('ranking-derecha');

            const spanPuntos = document.createElement('span');
            spanPuntos.classList.add('puntos-alumno');
            spanPuntos.textContent = `${alumno.Puntos} pts`; // Abrevié puntos para espacio

            const imgTendencia = document.createElement('img');
            imgTendencia.classList.add('img-tendencia');
            const tend = alumno.Tendencia ? alumno.Tendencia.toLowerCase() : 'neutral';
            
            if (tend === 'up') imgTendencia.src = '../imagenes/ranking/up.svg';
            else if (tend === 'down') imgTendencia.src = '../imagenes/ranking/down.svg';
            else imgTendencia.src = '../imagenes/ranking/neutral.svg';

            divDerecha.appendChild(spanPuntos);
            divDerecha.appendChild(imgTendencia);

            divRanking.appendChild(divIzquierda);
            divRanking.appendChild(divDerecha);
            contenedor.appendChild(divRanking);
        });
    }

    function crearImagenMedalla(ruta, alt) {
        const img = document.createElement('img');
        img.src = ruta;
        img.alt = alt;
        img.classList.add('img-medalla');
        return img;
    }

    // --- DESCARGAR PDF (Usa los datos filtrados actuales) ---
    btnDescargar.addEventListener('click', () => {
        const { jsPDF } = window.jspdf;
        if (!jsPDF) return alert("Librería jsPDF no cargada");
        const doc = new jsPDF();
        
        doc.setFontSize(16);
        doc.setTextColor(25, 118, 210);
        doc.text("Ranking de Alumnos", 14, 20);
        
        doc.setFontSize(10);
        doc.setTextColor(100);
        doc.text(`Fecha: ${new Date().toLocaleDateString()}`, 14, 26);

        // AQUÍ EL CAMBIO IMPORTANTE: Usamos los datos filtrados actuales
        // Para acceder a los datos filtrados, podemos volver a ejecutar la lógica o guardar una variable global
        // Lo más fácil aquí es re-filtrar rápidamente:
        let datosAImprimir = todosLosAlumnos;
        
        // Replicamos la lógica de filtros para el PDF
        if (filtrosActivos.texto) datosAImprimir = datosAImprimir.filter(a => a.Nombre.toLowerCase().includes(filtrosActivos.texto.toLowerCase()));
        if (filtrosActivos.genero) datosAImprimir = datosAImprimir.filter(a => a.sexo === filtrosActivos.genero);
        if (filtrosActivos.edadMin) datosAImprimir = datosAImprimir.filter(a => a.edad >= parseInt(filtrosActivos.edadMin));
        if (filtrosActivos.edadMax) datosAImprimir = datosAImprimir.filter(a => a.edad <= parseInt(filtrosActivos.edadMax));

        const columnas = ["Puesto", "Nombre", "Edad", "Sexo", "Puntos"];
        const filas = datosAImprimir.map((alumno, index) => {
            return [
                index + 1,
                alumno.Nombre,
                alumno.edad,
                alumno.sexo,
                alumno.Puntos
            ];
        });

        doc.autoTable({
            startY: 32,
            head: [columnas],
            body: filas,
            theme: 'grid',
            headStyles: { fillColor: [25, 118, 210] },
            columnStyles: {
                0: { halign: 'center', fontStyle: 'bold', cellWidth: 20 },
                4: { halign: 'right' }
            }
        });

        doc.save('ranking_filtrado.pdf');
    });
});