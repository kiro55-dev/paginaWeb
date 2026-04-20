<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$correo_cuenta = trim($data['correo_cuenta'] ?? '');

if (!$correo_cuenta) {
    http_response_code(400);
    echo json_encode(["error" => "Se requiere el correo de la cuenta"]);
    exit;
}

$db = new Database();
$conn = $db->connect();

// Actualizar la cuenta a inactiva
$stmt = $conn->prepare("UPDATE cuenta SET activa = 0 WHERE correo = ?");
$stmt->bind_param("s", $correo_cuenta);

if ($stmt->execute()) {
    echo json_encode(["status" => "ok", "message" => "Cuenta desactivada correctamente"]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "No se pudo desactivar la cuenta"]);
}
