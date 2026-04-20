<?php
require_once __DIR__ . "/../config/database.php";

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$pagos_ids = $data['pagos_pendientes_ids'] ?? [];

if (!is_array($pagos_ids) || empty($pagos_ids)) {
    http_response_code(400);
    echo json_encode(["error" => "No se han indicado pagos pendientes"]);
    exit;
}

$db = new Database();
$conn = $db->connect();

/*
  Construimos placeholders dinámicos (?, ?, ?, ...)
*/
$placeholders = implode(',', array_fill(0, count($pagos_ids), '?'));
$types = str_repeat('i', count($pagos_ids));

$stmt = $conn->prepare("
    DELETE FROM pagos_pendientes
    WHERE id_pago_pendiente IN ($placeholders)
");

$stmt->bind_param($types, ...$pagos_ids);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "ok",
        "message" => "Pagos confirmados correctamente",
        "pagos_eliminados" => $stmt->affected_rows
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "error" => "Error al confirmar el pago"
    ]);
}
