document.addEventListener('DOMContentLoaded', function() {
    // 1. Obtener la referencia al formulario
    const formulario = document.querySelector('form');
    // Usaremos una bandera para saber si el formulario está en edición y sin guardar
    let cambiosSinGuardar = false;

    // 2. Establecer 'cambiosSinGuardar' a true en cuanto el usuario interactúe con cualquier campo
    formulario.addEventListener('input', function() {
        if (!cambiosSinGuardar) {
            cambiosSinGuardar = true;
            console.log("Detectados cambios no guardados.");
        }
    });

    // 3. Establecer 'cambiosSinGuardar' a false cuando se envía el formulario (¡datos guardados!)
    formulario.addEventListener('submit', function() {
        cambiosSinGuardar = false;
        console.log("Formulario enviado. Cambios guardados.");
    });

    // 4. Implementar el aviso antes de que el usuario cierre o navegue fuera
    window.addEventListener('beforeunload', function (e) {
        if (cambiosSinGuardar) {
            // Cancelar el evento para activar el cuadro de diálogo nativo
            e.preventDefault();
            
            // Históricamente, se usaba la línea 'e.returnValue = "Mensaje";' para mostrar un mensaje
            // Hoy en día, la mayoría de los navegadores (Chrome, Firefox, Safari) no usan este
            // mensaje personalizado por razones de seguridad/UX, y simplemente muestran un
            // mensaje genérico como "¿Deseas recargar/abandonar este sitio?".
            e.returnValue = ''; // Debe ser establecido, aunque el valor no se muestre
            
            // Retornar la cadena (también necesario para algunos navegadores antiguos)
            return '';
        }
    });
});

