<?php
// RegistrerController.php
require_once __DIR__ . "/../config/database.php";

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$correo = trim($data['correo'] ?? '');
$correo2 = trim($data['correo2'] ?? '');
$contrasena = $data['contrasena'] ?? '';
$contrasena2 = $data['contrasena2'] ?? '';

// Validaciones
if (!$correo || !$correo2 || !$contrasena || !$contrasena2) {
    http_response_code(400);
    echo json_encode(["error" => "Todos los campos son obligatorios"]);
    exit;
}

if ($correo !== $correo2) {
    http_response_code(400);
    echo json_encode(["error" => "Los correos no coinciden"]);
    exit;
}

if ($contrasena !== $contrasena2) {
    http_response_code(400);
    echo json_encode(["error" => "Las contraseñas no coinciden"]);
    exit;
}

// Contraseña: al menos 6 caracteres, una mayúscula y un número
if (!preg_match('/^(?=.*[A-Z])(?=.*\d).{6,}$/', $contrasena)) {
    http_response_code(400);
    echo json_encode(["error" => "La contraseña debe tener al menos 6 caracteres, una mayúscula y un número"]);
    exit;
}

$db = new Database();
$conn = $db->connect();

// Verificar si el correo ya existe
$stmtCheck = $conn->prepare("SELECT correo FROM cuenta WHERE correo = ?");
$stmtCheck->bind_param("s", $correo);
$stmtCheck->execute();
$resultCheck = $stmtCheck->get_result();
if ($resultCheck->num_rows > 0) {
    http_response_code(400);
    echo json_encode(["error" => "Correo ya registrado"]);
    exit;
}

// Insertar nueva cuenta
$hash = password_hash($contrasena, PASSWORD_DEFAULT);
$stmt = $conn->prepare("
    INSERT INTO cuenta (correo, contrasena, google_calendar, fotos, notificaciones) 
    VALUES (?, ?, 0, 0, 0)
");
$stmt->bind_param("ss", $correo, $hash);

if ($stmt->execute()) {
    // Devolver el correo para usarlo en el formulario de alumno/profesor
    echo json_encode([
        "status" => "ok",
        "message" => "Cuenta creada correctamente",
        "correo_cuenta" => $correo
    ]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Error al crear la cuenta"]);
}
