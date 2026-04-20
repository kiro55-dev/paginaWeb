<?php
require_once __DIR__ . "/../config/database.php";

header('Content-Type: application/json');

// Leer datos JSON
$data = json_decode(file_get_contents("php://input"), true);

// Obtener parámetros
$alumno_dni_nif = trim($data['alumno_dni_nif'] ?? '');
$evento_id = trim($data['evento_id'] ?? '');

// Validación básica
if (!$alumno_dni_nif || !$evento_id) {
    http_response_code(400);
    echo json_encode([
        "error" => "Se requiere el DNI del alumno y el ID del evento"
    ]);
    exit;
}

// Conexión BD
$db = new Database();
$conn = $db->connect();

// Comprobar que el alumno está inscrito en el evento
$stmtCheck = $conn->prepare("
    SELECT 1
    FROM alumnos_inscritos
    WHERE alumno_dni_nif = ? AND evento_id = ?
");
$stmtCheck->bind_param("si", $alumno_dni_nif, $evento_id);
$stmtCheck->execute();
$resultCheck = $stmtCheck->get_result();

if ($resultCheck->num_rows === 0) {
    http_response_code(404);
    echo json_encode([
        "error" => "El alumno no está inscrito en este evento"
    ]);
    exit;
}

// Eliminar al alumno del evento
$stmtDelete = $conn->prepare("
    DELETE FROM alumnos_inscritos
    WHERE alumno_dni_nif = ? AND evento_id = ?
");
$stmtDelete->bind_param("si", $alumno_dni_nif, $evento_id);

if ($stmtDelete->execute()) {
    echo json_encode([
        "status" => "ok",
        "message" => "Alumno eliminado del evento correctamente"
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "error" => "Error al eliminar al alumno del evento"
    ]);
}
