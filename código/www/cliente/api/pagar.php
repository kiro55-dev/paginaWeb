<?php
// pagar.php (o la sección correspondiente en tu API)

header('Content-Type: application/json');
require_once __DIR__ . "/../api/conexion.php"; 

try {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    // Validamos que lleguen los IDs
    if (!isset($data['ids_pagos']) || !is_array($data['ids_pagos'])) {
        echo json_encode(["success" => false, "error" => "No se recibieron IDs de pagos."]);
        exit;
    }

    $conn->begin_transaction();

    // Consulta 1: Actualiza alumnos_turno basándose en la relación con pago_pendiente
    // Usamos un JOIN para encontrar la fila exacta de alumno/turno que corresponde al ID de deuda
    $sql_update = "UPDATE alumnos_turno at
                   INNER JOIN pago_pendiente pp ON at.alumno_dni_nif = pp.alumno_dni_nif 
                   AND at.turno_id = pp.turno_id
                   SET at.pagado = 1
                   WHERE pp.id_pago_pendiente = ?";

    // Consulta 2: Elimina la deuda pendiente
    $sql_delete = "DELETE FROM pago_pendiente WHERE id_pago_pendiente = ?";

    $stmt_update = $conn->prepare($sql_update);
    $stmt_delete = $conn->prepare($sql_delete);

    $total_procesados = 0;

    foreach ($data['ids_pagos'] as $id_pago) {
        $id_pago = intval($id_pago);

        // Ejecutar Actualización
        $stmt_update->bind_param("i", $id_pago);
        $stmt_update->execute();
        
        // Ejecutar Eliminación
        $stmt_delete->bind_param("i", $id_pago);
        $stmt_delete->execute();

        if ($stmt_delete->affected_rows > 0) {
            $total_procesados++;
        }
    }

    $conn->commit();

    echo json_encode([
        "success" => true, 
        "mensaje" => "Pago registrado correctamente",
        "cantidad_items" => $total_procesados
    ]);

} catch (Exception $e) {
    if (isset($conn)) $conn->rollback();
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}