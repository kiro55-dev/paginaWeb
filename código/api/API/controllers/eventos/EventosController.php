<?php
require_once __DIR__ . "/../config/database.php";

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$turno_id = trim($data['turno_id'] ?? '');

if (!$turno_id) {
    http_response_code(400);
    echo json_encode(["error" => "Se requiere el ID del turno"]);
    exit;
}

$db = new Database();
$conn = $db->connect();

// Obtener el gimnasio y el tipo de arte marcial del turno
$stmtTurno = $conn->prepare("
    SELECT t.sede_id, t.tipo_arte_marcial_id
    FROM turno t
    WHERE t.id_turno = ?
");
$stmtTurno->bind_param("i", $turno_id);
$stmtTurno->execute();
$resultTurno = $stmtTurno->get_result();

if ($resultTurno->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["error" => "Turno no encontrado"]);
    exit;
}

$turno = $resultTurno->fetch_assoc();
$arte_marcial_id = $turno['tipo_arte_marcial_id'];

// Obtener todos los eventos que sean del mismo arte marcial
$stmt = $conn->prepare("
    SELECT e.titulo, e.lugar_celebracion, e.descripcion, e.fecha, e.fecha_inscripcion,
           e.edad_min, e.edad_max, e.imagen, e.turno_kickboxing, e.turno_taekwondo
    FROM evento e
    WHERE (e.turno_kickboxing = 1 AND ? = 1) 
       OR (e.turno_taekwondo = 1 AND ? = 2)
    ORDER BY e.fecha ASC
");
$stmt->bind_param("ii", $arte_marcial_id, $arte_marcial_id);
$stmt->execute();
$result = $stmt->get_result();

$eventos = [];
while ($row = $result->fetch_assoc()) {
    $eventos[] = [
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
