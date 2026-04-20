<?php
require_once __DIR__ . "/../api/conexion.php"; // Asegúrate de que la ruta a conexion.php es correcta

$data = json_decode(file_get_contents("php://input"), true);
$alumno_dni_nif = trim($data['alumno_dni_nif'] ?? '');

if (!$alumno_dni_nif) {
    http_response_code(400);
    echo json_encode(["error" => "Se requiere el DNI/NIF del alumno"]);
    exit;
}

$db = new Database();
$conn = $db->connect();

// --- CAMBIO CLAVE AQUÍ ---
// En lugar de buscar en 'alumnos_turno', buscamos en 'pago_pendiente'.
// Y hacemos un truco: seleccionamos 'pp.id_pago_pendiente' pero lo llamamos 'id_turno'.
// Así tu JavaScript se cree que es el ID del turno, pero en realidad lleva el ID del recibo que hay que borrar.

$stmt = $conn->prepare("
    SELECT 
        pp.id_pago_pendiente AS id_turno, 
        t.precio, 
        COALESCE(am.nombre, 'Actividad') AS tipo_turno, 
        COALESCE(s.nombre, 'General') AS sede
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
        "id_turno" => $row['id_turno'], // Aquí viaja el id_pago_pendiente disfrazado
        "precio" => $row['precio'],
        "tipo_turno" => $row['tipo_turno'],
        "sede" => $row['sede']
    ];
}

echo json_encode(["status" => "ok", "turnos" => $turnos]);
?>