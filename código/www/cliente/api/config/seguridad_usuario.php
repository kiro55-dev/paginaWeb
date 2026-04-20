<?php
// seguridad_usuario.php (VERSIÓN MOCK / SIMULACIÓN)

// Importante: Esto evita que devuelva HTML por error
header('Content-Type: application/json');

// Simulamos una demora de red de medio segundo para que parezca real
usleep(500000); 

$accion = $_POST['accion'] ?? '';
$respuesta = ['exito' => false, 'mensaje' => 'Acción no reconocida'];

// --- SIMULACIÓN DE CAMBIO DE CORREO ---
if ($accion === 'cambiar_correo') {
    $nuevo_correo = $_POST['nuevo_correo'] ?? '';

    // CASO DE PRUEBA: Correo duplicado
    if ($nuevo_correo === 'error@test.com') {
        $respuesta = [
            'exito' => false, 
            'mensaje' => 'Este correo ya está registrado por otro usuario (Simulación)'
        ];
    } 
    // CASO DE ÉXITO
    else {
        $respuesta = [
            'exito' => true, 
            'mensaje' => 'Correo actualizado correctamente (Simulado)'
        ];
    }
}

// --- SIMULACIÓN DE CAMBIO DE CONTRASEÑA ---
elseif ($accion === 'cambiar_pass') {
    $pass_actual = $_POST['pass_actual'] ?? '';
    
    // CASO DE PRUEBA: Contraseña incorrecta
    // Si escribes "1234" en el campo "Contraseña Actual", dará error.
    if ($pass_actual === '1234') {
        $respuesta = [
            'exito' => false, 
            'mensaje' => 'La contraseña actual es incorrecta (Prueba con otra)'
        ];
    } 
    // CASO DE ÉXITO
    else {
        $respuesta = [
            'exito' => true, 
            'mensaje' => 'Contraseña cambiada con éxito (Simulado)'
        ];
    }
}

echo json_encode($respuesta);
?>