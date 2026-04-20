document.addEventListener('DOMContentLoaded', () => {
    // Referencias a los elementos del resumen de la barra lateral (right-sidebar)
    const contenedorResumen = document.getElementById('resumen-detalles');
    const totalElemento = document.getElementById('total-final');
    
    // Referencias a los elementos de la barra de resumen superior
    const barraSeleccionados = document.getElementById('resumen-seleccionados');
    const barraTotalDisponible = document.getElementById('resumen-total-disponible');
    const barraContainer = document.getElementById('barra-resumen-pagos');

    // Valor fijo para otros cargos (si aplica)
    const OTROS_CARGOS_FIJOS = 30.00;

    /**
     * Mapea y agrupa los pagos seleccionados.
     */
    function agruparPagos(checkboxes) {
        const resumen = {};
        let totalAcumulado = 0;

        checkboxes.forEach(checkbox => {
            const id = checkbox.dataset.id;
            const precioStr = checkbox.dataset.precio; 
            const nombreArte = checkbox.dataset.nombreArte;

            const precio = parseFloat(precioStr);
            if (isNaN(precio)) return;

            // Agrupa por nombreArte
            if (resumen[nombreArte]) {
                resumen[nombreArte].cantidad++;
                resumen[nombreArte].totalPago += precio;
            } else {
                resumen[nombreArte] = {
                    id: id, 
                    cantidad: 1,
                    totalPago: precio
                };
            }
            totalAcumulado += precio;
        });

        return { resumen, totalAcumulado };
    }

    /**
     * Dibuja el resumen de pagos en la barra lateral y actualiza la barra superior.
     */
    function actualizarResumen(data, subtotal, count = 0) {
        const { resumen } = data;
        let htmlContent = '';
        
        // 💡 Cálculo del total de pagos disponibles DENTRO de la función.
        const totalPagosDisponibles = document.querySelectorAll('.marcar-pago').length;

        // --- 1. ACTUALIZAR BARRA LATERAL (right-sidebar) ---
        
        // Mostrar mensaje si no hay nada seleccionado
        if (Object.keys(resumen).length === 0) {
            contenedorResumen.innerHTML = '<p class="resumen-vacio" style="color: rgba(255,255,255, 0.7);">Selecciona pagos pendientes para ver el resumen.</p>';
            contenedorResumen.style.borderBottom = 'none';
        } else {
            // Construir las filas de detalle
            for (const nombreArte in resumen) {
                const item = resumen[nombreArte];
                htmlContent += `
                    <div class="resumen-fila" style="color: white; font-weight: 500;">
                        <span>${item.cantidad} x ${nombreArte}</span>
                        <span>${item.totalPago.toFixed(2)}€</span>
                    </div>
                `;
            }
            contenedorResumen.innerHTML = htmlContent;
            contenedorResumen.style.borderBottom = '2px solid rgba(255, 255, 255, 0.5)';
        }

        // Actualizar el total monetario
        const totalFinal = subtotal;
        totalElemento.textContent = totalFinal.toFixed(2) + '€';
        
        // --- 2. ACTUALIZAR BARRA SUPERIOR (Barra de Conteo) ---
        if (barraContainer && barraSeleccionados && barraTotalDisponible) {
            // Actualizamos el número de seleccionados (X)
            barraSeleccionados.textContent = `${count}`;
            
            // Actualizamos el número total de disponibles (Y)
            barraTotalDisponible.textContent = `${totalPagosDisponibles}`; 
            
            barraContainer.style.display = 'flex'; 
        }
    }

    /**
     * Función principal que se ejecuta al cambiar un checkbox.
     */
    function manejarCambioCheckbox(event) {
        // Verifica si el elemento que disparó el evento es un checkbox de pago
        if (event.target.classList.contains('marcar-pago')) {
            const checkboxesSeleccionados = document.querySelectorAll('.marcar-pago:checked');

            const { resumen, totalAcumulado } = agruparPagos(checkboxesSeleccionados);
            
            // Pasamos la cantidad de checkboxes seleccionados
            actualizarResumen({ resumen }, totalAcumulado, checkboxesSeleccionados.length);
        }
    }

    // Inicializar listeners
    document.body.addEventListener('change', manejarCambioCheckbox);
    
    // 💡 SOLUCIÓN CLAVE: Llama a la función de inicialización con un pequeño retraso (50 milisegundos).
    // Esto da tiempo a que el script 'suscripcion.js' haya creado los elementos de pago.
    setTimeout(() => {
        // Ejecutamos la función con 0 seleccionados y 0 total monetario
        actualizarResumen({ resumen: {} }, 0, 0);
    }, 50);

    

    /* ======================================= */
/* == LÓGICA PARA EL BOTÓN DE PAGAR == */
/* ======================================= */
const btnPagar = document.getElementById('btn-pagar');

btnPagar.addEventListener('click', (e) => {
    e.preventDefault(); 

    const checkboxesSeleccionados = document.querySelectorAll('.marcar-pago:checked');

    if (checkboxesSeleccionados.length === 0) {
        alert('Por favor, selecciona al menos un pago pendiente para continuar.');
        return;
    }

    const pagosParaProcesar = [];
    const listaIdsUnicos = []; // Array para guardar solo los IDs de la tabla pago_pendiente
    let totalCalculado = 0;

    checkboxesSeleccionados.forEach(checkbox => {
        const id = checkbox.dataset.id;
        const precio = parseFloat(checkbox.dataset.precio);
        
        // 1. Guardamos el objeto para el resumen visual/historial del pedido
        pagosParaProcesar.push({
            id: id,
            nombreArte: checkbox.dataset.nombreArte,
            precio: precio
        });

        // 2. Guardamos solo el ID en nuestra lista simple
        listaIdsUnicos.push(id);

        totalCalculado += precio;
    });

    // Creamos el objeto del pedido (lo que ya tenías)
    const pedido = {
        items: pagosParaProcesar,
        total: totalCalculado, 
        fecha: new Date().toISOString()
    };

    // --- GUARDADO EN SESSION STORAGE ---
    
    // Guardamos el objeto detallado
    sessionStorage.setItem('datosPedido', JSON.stringify(pedido));
    
    // Guardamos SOLO los IDs de los pagos pendientes (lo que solicitaste)
    // Esto será un array simple: ["1", "5", "12"]
    sessionStorage.setItem('idsPagosPendientes', JSON.stringify(listaIdsUnicos));

    // Redirigir
    window.location.href = 'procesoDePagoUno.html';
    });
});