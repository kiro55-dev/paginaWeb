<?php
require_once __DIR__ . "/../config/database.php";

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

$correo = trim($data['correo'] ?? '');
$contrasena_antigua = $data['contrasena_antigua'] ?? '';
$contrasena1 = $data['contrasena_nueva'] ?? '';
$contrasena2 = $data['contrasena_nueva_2'] ?? '';

// Validaciones básicas
if (!$correo || !$contrasena_antigua || !$contrasena1 || !$contrasena2) {
    http_response_code(400);
    echo json_encode(["error" => "Todos los campos son obligatorios"]);
    exit;
}

// Coincidencia
if ($contrasena1 !== $contrasena2) {
    http_response_code(400);
    echo json_encode(["error" => "Las contraseñas nuevas no coinciden"]);
    exit;
}

// Complejidad
if (!preg_match('/^(?=.*[A-Z])(?=.*\d).{6,}$/', $contrasena1)) {
    http_response_code(400);
    echo json_encode([
        "error" => "La contraseña debe tener al menos 6 caracteres, una mayúscula y un número"
    ]);
    exit;
}

$db = new Database();
$conn = $db->connect();

// Comprobar que la cuenta existe y obtener la contraseña actual
$stmtCheck = $conn->prepare("SELECT contrasena FROM cuenta WHERE correo = ?");
$stmtCheck->bind_param("s", $correo);
$stmtCheck->execute();
$result = $stmtCheck->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["error" => "Cuenta no encontrada"]);
    exit;
}

$cuenta = $result->fetch_assoc();

// Verificar la contraseña antigua
if (!password_verify($contrasena_antigua, $cuenta['contrasena'])) {
    http_response_code(401);
    echo json_encode(["error" => "La contraseña antigua no coincide"]);
    exit;
}

// Hash de la nueva contraseña
$hash = password_hash($contrasena1, PASSWORD_DEFAULT);

// Actualizar contraseña
$stmtUpdate = $conn->prepare("UPDATE cuenta SET contrasena = ? WHERE correo = ?");
$stmtUpdate->bind_param("ss", $hash, $correo);

if ($stmtUpdate->execute()) {
    echo json_encode([
        "status" => "ok",
        "message" => "Contraseña actualizada correctamente"
    ]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Error al actualizar la contraseña"]);
}
