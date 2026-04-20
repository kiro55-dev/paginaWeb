// 1. Referencia al contenedor
const tarjetasContainer = document.querySelector('#alumnojs');


fetch('./json.php', { // Asegúrate de que la ruta sea la correcta al nuevo archivo PHP
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ 
        route: '/api/perfiles', 
        correo: correoUsuario 
    })
})
.then(res => {
    if (!res.ok) throw new Error('Error al cargar los datos: ' + res.status);
    return res.json();
})
.then(json => {
    // El nuevo PHP devuelve "perfiles" en lugar de "datos"
    const perfiles = json.perfiles;
    
    // Limpiar el contenedor antes de añadir (por si acaso)
    tarjetasContainer.innerHTML = '';

    if (!perfiles || perfiles.length === 0) {
        tarjetasContainer.textContent = 'No hay perfiles para mostrar.';
        return;
    }

    perfiles.forEach(perfil => {
        // Contenedor principal de la tarjeta
        const card = document.createElement('div');
        card.className = 'tarjeta';

        // Contenedor de la cabecera
        const header = document.createElement('div');
        header.className = 'alumno';
        
        // Imagen de perfil
        // Decidimos la ruta del enlace según si es alumno o profesor
        const urlDestino = `../paginas/perfilAlumno.html?DNI/NIF=${perfil.id}`;

        const imgContainer = document.createElement('a');
        imgContainer.href = urlDestino;

        const img = document.createElement('img');
        // Usamos perfil.foto (que es la URL de la base de datos)
        if (perfil.foto) {
            img.src = perfil.foto;
        } else {
            // Imagen por defecto según el tipo
            img.src = perfil.tipo === 'alumno' ? '../imagenes/alumno.svg' : '../imagenes/profesor.svg';
        }
        
        imgContainer.appendChild(img);
        header.appendChild(imgContainer);

        // Nombre (en el nuevo PHP ya viene unido nombre y apellidos)
        const nombre = document.createElement('h2');
        nombre.textContent = perfil.nombre;
        nombre.className = 'Nombre_alumno';
        header.appendChild(nombre);

        // Opcional: Mostrar una etiqueta de "Profesor" si lo es
        if (perfil.tipo === 'profesor') {
            const etiqueta = document.createElement('span');
            etiqueta.textContent = 'Profesor';
            etiqueta.style.fontSize = '0.8em';
            header.appendChild(etiqueta);
        }

        card.appendChild(header);
        tarjetasContainer.appendChild(card);
    });
})
.catch(err => {
    console.error(err);
    tarjetasContainer.textContent = 'Error al cargar los perfiles.';
});