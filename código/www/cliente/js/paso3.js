// Botón final del PASO 3
document.getElementById('btn-pagar-final').addEventListener('click', function() {
    
    // 1. Llamamos a la función de Redsys para obtener el token
    // (Esto coge los datos que siguen vivos en los inputs del Paso 2)
    getInSiteForm(
        "payment-form", // ID del form
        function(eventType, result) { // Callback de respuesta
            if (eventType == "tokenizedCard") {
                // ¡ÉXITO!
                var token = result; 
                // Aquí envías este 'token' + los datos del Paso 1 a tu Backend
                console.log("Token recibido de Redsys:", token);
                console.log("Enviando pedido al servidor...");
            } else if (eventType == "validationError") {
                // Error: El usuario puso mal la tarjeta en el paso 2
                alert("Hay un error en los datos de la tarjeta, por favor revisa el paso 2");
                // Lógica para volver a mostrar el Paso 2
            }
        }
    );
});