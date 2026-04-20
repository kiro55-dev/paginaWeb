// Obtener el modal
const modal = document.getElementById('miModal');

// Obtener el botón/enlace que abre el modal (si lo tienes en otra parte, ajusta el ID)
// Por ejemplo, si tienes un botón "Eliminar Cuenta" en la página principal:
const botonAbrirModalEliminar = document.getElementById('abrirModalEliminar'); 

// Obtener los botones dentro del modal
const cancelarBtn = document.getElementById('cancelarBtn');
const eliminarBtn = document.getElementById('eliminarBtn');

// 1. Cuando el usuario hace clic en el botón de apertura (si existe), muestra el modal
if (botonAbrirModalEliminar) {
    botonAbrirModalEliminar.onclick = function() {
        modal.style.display = "flex";
    }
}

// 2. Cuando el usuario hace clic en "Cancelar", oculta el modal
cancelarBtn.onclick = function() {
    modal.style.display = "none";
}

// 3. Cuando el usuario hace clic en "Eliminar la cuenta"
// ... (resto del código igual)

// 3. Cuando el usuario hace clic en "Eliminar la cuenta"
eliminarBtn.onclick = function() {
    // Enviar petición al PHP
    fetch('./json.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ 
                route: 'eliminarCuenta', 
                correo: correoUsuario 
            })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert("Tu cuenta ha sido eliminada permanentemente.");
            window.location.href = "../paginas/cerrarSesion.html"; // Redirigir a la página de inicio
        } else {
            alert("Error al eliminar la cuenta: " + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert("Hubo un error en la comunicación con el servidor.");
    });

    modal.style.display = "none";
}

// ... (resto del código igual)

// 4. Cuando el usuario hace clic fuera del modal, también lo cierra
window.onclick = function(event) {
    if (event.target == modal) {
        modal.style.display = "none";
    }
}