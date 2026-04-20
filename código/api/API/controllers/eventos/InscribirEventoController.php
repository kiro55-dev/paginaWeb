<?php
require_once __DIR__ . "/../config/database.php";

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$alumno_dni_nif = trim($data['alumno_dni_nif'] ?? '');
$evento_id = $data['evento_id'] ?? null;

if (!$alumno_dni_nif || !$evento_id) {
    http_response_code(400);
    echo json_encode(["error" => "Se requiere el DNI/NIF del alumno y el ID del evento"]);
    exit;
}

$db = new Database();
$conn = $db->connect();

// Verificar que el alumno existe
$stmtAlumno = $conn->prepare("SELECT fecha_nacimiento FROM alumno WHERE dni_nif = ?");
$stmtAlumno->bind_param("s", $alumno_dni_nif);
$stmtAlumno->execute();
$resultAlumno = $stmtAlumno->get_result();
if ($resultAlumno->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["error" => "Alumno no encontrado"]);
    exit;
}
$fecha_nacimiento = $resultAlumno->fetch_assoc()['fecha_nacimiento'];

// Verificar que el evento existe
$stmtEvento = $conn->prepare("
    SELECT fecha, fecha_inscripcion, edad_min, edad_max 
    FROM evento 
    WHERE id_evento = ?
");
$stmtEvento->bind_param("i", $evento_id);
$stmtEvento->execute();
$resultEvento = $stmtEvento->get_result();
if ($resultEvento->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["error" => "Evento no encontrado"]);
    exit;
}
$evento = $resultEvento->fetch_assoc();

// Comprobar edad
$fecha_nac_obj = new DateTime($fecha_nacimiento);
$hoy = new DateTime();
$edad = $fecha_nac_obj->diff($hoy)->y;

if (($evento['edad_min'] !== null && $edad < $evento['edad_min']) ||
    ($evento['edad_max'] !== null && $edad > $evento['edad_max'])) {
    http_response_code(400);
    echo json_encode(["error" => "El alumno no cumple los requisitos de edad para este evento"]);
    exit;
}

// Comprobar fecha límite de inscripción
$fecha_limite = $evento['fecha_inscripcion'];
if ($fecha_limite !== null && $hoy > new DateTime($fecha_limite)) {
    http_response_code(400);
    echo json_encode(["error" => "La fecha límite de inscripción ha pasado"]);
    exit;
}

// Insertar inscripción
$stmtInscripcion = $conn->prepare("
    INSERT INTO alumnos_evento (alumno_dni_nif, evento_id) VALUES (?, ?)
");
$stmtInscripcion->bind_param("si", $alumno_dni_nif, $evento_id);
if ($stmtInscripcion->execute()) {
    echo json_encode(["status" => "ok", "message" => "Inscripción realizada correctamente"]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "No se pudo realizar la inscripción"]);
}
