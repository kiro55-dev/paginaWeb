<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

$db = new Database();
$conn = $db->connect();

$stmt = $conn->prepare("
    SELECT 
        id_pais,
        nombre
    FROM pais
    ORDER BY nombre ASC
");

$stmt->execute();
$result = $stmt->get_result();

$paises = [];

while ($row = $result->fetch_assoc()) {
    $paises[] = [
        "id_pais" => (int)$row['id_pais'],
        "nombre"  => $row['nombre']
    ];
}

echo json_encode([
    "status" => "ok",
    "paises" => $paises
]);
