<?php
require_once __DIR__ . "/../config/database.php";

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

$alumno_dni_nif = trim($data['alumno_dni_nif'] ?? '');
$turno_id = trim($data['turno_id'] ?? '');

if (!$alumno_dni_nif || !$turno_id) {
    http_response_code(400);
    echo json_encode(["error" => "Se requiere el DNI del alumno y el ID del turno"]);
    exit;
}

$db = new Database();
$conn = $db->connect();

// Comprobar que el alumno está en ese turno
$stmtCheck = $conn->prepare("
    SELECT * 
    FROM alumnos_turno 
    WHERE alumno_dni_nif = ? AND turno_id = ?
");
$stmtCheck->bind_param("si", $alumno_dni_nif, $turno_id);
$stmtCheck->execute();
$resultCheck = $stmtCheck->get_result();

if ($resultCheck->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["error" => "El alumno no está inscrito en ese turno"]);
    exit;
}

// Eliminar al alumno del turno
$stmtDelete = $conn->prepare("
    DELETE FROM alumnos_turno 
    WHERE alumno_dni_nif = ? AND turno_id = ?
");
$stmtDelete->bind_param("si", $alumno_dni_nif, $turno_id);

if ($stmtDelete->execute()) {
    echo json_encode([
        "status" => "ok",
        "message" => "Alumno eliminado del turno correctamente"
    ]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Error al eliminar al alumno del turno"]);
}
