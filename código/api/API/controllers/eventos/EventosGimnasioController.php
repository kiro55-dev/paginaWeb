<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$gimnasio_id = $data['gimnasio_id'] ?? null;

if (!$gimnasio_id) {
    http_response_code(400);
    echo json_encode(["error" => "Se requiere el ID del gimnasio"]);
    exit;
}

$db = new Database();
$conn = $db->connect();

$stmt = $conn->prepare("
    SELECT id_evento, titulo, lugar_celebracion, descripcion, fecha, fecha_inscripcion,
           edad_min, edad_max, imagen, turno_kickboxing, turno_taekwondo
    FROM evento
    WHERE gimnasio_id_evento = ?
    ORDER BY fecha ASC
");

$stmt->bind_param("i", $gimnasio_id);
$stmt->execute();
$result = $stmt->get_result();

$eventos = [];
while ($row = $result->fetch_assoc()) {
    $eventos[] = [
        "id_evento" => $row['id_evento'],
        "titulo" => $row['titulo'],
        "lugar_celebracion" => $row['lugar_celebracion'],
        "descripcion" => $row['descripcion'],
        "fecha" => $row['fecha'],
        "fecha_inscripcion" => $row['fecha_inscripcion'],
        "edad_min" => $row['edad_min'],
        "edad_max" => $row['edad_max'],
        "imagen" => $row['imagen'],
        "turno_kickboxing" => (bool)$row['turno_kickboxing'],
        "turno_taekwondo" => (bool)$row['turno_taekwondo']
    ];
}

echo json_encode([
    "status" => "ok",
    "eventos" => $eventos
]);
