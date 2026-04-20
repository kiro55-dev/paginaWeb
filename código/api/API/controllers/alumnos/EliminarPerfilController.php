<?php
require_once __DIR__ . "/../config/database.php";

$data = json_decode(file_get_contents("php://input"), true);
$perfil_id = trim($data['perfil_id'] ?? '');

if (!$perfil_id) {
    http_response_code(400);
    echo json_encode(["error" => "Se requiere el ID del perfil"]);
    exit;
}

$db = new Database();
$conn = $db->connect();

// Obtener el correo de la cuenta asociada al perfil
$stmt = $conn->prepare("SELECT correo_cuenta FROM alumno WHERE dni_nif = ?");
$stmt->bind_param("s", $perfil_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["error" => "Perfil no encontrado"]);
    exit;
}

$usuario = $result->fetch_assoc();
$correo_cuenta = $usuario['correo_cuenta'];

// Eliminar el perfil del alumno
$stmtDel = $conn->prepare("DELETE FROM alumno WHERE dni_nif = ?");
$stmtDel->bind_param("s", $perfil_id);

if (!$stmtDel->execute()) {
    http_response_code(500);
    echo json_encode(["error" => "No se pudo eliminar el perfil"]);
    exit;
}

// Comprobar si quedan más perfiles asociados a la cuenta
$stmtCheck = $conn->prepare("SELECT COUNT(*) AS total FROM alumno WHERE correo_cuenta = ?");
$stmtCheck->bind_param("s", $correo_cuenta);
$stmtCheck->execute();
$resultCheck = $stmtCheck->get_result();
$total = $resultCheck->fetch_assoc()['total'];

// Si no queda ninguno, dejar la cuenta inactiva
if ($total == 0) {
    $stmtInactivar = $conn->prepare("UPDATE cuenta SET activa = 0 WHERE correo = ?");
    $stmtInactivar->bind_param("s", $correo_cuenta);
    $stmtInactivar->execute();
}

echo json_encode(["status" => "ok", "message" => "Perfil eliminado correctamente"]);
