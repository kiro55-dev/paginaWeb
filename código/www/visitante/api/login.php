<?php
// api/login.php

// 1. Configuración de errores y cabeceras (IGUAL QUE ANTES)
ini_set('display_errors', 0);
error_reporting(E_ALL);
header('Content-Type: application/json; charset=utf-8');

// 2. Conexión
require 'db.php';

// Asegurar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Recibir datos
    $correo = $_POST['correo'] ?? '';
    $pass = $_POST['contrasena'] ?? '';

    // Validar formato email
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'type' => 'email', 'message' => 'El formato del correo no es válido.']);
        exit;
    }

    try {
        // Consulta a la base de datos
        // Aseguramos que traemos todos los campos (*), incluido 'admin'
        $stmt = $pdo->prepare("SELECT * FROM cuenta WHERE correo = ?");
        $stmt->execute([$correo]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Validar contraseña
            if (password_verify($pass, $user['contrasena'])) {
                
                // --- ÉXITO ---
                $_SESSION['user_id'] = $user['correo'];

                // (OPCIONAL) Guardamos el rol en sesión PHP por seguridad
                $_SESSION['es_admin'] = $user['admin']; 

                // --- AQUÍ ESTÁ EL CAMBIO ---
                // Agregamos 'role' => $user['admin'] al JSON para que JS sepa qué hacer
                echo json_encode([
                    'success' => true, 
                    'email' => $user['correo'],
                    'role'  => $user['admin']  // 0 = alumno, 1 = admin
                ]);

            } else {
                // Contraseña incorrecta
                echo json_encode(['success' => false, 'type' => 'password', 'message' => 'La contraseña es incorrecta.']);
            }
        } else {
            // Usuario no encontrado
            echo json_encode(['success' => false, 'type' => 'email', 'message' => 'Este correo no está registrado.']);
        }

    } catch (PDOException $e) {
        // Error de BD
        echo json_encode([
            'success' => false, 
            'type' => 'general', 
            'message' => 'Error BD: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
}
?>