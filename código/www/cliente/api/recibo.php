<?php
// --------------------------------------------------------------------------
// 1. SIMULACIÓN DE DATOS (Como si vinieran de tu BBDD 'mydb')
// --------------------------------------------------------------------------

// Simulación de la tabla 'Gimnasio' y 'Sede' (Datos de la empresa emisora)
$empresa = [
    'Nombre'    => 'Club Taekwondo Roquetas',
    'CIF'       => 'B-12345678',
    'Direccion' => 'Av. de las Artes Marciales, 45',
    'Localidad' => 'Roquetas de Mar',
    'CP'        => '04740'
];

// Simulación de una fila de la tabla 'Datos_Facturacion'
// (Estos datos vendrían de un SELECT * FROM Datos_Facturacion WHERE id=...)
$cliente = [
    'id_Datos_Facturacion' => 10,
    'Nombre'               => 'Juan',
    'Apellidos'            => 'Pérez García',
    'Direccion'            => 'Calle Falsa 123, 2ºB',
    'Localidad'            => 'Móstoles',
    'Codigo_postal'        => 28935,
    'Correo'               => 'juan.perez@email.com',
    'NIF'                  => '50111222X' // Dato añadido típico de facturación
];

// Simulación de una fila de la tabla 'Historico_Pago'
$recibo_cabecera = [
    'id_Historico_Pago' => 202300589, // Número de recibo
    'Fecha'             => '2023-10-01',
    'Importe_Total'     => 45, // El campo 'Importe' en tu tabla
    'Estado'            => 'PAGADO'
];

// Simulación de filas de la tabla 'Turno_Pagado' y 'Turno'
// (Items que componen el recibo)
$lineas_recibo = [
    [
        'id_Turno_Pagado' => 1,
        'Turno_Nombre'    => 'Mensualidad: Taekwondo (Mañana)',
        'Precio'          => 45.00
    ]
    // Aquí podrías añadir más líneas si hubiera matrículas o material
];

header('Content-Type: application/json; charset=utf-8');

$respuesta = [
    'empresa'          => $empresa,
    'cliente'          => $cliente,
    'recibo_cabecera'  => $recibo_cabecera,
    'lineas_recibo'    => $lineas_recibo
];

echo json_encode($respuesta, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
