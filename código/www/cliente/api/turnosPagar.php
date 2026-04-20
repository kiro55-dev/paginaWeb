<?php
require_once __DIR__ . "/../api/conexion.php";

$data = json_decode(file_get_contents("php://input"), true);
$alumno_dni_nif = trim($data['alumno_dni_nif'] ?? '');

if (!$alumno_dni_nif) {
    http_response_code(400);
    echo json_encode(["error" => "Se requiere el DNI/NIF del alumno"]);
    exit;
}

// Seleccionamos el ID de la tabla pago_pendiente específicamente
$stmt = $conn->prepare("
    SELECT 
        pp.id_pago_pendiente, 
        t.precio, 
        am.nombre AS tipo_turno, 
        s.nombre AS sede
    FROM pago_pendiente pp
    INNER JOIN turno t ON pp.turno_id = t.id_turno
    LEFT JOIN arte_marcial am ON t.tipo_arte_marcial_id = am.id_arte_marcial
    LEFT JOIN sede s ON t.sede_id = s.id_sede
    WHERE pp.alumno_dni_nif = ?
");

$stmt->bind_param("s", $alumno_dni_nif);
$stmt->execute();
$result = $stmt->get_result();

$turnos = [];
while ($row = $result->fetch_assoc()) {
    $turnos[] = [
        "id_pago_pendiente" => $row['id_pago_pendiente'], // Este es el ID que necesitas
        "precio" => $row['precio'],
        "tipo_turno" => $row['tipo_turno'],
        "sede" => $row['sede']
    ];
}

echo json_encode(["status" => "ok", "turnos" => $turnos]);