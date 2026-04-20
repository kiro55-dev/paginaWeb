<?php
require_once __DIR__ . "/../config/database.php";

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

// Datos obligatorios
$correo_cuenta = trim($data['correo_cuenta'] ?? '');
$datos_facturacion_id = intval($data['datos_facturacion_id'] ?? 0);
$turnos_ids = $data['turnos_ids'] ?? []; // array de turnos a pagar
$importe_total = floatval($data['importe_total'] ?? 0);

if (!$correo_cuenta || !$datos_facturacion_id || !is_array($turnos_ids) || empty($turnos_ids)) {
    http_response_code(400);
    echo json_encode(["error" => "Faltan datos obligatorios o no hay turnos seleccionados"]);
    exit;
}

$db = new Database();
$conn = $db->connect();
$conn->begin_transaction();

try {
    // 1️⃣ Crear registro en historico_pago
    $stmtPago = $conn->prepare("
        INSERT INTO historico_pago (importe, fecha, datos_facturacion_id, cuenta_correo)
        VALUES (?, NOW(), ?, ?)
    ");
    $stmtPago->bind_param("dis", $importe_total, $datos_facturacion_id, $correo_cuenta);
    $stmtPago->execute();
    $historico_pago_id = $conn->insert_id;
    $stmtPago->close();

    // 2️⃣ Marcar alumnos_turno como pagados
    $placeholders = implode(',', array_fill(0, count($turnos_ids), '?'));
    $typesTurnos = str_repeat('i', count($turnos_ids));

    $stmtTurnos = $conn->prepare("
        UPDATE alumnos_turno
        SET pagado = 1
        WHERE turno_id IN ($placeholders)
    ");

    // bind_param requiere referencias
    $bind_names = [];
    $bind_names[] = $typesTurnos;
    foreach ($turnos_ids as $key => $value) {
        $bind_name = 'bind' . $key;
        $$bind_name = $value;
        $bind_names[] = &$$bind_name;
    }

    call_user_func_array([$stmtTurnos, 'bind_param'], $bind_names);
    $stmtTurnos->execute();
    $stmtTurnos->close();

    // 3️⃣ Eliminar pagos pendientes
    $typesPagos = str_repeat('i', count($turnos_ids)) . 's';
    $paramsPagos = $turnos_ids;
    $paramsPagos[] = $correo_cuenta;

    $stmtPagosPendientes = $conn->prepare("
        DELETE FROM pago_pendiente
        WHERE turno_id IN ($placeholders) AND correo = ?
    ");

    $bind_names = [];
    $bind_names[] = $typesPagos;
    foreach ($paramsPagos as $key => $value) {
        $bind_name = 'bind' . $key;
        $$bind_name = $value;
        $bind_names[] = &$$bind_name;
    }

    call_user_func_array([$stmtPagosPendientes, 'bind_param'], $bind_names);
    $stmtPagosPendientes->execute();
    $stmtPagosPendientes->close();

    $conn->commit();

    echo json_encode([
        "status" => "ok",
        "message" => "Pago confirmado correctamente",
        "historico_pago_id" => $historico_pago_id,
        "turnos_pagados" => $turnos_ids
    ]);

} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500);
    echo json_encode([
        "error" => "Error al confirmar el pago"
    ]);
}

$conn->close();
exit;
