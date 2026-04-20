<?php
require_once __DIR__ . "/../config/database.php";

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$correo = trim($data['correo'] ?? '');

if (!$correo) {
    http_response_code(400);
    echo json_encode(["error" => "Debe proporcionar el correo de la cuenta"]);
    exit;
}

$db = new Database();
$conn = $db->connect();

$stmt = $conn->prepare("
    SELECT 
        correo,
        notificaciones,
        fotos,
        google_calendar,
        activa
    FROM cuenta
    WHERE correo = ?
");
$stmt->bind_param("s", $correo);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["error" => "Cuenta no encontrada"]);
    exit;
}

$cuenta = $result->fetch_assoc();

echo json_encode([
    "status" => "ok",
    "configuracion" => [
        "correo" => $cuenta['correo'],
        "notificaciones" => (bool)$cuenta['notificaciones'],
        "fotos" => (bool)$cuenta['fotos'],
        "google_calendar" => (bool)$cuenta['google_calendar'],
        "activa" => (bool)$cuenta['activa']
    ]
]);
