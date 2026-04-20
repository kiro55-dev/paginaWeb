<?php
session_start();
header('Content-Type: application/json');
echo json_encode([
    'session_activa' => isset($_SESSION['user_id']),
    'user_id' => $_SESSION['user_id'] ?? 'ninguno',
    'es_admin' => $_SESSION['es_admin'] ?? 'no definido'
]);