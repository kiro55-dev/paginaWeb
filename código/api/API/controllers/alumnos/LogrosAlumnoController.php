<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$alumno_dni_nif = trim($data['alumno_dni_nif'] ?? '');

if (!$alumno_dni_nif) {
    http_response_code(400);
    echo json_encode(["error" => "Se requiere el DNI/NIF del alumno"]);
    exit;
}

$db = new Database();
$conn = $db->connect();

$stmt = $conn->prepare("
    SELECT 
        la.tipo_logro,
        tl.descripcion,
        la.fecha_obtencion
    FROM logro_alumno la
    INNER JOIN tipo_logro tl 
        ON la.tipo_logro = tl.id_tipo_logro
    WHERE la.alumno_dni_nif = ?
    ORDER BY la.fecha_obtencion DESC
");

$stmt->bind_param("s", $alumno_dni_nif);
$stmt->execute();
$result = $stmt->get_result();

$logros = [];

while ($row = $result->fetch_assoc()) {
    $logros[] = [
        "id_logro" => $row['tipo_logro'],
        "descripcion" => $row['descripcion'],
        "fecha_obtencion" => $row['fecha_obtencion']
    ];
}

echo json_encode([
    "status" => "ok",
    "logros" => $logros
]);
