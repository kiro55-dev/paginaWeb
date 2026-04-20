document.addEventListener("DOMContentLoaded", function() {
    const selectGimnasio = document.getElementById("select-gimnasio");
    const form = document.querySelector("form"); 


    // 1. Cargar las sedes al iniciar
    fetch('./json.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ 
            route: '/api/filtros-sede', 
        })
    }) // Asegúrate de que la ruta sea correcta
        .then(response => response.json())
        .then(data => {
            if (data.status === "ok") {
                data.sedes.forEach(sede => {
                    const option = document.createElement("option");
                    option.value = sede.id_sede; // Usamos el ID de la sede
                    option.textContent = sede.nombre;
                    selectGimnasio.appendChild(option);
                });
            }
        })
        .catch(error => console.error("Error cargando sedes:", error));

       if (form) {
        form.addEventListener("submit", async function (e) {
            e.preventDefault();

            const formData = new FormData(form);
            const formValues = Object.fromEntries(formData.entries());

            const payload = {
                route: 'ingresarAlumno',
                data: {
                    ...formValues,
                    correo_cuenta_js: correoUsuario
                }
            };

            try {
                const response = await fetch('./json.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });

                const result = await response.json();

                if (result.status === "success") {
                    alert("¡Alumno inscrito con éxito!");
                    form.reset();
                    window.location.replace("../paginas/turno.html");
                } else {
                    alert("Error: " + (result.message || "Error desconocido"));
                }
            } catch (error) {
                console.error("Error en la solicitud:", error);
                alert("Hubo un error al conectar con el servidor.");
            }
        });
    } else {
        console.error("No se encontró el elemento <form> en el HTML.");
    }
});

