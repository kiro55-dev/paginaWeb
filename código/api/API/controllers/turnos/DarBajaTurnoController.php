<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$alumno_dni_nif = trim($data['alumno_dni_nif'] ?? '');
$turno_id = $data['turno_id'] ?? null;

if (!$alumno_dni_nif || !$turno_id) {
    http_response_code(400);
    echo json_encode(["error" => "Se requiere el DNI/NIF del alumno y el ID del turno"]);
    exit;
}

$db = new Database();
$conn = $db->connect();

// Obtener datos del alumno en el turno
$stmt = $conn->prepare("SELECT pagado, fecha_pago FROM alumnos_turno WHERE alumno_dni_nif = ? AND turno_id = ?");
$stmt->bind_param("si", $alumno_dni_nif, $turno_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["error" => "Alumno no inscrito en este turno"]);
    exit;
}

$registro = $result->fetch_assoc();
$pagado = (bool)$registro['pagado'];
$fecha_pago = $registro['fecha_pago'] ? new DateTime($registro['fecha_pago']) : null;
$hoy = new DateTime();
$dia_limite = (int)$hoy->format('d'); // Primeros días del mes (ej. día 15 es límite)

// Si ya pagó y estamos después del límite
if ($pagado && $dia_limite > 15) {
    // Marcamos baja pendiente
    $stmtUpdate = $conn->prepare("UPDATE alumnos_turno SET baja_pendiente = 1 WHERE alumno_dni_nif = ? AND turno_id = ?");
    $stmtUpdate->bind_param("si", $alumno_dni_nif, $turno_id);
    $stmtUpdate->execute();

    echo json_encode(["status" => "ok", "message" => "Baja pendiente hasta final de mes"]);
} else {
    // Se puede eliminar directamente
    $stmtDel = $conn->prepare("DELETE FROM alumnos_turno WHERE alumno_dni_nif = ? AND turno_id = ?");
    $stmtDel->bind_param("si", $alumno_dni_nif, $turno_id);
    $stmtDel->execute();

    echo json_encode(["status" => "ok", "message" => "Alumno dado de baja del turno"]);
}
