<?php
require_once __DIR__ . "/../config/database.php";

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$correo = trim($data['correo'] ?? '');
$nueva_privacidad = isset($data['fotos']) ? (int)$data['fotos'] : null; // 1 = mostrar, 0 = no mostrar

$db = new Database();
$conn = $db->connect();

// Verificar que la cuenta existe
$stmtCheck = $conn->prepare("SELECT correo, fotos FROM cuenta WHERE correo = ?");
$stmtCheck->bind_param("s", $correo);
$stmtCheck->execute();
$result = $stmtCheck->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["error" => "Cuenta no encontrada"]);
    exit;
}

$cuenta = $result->fetch_assoc();

// Actualizar si se envía la nueva opción
if ($nueva_privacidad !== null) {
    $stmtUpdate = $conn->prepare("UPDATE cuenta SET fotos = ? WHERE correo = ?");
    $stmtUpdate->bind_param("is", $nueva_privacidad, $correo);
    $stmtUpdate->execute();
    $cuenta['fotos'] = $nueva_privacidad;
}

echo json_encode([
    "status" => "ok",
    "privacidad_actual" => (bool)$cuenta['fotos'],
    "opciones" => [
        ["valor" => 1, "descripcion" => "Salir en fotos"],
        ["valor" => 0, "descripcion" => "No salir en fotos"]
    ]
]);
