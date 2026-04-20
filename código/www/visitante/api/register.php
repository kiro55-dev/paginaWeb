<?php
// api/register.php

// 1. Configuración para devolver JSON limpio y ocultar errores de PHP en pantalla
ini_set('display_errors', 0);
error_reporting(E_ALL);
header('Content-Type: application/json; charset=utf-8');

$response = [];

// 2. Buscar y cargar db.php
$dbPath = 'db.php';
if (!file_exists($dbPath)) {
    $dbPath = '../db.php'; 
}

if (file_exists($dbPath)) {
    require_once $dbPath;
} else {
    echo json_encode(['success' => false, 'message' => 'Error Crítico: No se encuentra db.php']);
    exit;
}

// 3. Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Recibir datos
    $correo = $_POST['correo'] ?? '';
    $pass = $_POST['password'] ?? '';

    // Validación simple
    if (empty($correo) || empty($pass)) {
        echo json_encode(['success' => false, 'message' => 'Faltan datos obligatorios.']);
        exit;
    }

    $correo = filter_var(trim($correo), FILTER_SANITIZE_EMAIL);

    try {
        // --- Paso A: Comprobar si el correo ya existe ---
        $stmt = $pdo->prepare("SELECT correo FROM cuenta WHERE correo = ?");
        $stmt->execute([$correo]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => false, 'type' => 'exists', 'message' => 'Este correo ya está registrado.']);
            exit;
        }

        // --- Paso B: Insertar nuevo usuario ---
        $pass_hash = password_hash($pass, PASSWORD_BCRYPT);
        
        // CORRECCIÓN AQUÍ: Usamos 'contrasena' en minúscula
        $sql = "INSERT INTO cuenta (correo, contrasena, google_calendar, fotos, notificaciones) VALUES (?, ?, 0, 0, 1)";
        
        $stmt = $pdo->prepare($sql);

        if ($stmt->execute([$correo, $pass_hash])) {
            
            // Si sale bien, iniciamos sesión automáticamente
            $_SESSION['user_id'] = $correo;
            $_SESSION['user_email'] = $correo;

            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al ejecutar el registro en la BD.']);
        }

    } catch (PDOException $e) {
        // Devolvemos el mensaje exacto de error SQL para que sepas qué pasa si falla
        echo json_encode([
            'success' => false, 
            'message' => 'Error de Base de Datos: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
}
?>