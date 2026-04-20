<?php
require_once __DIR__ . "/../config/database.php";

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

$turno_id = $data['turno_id'] ?? null;
$alumnos = $data['alumnos'] ?? [];

if (!$turno_id || !is_array($alumnos) || empty($alumnos)) {
    http_response_code(400);
    echo json_encode([
        "error" => "Se requiere el ID del turno y una lista de alumnos"
    ]);
    exit;
}

$db = new Database();
$conn = $db->connect();

/* ===============================
   Comprobar que el turno existe
   =============================== */
$stmtTurno = $conn->prepare("
    SELECT id_turno 
    FROM turno 
    WHERE id_turno = ?
");
$stmtTurno->bind_param("i", $turno_id);
$stmtTurno->execute();
$resultTurno = $stmtTurno->get_result();

if ($resultTurno->num_rows === 0) {
    http_response_code(404);
    echo json_encode([
        "error" => "El turno no existe"
    ]);
    exit;
}

/* ===============================
   Preparar sentencias
   =============================== */
$stmtCheck = $conn->prepare("
    SELECT 1
    FROM alumnos_turno
    WHERE alumno_dni_nif = ? AND turno_id = ?
");

$stmtInsert = $conn->prepare("
    INSERT INTO alumnos_turno (alumno_dni_nif, turno_id)
    VALUES (?, ?)
");

$inscritos = [];
$omitidos = [];

foreach ($alumnos as $dni) {
    $dni = trim($dni);
    if ($dni === '') continue;

    // Comprobar si ya está inscrito
    $stmtCheck->bind_param("si", $dni, $turno_id);
    $stmtCheck->execute();
    $resultCheck = $stmtCheck->get_result();

    if ($resultCheck->num_rows > 0) {
        $omitidos[] = $dni;
        continue;
    }

    // Insertar inscripción
    $stmtInsert->bind_param("si", $dni, $turno_id);
    if ($stmtInsert->execute()) {
        $inscritos[] = $dni;
    }
}

/* ===============================
   Respuesta final
   =============================== */
echo json_encode([
    "status" => "ok",
    "turno_id" => $turno_id,
    "alumnos_inscritos" => $inscritos,
    "alumnos_omitidos" => $omitidos
]);
