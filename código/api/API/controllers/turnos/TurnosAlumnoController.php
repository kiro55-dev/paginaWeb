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

// Obtener todos los turnos del alumno
$stmt = $conn->prepare("
    SELECT 
        t.id_turno,
        t.precio,
        t.tipo_arte_marcial_id,
        am.nombre AS tipo_arte_marcial,
        t.sede_id,
        s.nombre AS sede,
        t.horario_id,
        h.dia_1_semana_id, h.dia_2_semana_id, h.dia_3_semana_id,
        h.hora_comienzo, h.hora_fin,
        at.pagado
    FROM alumnos_turno at
    INNER JOIN turno t ON at.turno_id = t.id_turno
    LEFT JOIN arte_marcial am ON t.tipo_arte_marcial_id = am.id_arte_marcial
    LEFT JOIN sede s ON t.sede_id = s.id_sede
    LEFT JOIN horario h ON t.horario_id = h.id_horario
    WHERE at.alumno_dni_nif = ?
");
$stmt->bind_param("s", $alumno_dni_nif);
$stmt->execute();
$result = $stmt->get_result();

$turnos = [];
while ($row = $result->fetch_assoc()) {
    $turnos[] = [
        "id_turno" => $row['id_turno'],
        "precio" => $row['precio'],
        "tipo_arte_marcial_id" => $row['tipo_arte_marcial_id'],
        "tipo_arte_marcial" => $row['tipo_arte_marcial'],
        "sede_id" => $row['sede_id'],
        "sede" => $row['sede'],
        "horario_id" => $row['horario_id'],
        "dias_semana" => [
            $row['dia_1_semana_id'],
            $row['dia_2_semana_id'],
            $row['dia_3_semana_id']
        ],
        "hora_comienzo" => $row['hora_comienzo'],
        "hora_fin" => $row['hora_fin'],
        "pagado" => (bool)$row['pagado']
    ];
}

echo json_encode(["status" => "ok", "turnos" => $turnos]);
