document.addEventListener('DOMContentLoaded', () => {
// 1. RECUPERAR DATOS
const datosGuardados = sessionStorage.getItem('datosPedido');
const listaContainer = document.getElementById('lista-items');
const totalContainer = document.getElementById('display-total');
const debugContainer = document.getElementById('json-debug');

// 2. VERIFICACIÓN DE SEGURIDAD
if (!datosGuardados) {
    // Si alguien entra directo por la URL sin datos, lo mostramos
    listaContainer.innerHTML = '<p class="text-red-500 text-center">No hay datos de pago. Acceso directo detectado.</p>';
    debugContainer.textContent = "null";
    return; 
    // Opcional: window.location.href = 'suscripcion.html';
}

// 3. PARSEAR (CONVERTIR TEXTO A OBJETO)
const pedido = JSON.parse(datosGuardados);

// 4. MOSTRAR DATOS EN PANTALLA (VISUAL)
if (pedido.items && pedido.items.length > 0) {
    pedido.items.forEach(item => {
        const div = document.createElement('div');
        div.className = "flex justify-between text-gray-700";
        div.innerHTML = `
            <span>${item.nombreArte} <span class="text-xs text-gray-400">(ID: ${item.id})</span></span>
            <span>${item.precio}€</span>
        `;
        listaContainer.appendChild(div);
    });
}

// Mostrar Total
totalContainer.textContent = parseFloat(pedido.total).toFixed(2) + '€';

// 5. MOSTRAR DATOS CRUDOS (PARA TU SEGURIDAD TÉCNICA)
// Esto te muestra exactamente qué tiene el objeto
debugContainer.textContent = JSON.stringify(pedido, null, 2);

// También lo mostramos en la consola del navegador (F12)
console.log("✅ Objeto recuperado exitosamente:", pedido);
});
