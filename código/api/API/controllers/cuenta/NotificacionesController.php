<?php
require_once __DIR__ . "/../config/database.php";

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$correo = trim($data['correo'] ?? '');
$nueva_config = $data['notificaciones'] ?? null; // para actualizar

$db = new Database();
$conn = $db->connect();

// Verificar que la cuenta existe
$stmtCheck = $conn->prepare("SELECT correo, notificaciones FROM cuenta WHERE correo = ?");
$stmtCheck->bind_param("s", $correo);
$stmtCheck->execute();
$result = $stmtCheck->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["error" => "Cuenta no encontrada"]);
    exit;
}

$cuenta = $result->fetch_assoc();

// Actualizar configuración si se proporciona
if ($nueva_config !== null) {
    $stmtUpdate = $conn->prepare("UPDATE cuenta SET notificaciones = ? WHERE correo = ?");
    $stmtUpdate->bind_param("is", $nueva_config, $correo);
    $stmtUpdate->execute();
    $cuenta['notificaciones'] = $nueva_config;
}

// Obtener todas las opciones de la tabla tipo_notificaciones
$resultOpciones = $conn->query("SELECT id_tipo_notificacion, descripcion FROM tipo_notificaciones");
$opciones = [];
while ($row = $resultOpciones->fetch_assoc()) {
    $opciones[] = [
        "id" => $row['id_tipo_notificacion'],
        "descripcion" => $row['descripcion']
    ];
}

echo json_encode([
    "status" => "ok",
    "notificaciones_actual" => $cuenta['notificaciones'],
    "opciones" => $opciones
]);
