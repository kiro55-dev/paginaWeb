<?php
// api/link_account.php

// 1. INCLUIR LA CONEXIÓN CENTRALIZADA Y LA SESIÓN
// Esto carga $pdo y configura la cookie correctamente
require 'db.php'; 

// Asegurarnos de que la sesión esté iniciada si db.php no lo hizo
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

// 2. VERIFICAR SESIÓN
// En register.php guardamos el email en 'user_id', así que buscamos esa variable.
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Sesión caducada o no iniciada.']);
    exit;
}

$telefono = $_POST['telefono'] ?? '';
$codigoUser = $_POST['codigo'] ?? '';

// 3. VALIDAR CÓDIGO SMS
// Comprobamos si el código y el teléfono coinciden con lo guardado en check_mobile.php
if (!isset($_SESSION['temp_code']) || $_SESSION['temp_code'] != $codigoUser) {
    echo json_encode(['success' => false, 'message' => 'El código es incorrecto.']);
    exit;
}

if (!isset($_SESSION['temp_phone']) || $_SESSION['temp_phone'] != $telefono) {
    echo json_encode(['success' => false, 'message' => 'El teléfono no coincide con el solicitado.']);
    exit;
}

// 4. ACTUALIZAR BASE DE DATOS (VINCULACIÓN)
try {
    $correo_cuenta_actual = $_SESSION['user_id']; // El email del usuario logueado
    $dni_tutor_objetivo   = $_SESSION['temp_tutor_dni']; 

    // Usamos PDO en lugar de mysqli
    // Asegúrate de que la tabla es 'alumno' o 'Alumno' según tu BD
    $sql = "UPDATE alumno SET correo_cuenta = ? WHERE tutor_dni_nif = ?";
    
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$correo_cuenta_actual, $dni_tutor_objetivo])) {
        
        // Limpieza de variables temporales de sesión
        unset($_SESSION['temp_code']);
        unset($_SESSION['temp_phone']);
        unset($_SESSION['temp_tutor_dni']);

        echo json_encode(['success' => true, 'message' => 'Vinculación exitosa']);
    } else {
        echo json_encode(['success' => false, 'message' => 'No se pudo actualizar la base de datos.']);
    }

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error SQL: ' . $e->getMessage()]);
}
?>