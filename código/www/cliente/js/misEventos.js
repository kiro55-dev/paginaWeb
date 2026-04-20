document.addEventListener('DOMContentLoaded', () => {
    cargarEventos();
});

async function cargarEventos() {
    const contenedor = document.getElementById('eventos-alumno');
    const urlApi = '../api/misEventos.php';

    try {
        // 1. Hacemos la petición al servidor (simulado)
        const respuesta = await fetch(urlApi);

        // Verificamos si la respuesta es correcta
        if (!respuesta.ok) {
            throw new Error('Error al cargar los datos');
        }

        // 2. Convertimos la respuesta a JSON
        const data = await respuesta.json();
        const eventos = data.datos; // Accedemos al array dentro de "datos"

        // Limpiamos el contenedor por si tuviera contenido previo (loading, etc)
        contenedor.innerHTML = '';

        // 3. Verificamos si hay eventos
        if (eventos.length === 0) {
            contenedor.innerHTML = '<p class="evento-item">No tienes eventos próximos.</p>';
            return;
        }

        // 4. Recorremos los eventos y creamos el HTML
        eventos.forEach(evento => {
            // Creamos un div para cada fila de evento para mantener el orden
            const filaEvento = document.createElement('div');
            filaEvento.classList.add('evento-item'); // Clase para dar estilo luego si quieres
            


            // a) La Imagen
            const imagen = document.createElement('img');
            imagen.src = '../imagenes/reloj.svg';
            imagen.alt = 'Icono reloj';
            // Ajustamos tamaño por si acaso la imagen es muy grande
            imagen.style.width = '20px'; 
            imagen.style.height = '20px';

            // b) El Texto (Titulo: Fecha)
            const texto = document.createElement('span');
            // Opcional: Formatear la fecha para que se vea dd/mm/yyyy
            const fechaFormateada = formatearFecha(evento.Fecha); 
            texto.textContent = `${evento.Titulo}: ${fechaFormateada}`;

            // c) Insertamos imagen y texto en la fila
            filaEvento.appendChild(imagen);
            filaEvento.appendChild(texto);

            // d) Insertamos la fila en el contenedor principal
            contenedor.appendChild(filaEvento);
        });

    } catch (error) {
        console.error('Hubo un error:', error);
        contenedor.innerHTML = '<p>Error al cargar los eventos.</p>';
    }
}

// Función auxiliar para cambiar "2025-03-15" a "15/03/2025"
function formatearFecha(fechaString) {
    if (!fechaString) return '';
    const [year, month, day] = fechaString.split('-');
    return `${day}/${month}/${year}`;
}