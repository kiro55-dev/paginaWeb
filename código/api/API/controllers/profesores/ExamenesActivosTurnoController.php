<?php
require_once __DIR__ . "/../config/database.php";

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$turno_id = $data['turno_id'] ?? null;

if (!$turno_id) {
    http_response_code(400);
    echo json_encode(["error" => "Se requiere el id del turno"]);
    exit;
}

$db = new Database();
$conn = $db->connect();

/*
    1️⃣ Obtener el arte marcial del turno
*/
$stmtTurno = $conn->prepare("
    SELECT tipo_arte_marcial_id
    FROM turno
    WHERE id_turno = ?
");
$stmtTurno->bind_param("i", $turno_id);
$stmtTurno->execute();
$resultTurno = $stmtTurno->get_result();

if ($resultTurno->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["error" => "Turno no encontrado"]);
    exit;
}

$arte_marcial_id = $resultTurno->fetch_assoc()['tipo_arte_marcial_id'];

/*
    2️⃣ Obtener exámenes activos del arte marcial
    ⚠️ Activo = fecha > HOY
*/
$stmt = $conn->prepare("
    SELECT 
        e.fecha,
        e.titulo,
        g.nombre AS gimnasio
    FROM examen e
    INNER JOIN gimnasio g ON g.id_gimnasio = e.gimnasio_id
    INNER JOIN arte_marcial am ON am.id_arte_marcial = ?
    WHERE e.fecha > CURDATE()
    ORDER BY e.fecha ASC
");

$stmt->bind_param("i", $arte_marcial_id);
$stmt->execute();
$result = $stmt->get_result();

$examenes = [];
while ($row = $result->fetch_assoc()) {
    $examenes[] = [
        "fecha" => $row['fecha'],
        "titulo" => $row['titulo'],
        "gimnasio" => $row['gimnasio']
    ];
}

echo json_encode([
    "status" => "ok",
    "examenes" => $examenes
]);
