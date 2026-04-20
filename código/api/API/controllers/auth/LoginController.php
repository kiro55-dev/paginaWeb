<?php
require_once __DIR__ . "/../config/database.php";

$data = json_decode(file_get_contents("php://input"), true);
$correo = trim($data['correo'] ?? '');
$contrasena = $data['contrasena'] ?? '';

if (!$correo || !$contrasena) {
    http_response_code(400);
    echo json_encode(["error" => "Todos los campos son obligatorios"]);
    exit;
}

$db = new Database();
$conn = $db->connect();

$stmt = $conn->prepare("SELECT correo, contrasena, activa FROM cuenta WHERE correo = ?");
$stmt->bind_param("s", $correo);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["error" => "Cuenta no encontrada"]);
    exit;
}

$cuenta = $result->fetch_assoc();
if (!$cuenta['activa']) {
    http_response_code(403);
    echo json_encode(["error" => "Cuenta no activa"]);
    exit;
}

if (!password_verify($contrasena, $cuenta['contrasena'])) {
    http_response_code(401);
    echo json_encode(["error" => "Contraseña incorrecta"]);
    exit;
}

echo json_encode(["status" => "ok", "message" => "Login correcto"]);
