<?php
require_once __DIR__ . '/../config/database.php';

$data = json_decode(file_get_contents("php://input"), true);
$alumno_dni_nif = trim($data['alumno_dni_nif'] ?? '');

if (!$alumno_dni_nif) {
    http_response_code(400);
    echo json_encode(["error" => "Se requiere el DNI/NIF del alumno"]);
    exit;
}

$db = new Database();
$conn = $db->connect();

// Obtener turnos pendientes de pago
$stmt = $conn->prepare("
    SELECT t.id_turno, t.precio, am.nombre AS tipo_turno, s.nombre AS sede
    FROM alumnos_turno at
    INNER JOIN turno t ON at.turno_id = t.id_turno
    LEFT JOIN arte_marcial am ON t.tipo_arte_marcial_id = am.id_arte_marcial
    LEFT JOIN sede s ON t.sede_id = s.id_sede
    WHERE at.alumno_dni_nif = ? AND (at.pagado IS NULL OR at.pagado = 0)
");
$stmt->bind_param("s", $alumno_dni_nif);
$stmt->execute();
$result = $stmt->get_result();

$turnos = [];
while ($row = $result->fetch_assoc()) {
    $turnos[] = [
        "id_turno" => $row['id_turno'],
        "precio" => $row['precio'],
        "tipo_turno" => $row['tipo_turno'],
        "sede" => $row['sede']
    ];
}

echo json_encode(["status" => "ok", "turnos" => $turnos]);
