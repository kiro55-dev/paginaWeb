<?php
// api/login_google.php

// 1. HEADERS IMPORTANTES (Solucionan el error de consola Cross-Origin)
header("Access-Control-Allow-Origin: *");
header("Cross-Origin-Opener-Policy: same-origin-allow-popups");
header('Content-Type: application/json; charset=utf-8');

// Configuración de errores
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

// 2. INCLUIR DB Y SESIÓN
try {
    if (file_exists('../db.php')) {
        require '../db.php';
    } elseif (file_exists('db.php')) {
        require 'db.php';
    } else {
        throw new Exception("No se encuentra el archivo db.php");
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => "Error backend: " . $e->getMessage()]);
    exit;
}

// Asegurar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 3. RECIBIR DATOS
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data || !isset($data['email'])) {
    echo json_encode(['success' => false, 'message' => "No llegaron datos del frontend."]);
    exit;
}

$email_google = $data['email'];
$id_google    = $data['sub'];
$foto_google  = $data['picture'];

try {
    // 4. LÓGICA DE LOGIN / REGISTRO
    
    // --- CORRECCIÓN 1: Usar 'cuenta' y 'correo' en minúsculas ---
    $stmt = $pdo->prepare("SELECT * FROM cuenta WHERE correo = ?");
    $stmt->execute([$email_google]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario) {
        // --- LOGIN (Usuario ya existe) ---
        
        // Actualizamos datos de Google si faltan (Usando 'cuenta' minúscula)
        if (empty($usuario['google_id']) || empty($usuario['foto_perfil_url_cuenta'])) {
            $upd = $pdo->prepare("UPDATE cuenta SET google_id = ?, foto_perfil_url_cuenta = ? WHERE correo = ?");
            $upd->execute([$id_google, $foto_google, $email_google]);
        }

        $_SESSION['user_id'] = $usuario['correo'];
        
        // Devolvemos el email para el sessionStorage
        echo json_encode([
            'success' => true, 
            'message' => "Login correcto", 
            'email' => $usuario['correo'], // IMPORTANTE
            'is_new_user' => false
        ]);

    } else {
        // --- REGISTRO (Usuario nuevo) ---
        
        // Aquí ya lo tenías bien (minúscula), pero nos aseguramos
        $sql = "INSERT INTO cuenta (correo, google_id, foto_perfil_url_cuenta, google_calendar, fotos, notificaciones) 
                VALUES (?, ?, ?, 0, 0, 1)";
            
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$email_google, $id_google, $foto_google])) {
            $_SESSION['user_id'] = $email_google;
            
            echo json_encode([
                'success' => true, 
                'message' => "Registro correcto", 
                'email' => $email_google, // IMPORTANTE
                'is_new_user' => true
            ]);
        } else {
            $errorInfo = $stmt->errorInfo();
            echo json_encode(['success' => false, 'message' => "Error SQL: " . $errorInfo[2]]);
        }
    }

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => "Excepción BD: " . $e->getMessage()]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => "Error General: " . $e->getMessage()]);
}
?>