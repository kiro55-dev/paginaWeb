<?php
require_once __DIR__ . "/../config/database.php";

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

$correo = trim($data['correo'] ?? '');
$google_sync = $data['google_calendar_sync'] ?? null;

if (!$correo || $google_sync === null) {
    http_response_code(400);
    echo json_encode(["error" => "Datos incompletos"]);
    exit;
}

$google_sync = $google_sync ? 1 : 0;

$db = new Database();
$conn = $db->connect();

// Comprobar que la cuenta existe
$stmtCheck = $conn->prepare("SELECT correo FROM cuenta WHERE correo = ?");
$stmtCheck->bind_param("s", $correo);
$stmtCheck->execute();

if ($stmtCheck->get_result()->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["error" => "Cuenta no encontrada"]);
    exit;
}

// Actualizar sincronización
$stmt = $conn->prepare("
    UPDATE cuenta 
    SET google_calendar_sync = ? 
    WHERE correo = ?
");
$stmt->bind_param("is", $google_sync, $correo);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "ok",
        "google_calendar_sync" => (bool)$google_sync
    ]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "No se pudo actualizar la sincronización"]);
}
