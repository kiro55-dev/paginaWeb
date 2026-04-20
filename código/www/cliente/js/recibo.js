document.addEventListener('DOMContentLoaded', () => {
    const btnDescargar = document.getElementById('btn-descargar');

    if (btnDescargar) {
        btnDescargar.addEventListener('click', () => {
            // 1. Obtener datos de sessionStorage
            const datosPedido = JSON.parse(sessionStorage.getItem('datosPedido'));
            const datosFacturacion = JSON.parse(sessionStorage.getItem('datosFacturación'));

            if (!datosPedido || !datosFacturacion) {
                alert('No se encontraron datos del pedido o de facturación.');
                return;
            }

            generarPDF(datosPedido, datosFacturacion);
        });
    }
});

function generarPDF(pedido, cliente) {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    
    // --- DATOS POR DEFECTO / GENERADOS ---
    const colorPrimario = [41, 128, 185];
    const nRecibo = Math.floor(Math.random() * 900000) + 100000; // Nº aleatorio de 6 dígitos
    const fechaActual = new Date(pedido.fecha).toLocaleDateString();

    // Datos de empresa (Como no están en los storage proporcionados, mantenemos unos genéricos)
    const empresa = {
        Nombre: "Club Taekwondo Roquetas",
        CIF: "B-12345678",
        Direccion: "Calle Santa Ana",
        CP: "04740",
        Localidad: "Roquetas de Mar"
    };

    // --- CABECERA (DATOS EMPRESA) ---
    doc.setFontSize(22);
    doc.setTextColor(...colorPrimario);
    doc.text(empresa.Nombre, 14, 20);

    doc.setFontSize(10);
    doc.setTextColor(100);
    doc.text(`CIF: ${empresa.CIF}`, 14, 28);
    doc.text(empresa.Direccion, 14, 33);
    doc.text(`${empresa.CP} - ${empresa.Localidad}`, 14, 38);

    // --- DATOS DEL RECIBO (DERECHA) ---
    doc.setFontSize(14);
    doc.setTextColor(0);
    doc.text('RECIBO DE PAGO', 140, 20);

    doc.setFontSize(10);
    doc.text(`Nº Recibo: ${nRecibo}`, 140, 28);
    doc.text(`Fecha: ${fechaActual}`, 140, 33);
    doc.text(`Estado: Pagado`, 140, 38);

    // --- LÍNEA DIVISORIA ---
    doc.setDrawColor(200);
    doc.line(14, 45, 196, 45);

    // --- DATOS DEL CLIENTE (Desde sessionStorage datosFacturación) ---
    doc.setFontSize(11);
    doc.setTextColor(...colorPrimario);
    doc.text('Facturar a:', 14, 55);

    doc.setFontSize(10);
    doc.setTextColor(0);
    // Usamos los campos exactos del objeto 'datosFacturación'
    doc.text(`${cliente.nombre} ${cliente.apellidos}`, 14, 62);
    doc.text(`Tel: ${cliente.telefono || 'N/A'}`, 14, 67);
    doc.text(cliente.direccion, 14, 72);
    doc.text(`${cliente.codigoPostal} - ${cliente.localidad} (${cliente.pais})`, 14, 77);
    doc.text(cliente.email, 14, 82);

    // --- TABLA DE CONCEPTOS (Desde sessionStorage datosPedido.items) ---
    const cuerpoTabla = pedido.items.map(item => [
        item.nombreArte,
        `${parseFloat(item.precio).toFixed(2)} €`
    ]);

    doc.autoTable({
        startY: 90,
        head: [['Concepto / Descripción', 'Importe']],
        body: cuerpoTabla,
        theme: 'striped',
        headStyles: { fillColor: colorPrimario },
        styles: { fontSize: 10, cellPadding: 3 },
        columnStyles: {
            0: { cellWidth: 'auto' },
            1: { cellWidth: 40, halign: 'right' }
        }
    });

    // --- TOTALES ---
    let finalY = doc.lastAutoTable.finalY + 10;

    doc.setFontSize(12);
    doc.setFont('helvetica', 'bold');
    doc.text('TOTAL:', 140, finalY);
    
    doc.setFontSize(14);
    doc.setTextColor(...colorPrimario);
    // El total ya viene calculado en el objeto pedido
    doc.text(`${parseFloat(pedido.total).toFixed(2)} €`, 196, finalY, { align: 'right' });

    // --- PIE DE PÁGINA ---
    doc.setFontSize(8);
    doc.setTextColor(150);
    doc.setFont('helvetica', 'normal');
    doc.text('Gracias por su confianza.', 105, 280, { align: 'center' });
    doc.text('Este documento sirve como comprobante de pago.', 105, 285, { align: 'center' });

    // --- DESCARGAR ---
    doc.save(`Recibo_${nRecibo}.pdf`);
}