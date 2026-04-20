<?php
require_once __DIR__ . "/../config/database.php";

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$alumno_dni_nif = trim($data['alumno_dni_nif'] ?? '');
$turno_id = $data['turno_id'] ?? null;

if (!$alumno_dni_nif || !$turno_id) {
    http_response_code(400);
    echo json_encode(["error" => "Se requiere el DNI/NIF del alumno y el turno"]);
    exit;
}

$db = new Database();
$conn = $db->connect();

// Obtenemos el gimnasio asociado al turno
$stmtGimnasio = $conn->prepare("SELECT gimnasio_id FROM turno WHERE id_turno = ?");
$stmtGimnasio->bind_param("i", $turno_id);
$stmtGimnasio->execute();
$resultGimnasio = $stmtGimnasio->get_result();

if ($resultGimnasio->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["error" => "Turno no encontrado"]);
    exit;
}

$gimnasio_id = $resultGimnasio->fetch_assoc()['gimnasio_id'];

// Obtenemos exámenes del gimnasio en los que el alumno esté inscrito
$stmt = $conn->prepare("
    SELECT e.fecha, e.titulo, e.gimnasio_id
    FROM examen e
    INNER JOIN alumnos_examen ae ON e.fecha = ae.fecha_examen
    INNER JOIN turno t ON t.gimnasio_id = e.gimnasio_id
    WHERE ae.alumno_dni_nif = ? AND t.id_turno = ?
    ORDER BY e.fecha ASC
");
$stmt->bind_param("si", $alumno_dni_nif, $turno_id);
$stmt->execute();
$result = $stmt->get_result();

$examenes = [];
while ($row = $result->fetch_assoc()) {
    $examenes[] = [
        "fecha" => $row['fecha'],
        "titulo" => $row['titulo'],
        "gimnasio_id" => $row['gimnasio_id']
    ];
}

echo json_encode([
    "status" => "ok",
    "examenes" => $examenes
]);
