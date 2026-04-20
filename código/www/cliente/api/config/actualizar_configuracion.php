<?php
// actualizar_configuracion.php (VERSIÓN MOCK / SIMULACIÓN)
header('Content-Type: application/json');

$accion = $_POST['accion'] ?? 'desconocida';
$valor  = $_POST['valor'] ?? 'sin valor';

// Simular respuesta exitosa siempre
$response = [
    'status' => 'success', 
    'msg' => "Configuración '$accion' guardada con valor: '$valor' (Simulado)"
];

echo json_encode($response);
?>