<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

$correo_actual   = trim($data['correo_actual'] ?? '');
$correo_nuevo    = trim($data['correo_nuevo'] ?? '');
$correo_nuevo_2  = trim($data['correo_nuevo_2'] ?? '');

if (!$correo_actual || !$correo_nuevo || !$correo_nuevo_2) {
    http_response_code(400);
    echo json_encode(["error" => "Todos los campos son obligatorios"]);
    exit;
}

if ($correo_nuevo !== $correo_nuevo_2) {
    http_response_code(400);
    echo json_encode(["error" => "Los correos nuevos no coinciden"]);
    exit;
}

$db = new Database();
$conn = $db->connect();
$conn->begin_transaction();

try {

    // Comprobar que existe la cuenta actual
    $stmt = $conn->prepare("SELECT correo FROM cuenta WHERE correo = ?");
    $stmt->bind_param("s", $correo_actual);
    $stmt->execute();
    if ($stmt->get_result()->num_rows === 0) {
        throw new Exception("La cuenta no existe");
    }

    // Comprobar que el correo nuevo no esté en uso
    $stmt = $conn->prepare("SELECT correo FROM cuenta WHERE correo = ?");
    $stmt->bind_param("s", $correo_nuevo);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        throw new Exception("El nuevo correo ya está registrado");
    }

    // Actualizar cuenta
    $stmt = $conn->prepare("UPDATE cuenta SET correo = ? WHERE correo = ?");
    $stmt->bind_param("ss", $correo_nuevo, $correo_actual);
    $stmt->execute();

    // Actualizar alumnos
    $stmt = $conn->prepare("UPDATE alumno SET correo_cuenta = ? WHERE correo_cuenta = ?");
    $stmt->bind_param("ss", $correo_nuevo, $correo_actual);
    $stmt->execute();

    // Actualizar profesores
    $stmt = $conn->prepare("UPDATE profesor SET id_cuenta = ? WHERE id_cuenta = ?");
    $stmt->bind_param("ss", $correo_nuevo, $correo_actual);
    $stmt->execute();

    // Actualizar datos facturación
    $stmt = $conn->prepare("UPDATE datos_facturacion SET correo = ? WHERE correo = ?");
    $stmt->bind_param("ss", $correo_nuevo, $correo_actual);
    $stmt->execute();

    // Actualizar histórico pagos
    $stmt = $conn->prepare("UPDATE historico_pago SET cuenta_correo = ? WHERE cuenta_correo = ?");
    $stmt->bind_param("ss", $correo_nuevo, $correo_actual);
    $stmt->execute();

    // Actualizar pagos pendientes
    $stmt = $conn->prepare("UPDATE pago_pendiente SET correo = ? WHERE correo = ?");
    $stmt->bind_param("ss", $correo_nuevo, $correo_actual);
    $stmt->execute();

    $conn->commit();

    echo json_encode([
        "status" => "ok",
        "message" => "Correo actualizado correctamente"
    ]);

} catch (Exception $e) {
    $conn->rollback();
    http_response_code(400);
    echo json_encode(["error" => $e->getMessage()]);
}
