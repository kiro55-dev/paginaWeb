<?php
// api/check_mobile.php

// 1. INCLUIR DB Y SESIÓN
require 'db.php'; 

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

// 2. VERIFICAR SESIÓN
// Imprescindible: Si no estás logueado en la web, no puedes buscar teléfonos
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'No estás logueado. Inicia sesión primero.']);
    exit;
}

// Recibir teléfono del JS
$telefono = $_POST['telefono'] ?? '';

if (empty($telefono)) {
    echo json_encode(['success' => false, 'message' => 'Por favor, introduce un teléfono.']);
    exit;
}

// 3. BUSCAR TUTOR
try {
    // Usamos PDO ($pdo viene de db.php)
    // Asegúrate de que la tabla se llama 'tutor' o 'Tutor' en tu BD
    $sql = "SELECT dni_nif FROM tutor WHERE telefono = ?";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$telefono]);
    
    // fetch() obtiene la primera fila
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        // --- TUTOR ENCONTRADO ---
        $dni_tutor = $row['dni_nif'];
        
        // Generar código
        $codigo = rand(1000, 9999);
        
        // Guardar en sesión para validar luego en link_account.php
        $_SESSION['temp_code'] = $codigo;
        $_SESSION['temp_phone'] = $telefono;
        $_SESSION['temp_tutor_dni'] = $dni_tutor;

        echo json_encode([
            'success' => true,
            'code'    => $codigo // Se envía al frontend para mostrarlo en el modal
        ]);
    } else {
        // --- NO ENCONTRADO ---
        echo json_encode([
            'success' => false, 
            'message' => 'No existe ningún tutor registrado con este teléfono.'
        ]);
    }

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error de conexión BD: ' . $e->getMessage()]);
}
?>