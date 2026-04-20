<?php
require_once __DIR__ . '/../../config/database.php';
header('Content-Type: application/json');

$db = new Database();
$conn = $db->connect();

$result = $conn->query("SELECT id_rango, descripcion FROM rango_arbitro ORDER BY descripcion");
$rangos = $result->fetch_all(MYSQLI_ASSOC);

echo json_encode([
    "status" => "ok",
    "rangos" => $rangos
]);
