<?php
// db.php

// --- INICIO DE BLOQUE DE SESIÓN BLINDADO ---
// Se mantiene igual para que no pierdas la sesión al navegar
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,            // Hasta cerrar navegador
        'path' => '/',              // Para toda la web
        'domain' => '',             // Adaptable al dominio
        'secure' => false,          // Cambiar a true si tu servidor tiene HTTPS (candadito)
        'httponly' => true,         // Seguridad contra XSS
        'samesite' => 'Lax'         // Compatible con redirecciones
    ]);
    session_start();
}
// --- FIN BLOQUE SESIÓN ---

// --- NUEVAS CREDENCIALES (DinaServer) ---
$host = "mysql-8001.dinaserver.com";
$dbname = "mydb";
$username = "pagina";
$password = "PaginaWeb55@";

try {
    // Creamos la conexión PDO con los nuevos datos
    // He puesto charset=utf8mb4 para máxima compatibilidad de caracteres
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    
    $pdo = new PDO($dsn, $username, $password);
    
    // Configuración de atributos de PDO
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    // Si falla, matamos el proceso y mostramos el error
    // Nota: En una web pública final, podrías querer ocultar $e->getMessage() por seguridad.
    die("Error de conexión a la Base de Datos: " . $e->getMessage());
}
?>