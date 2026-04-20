// --- CONFIGURACIÓN ---
// Tu clave PÚBLICA de Stripe (pk_test_...)
const STRIPE_PUBLIC_KEY = "pk_test_51Sbo1RLvDXzubxxijxiMy7dJ1XopRdvcw2oXjvGfauhrpiXLiL0EeoqHqokIxqaqodjS7eiZHNy6RK5Dj4UiNR6e00eplocOZa"; 
const stripe = Stripe(STRIPE_PUBLIC_KEY);

let elements; // Variable para guardar los elementos de Stripe

// --- INICIALIZACIÓN ---
document.addEventListener('DOMContentLoaded', async () => {
    // 1. Cargar el resumen visual del carrito (tu función original)
    const totalCalculado = cargarResumenCarrito(); 

    // 2. Iniciar Stripe si hay monto
    if (totalCalculado > 0) {
        await inicializarStripe(totalCalculado);
    }
    
    // 3. Configurar botones de navegación
    setupNavigationLogic(); 
});

// --- FUNCIÓN 1: OBTENER SECRET Y MONTAR STRIPE ---
async function inicializarStripe(importeTotal) {
    // Stripe requiere céntimos
    const amountEnCentimos = Math.round(importeTotal * 100);

    try {
        // Pedimos al backend que cree el PaymentIntent
        const response = await fetch('../api/crearIntentStripe.php', {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ amount: amountEnCentimos }),
        });
        
        const { clientSecret } = await response.json();

        if (!clientSecret) {
            console.error("No se recibió clientSecret");
            return;
        }

        const appearance = {
            theme: 'stripe', // 'stripe', 'night', 'flat'
            variables: {
                colorPrimary: '#000000', // Ajusta a tu color de marca
            },
        };

        // Creamos los elementos
        elements = stripe.elements({ appearance, clientSecret });

        // Creamos el componente de pago (incluye tarjeta, titular, etc.)
        const paymentElement = elements.create("payment", {
            layout: "tabs",
        });
        
        paymentElement.mount("#payment-element");

    } catch (error) {
        console.error("Error inicializando Stripe:", error);
    }
}

// --- FUNCIÓN 2: PROCESAR EL PAGO FINAL ---
async function procesarPagoStripe() {
    // 1. Datos
    const datosFacturacion = JSON.parse(sessionStorage.getItem('datosFacturación') || '{}');
    const correoUsuario = datosFacturacion.email;
    const returnUrl = new URL('../paginas/aceptado.html', window.location.href).href;

    if (!correoUsuario) {
        alert("Error: Correo no encontrado. Recarga la página.");
        return;
    }

    // UI
    const btnPagar = document.getElementById('btn-confirmar-pago');
    const textoOriginal = btnPagar.textContent;
    btnPagar.disabled = true;
    btnPagar.textContent = "Procesando...";

    // 2. Stripe Confirm
    const { paymentIntent, error } = await stripe.confirmPayment({
        elements,
        redirect: 'if_required', 
        confirmParams: {
            return_url: returnUrl,
            payment_method_data: {
                billing_details: {
                    name: (datosFacturacion.nombre + ' ' + datosFacturacion.apellidos).trim(),
                    email: datosFacturacion.email,
                    phone: datosFacturacion.telefono,
                    address: {
                        line1: datosFacturacion.direccion,
                        city: datosFacturacion.localidad,
                        postal_code: datosFacturacion.codigoPostal,
                        country: datosFacturacion.pais?.toUpperCase() || 'ES',
                    }
                }
            }
        },
    });

    if (error) {
        const messageContainer = document.querySelector("#payment-message");
        messageContainer.style.display = "block";
        messageContainer.textContent = error.message;
        document.getElementById('btn-volver-tarjeta').click(); 
        btnPagar.disabled = false;
        btnPagar.textContent = textoOriginal;

    } else if (paymentIntent && paymentIntent.status === 'succeeded') {
        
        // 3. Llamada al Backend (PHP)
        try {
            const totalCalculado = cargarResumenCarrito(); 
            const amountEnCentimos = Math.round(totalCalculado * 100);


            // 1. Recuperamos los items que el usuario seleccionó para pagar
            const datosPedido = JSON.parse(sessionStorage.getItem('datosPedido') || '{}');
            const itemsComprados = datosPedido.items || []; 

            const idsParaActualizar = JSON.parse(sessionStorage.getItem('idsPagosPendientes') || '[]');

            // 2. PREPARAMOS EL OBJETO PARA EL PHP (CORREGIDO)
            const payload = {
                route: '/api/pagar1',
                correo: correoUsuario,
                payment_intent_id: paymentIntent.id,
                amount: amountEnCentimos,
                ids_pagos: idsParaActualizar, // <--- Enviamos el array de IDs de pago_pendiente
                billing_details: {
                    nombre: datosFacturacion.nombre,
                    apellidos: datosFacturacion.apellidos,
                    phone: datosFacturacion.telefono,
                    pais: datosFacturacion.pais,
                    address: {
                        line1: datosFacturacion.direccion,
                        city: datosFacturacion.localidad,
                        postal_code: datosFacturacion.codigoPostal
                    }
                }
            };

            const respuestaBackend = await fetch('./json.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });

            // Depuración robusta
            const textoRespuesta = await respuestaBackend.text();
            console.log("Respuesta PHP:", textoRespuesta); // Mira la consola si falla

            let resultado;
            try {
                resultado = JSON.parse(textoRespuesta);
            } catch (e) {
                throw new Error("El servidor devolvió algo que no es JSON: " + textoRespuesta);
            }

            if (resultado.success) {
                window.location.href = returnUrl;
            } else {
                alert("Error guardando datos: " + resultado.error);
                // Opcional: Redirigir de todos modos si el dinero se cobró
                // window.location.href = returnUrl; 
            }

        } catch (err) {
            console.error(err);
            alert("Error de conexión: " + err.message);
        }
    }
}

// --- 3. LÓGICA DE NAVEGACIÓN (ADAPTADA) ---
function setupNavigationLogic() {
    const step2Container = document.getElementById('step-payment');
    const step3Container = document.getElementById('step-summary');
    const step2TermsDiv = document.getElementById('step-2-terms');
    const step2ButtonsDiv = document.getElementById('step-2-buttons');
    const tituloPaso = document.getElementById('titulo-paso-actual');
    
    const checkTermsStep2 = document.getElementById('check-terminos-paso2');
    const btnNext = document.getElementById('btn-ir-resumen');
    const btnBackSummary = document.getElementById('btn-volver-tarjeta');
    const btnPay = document.getElementById('btn-confirmar-pago');

    // BOTÓN SIGUIENTE (De Tarjeta a Resumen)
    btnNext.addEventListener('click', async function(e) {
        e.preventDefault();
        
        if (!checkTermsStep2.checked) {
            alert("Debes aceptar los términos y condiciones para continuar.");
            return;
        }

        // TRUCO: Stripe no valida completamente hasta que intentas pagar,
        // pero podemos "simular" que todo va bien visualmente.
        // Si el usuario dejó algo vacío, saltará el error al dar a "Pagar" 
        // y lo devolveremos a esta pantalla.

        step2Container.style.display = 'none';
        step2TermsDiv.style.display = 'none';
        step2ButtonsDiv.style.display = 'none';
        step3Container.style.display = 'block';

        tituloPaso.innerHTML = '<span class="numero-paso">3</span><span>&nbsp;Resumen</span>';
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // BOTÓN ATRÁS (De Resumen a Tarjeta)
    btnBackSummary.addEventListener('click', function() {
        step3Container.style.display = 'none';
        step2Container.style.display = 'block';
        step2TermsDiv.style.display = 'flex';
        step2ButtonsDiv.style.display = 'flex'; 
        tituloPaso.innerHTML = '<span class="numero-paso">2</span><span>&nbsp;Pago</span>';
        
        // Limpiamos mensajes de error antiguos si los hubiera
        document.querySelector("#payment-message").style.display = "none";
    });

    // BOTÓN PAGAR (Confirmar pago en Stripe)
    btnPay.addEventListener('click', function() {
        procesarPagoStripe();
    });
}

// --- 4. UTILIDAD: CARGAR RESUMEN (TU CÓDIGO ORIGINAL SIN CAMBIOS) ---
function cargarResumenCarrito() {
    const datosGuardados = sessionStorage.getItem('datosPedido');
    const listaContainer = document.getElementById('lista-items');
    const totalContainer = document.getElementById('display-total');
    let totalGlobal = 0;

    if (!datosGuardados) return 0;

    try {
        const pedido = JSON.parse(datosGuardados);
        listaContainer.innerHTML = '';
        const itemsAgrupados = {};

        if (pedido.items && pedido.items.length > 0) {
            pedido.items.forEach(item => {
                const nombre = item.nombreArte || item.nombre || "Producto";
                if (itemsAgrupados[nombre]) {
                    itemsAgrupados[nombre].cantidad++;
                    itemsAgrupados[nombre].precioTotal += parseFloat(item.precio);
                } else {
                    itemsAgrupados[nombre] = { cantidad: 1, precioTotal: parseFloat(item.precio) };
                }
            });

            Object.keys(itemsAgrupados).forEach(nombreItem => {
                const producto = itemsAgrupados[nombreItem];
                const fila = document.createElement('div');
                fila.style.display = 'flex';
                fila.style.justifyContent = 'space-between';
                fila.style.marginBottom = '8px';
                fila.innerHTML = `
                    <span style="color: black;">${producto.cantidad} x ${nombreItem}</span>
                    <span style="">${producto.precioTotal.toFixed(2)}€</span>
                `;
                listaContainer.appendChild(fila);
            });
        }
        totalGlobal = parseFloat(pedido.total);
        totalContainer.textContent = totalGlobal.toFixed(2) + ' €';

    } catch (e) {
        console.error("Error carrito:", e);
    }
    return totalGlobal;
}