<?php
// api/get_session.php
// Este archivo conecta PHP con tu JavaScript

ini_set('display_errors', 0);
header('Content-Type: application/json');

// 1. Cargar la sesión de PHP (usando tu db.php arreglado)
if (file_exists('../db.php')) {
    require '../db.php';
} elseif (file_exists('db.php')) {
    require 'db.php';
} else {
    // Fallback por si acaso
    session_start();
}

// 2. Comprobar si hay usuario
if (isset($_SESSION['user_id']) || isset($_SESSION['user_email'])) {
    
    // Recuperamos el email de donde esté guardado
    $email = $_SESSION['user_id'] ?? $_SESSION['user_email'];
    
    // Si tienes el nombre en sesión lo pones, si no, devolvemos null
    $nombre = $_SESSION['user_name'] ?? ''; 

    echo json_encode([
        'isLoggedIn' => true,
        'email' => $email,
        'name' => $nombre
    ]);
} else {
    echo json_encode([
        'isLoggedIn' => false
    ]);
}
?>