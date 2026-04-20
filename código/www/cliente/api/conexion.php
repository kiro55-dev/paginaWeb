<?php
// conexion.php

$host = "mysql-8001.dinaserver.com";
$usuario = "pagina";
$password = "PaginaWeb55@";
$base_datos = "mydb";

// Crear conexión
$conn = new mysqli($host, $usuario, $password, $base_datos);

// Verificar conexión
if ($conn->connect_error) {
    header('Content-Type: application/json');
    die(json_encode([
        'success' => false,
        'message' => 'Error de conexión: ' . $conn->connect_error
    ]));
}

// Establecer conjunto de caracteres
$conn->set_charset("utf8mb4");
?>
