<?php
require_once __DIR__ . "/../config/database.php";

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

$evento_id = $data['evento_id'] ?? null;
$alumnos = $data['alumnos'] ?? [];

if (!$evento_id || !is_array($alumnos) || empty($alumnos)) {
    http_response_code(400);
    echo json_encode([
        "error" => "Se requiere el ID del evento y una lista de alumnos"
    ]);
    exit;
}

$db = new Database();
$conn = $db->connect();

/* ===============================
   Comprobar que el evento existe
   =============================== */
$stmtEvento = $conn->prepare("
    SELECT id_evento 
    FROM evento 
    WHERE id_evento = ?
");
$stmtEvento->bind_param("i", $evento_id);
$stmtEvento->execute();
$resultEvento = $stmtEvento->get_result();

if ($resultEvento->num_rows === 0) {
    http_response_code(404);
    echo json_encode([
        "error" => "El evento no existe"
    ]);
    exit;
}

/* ===============================
   Preparar sentencias
   =============================== */
$stmtCheck = $conn->prepare("
    SELECT 1
    FROM alumnos_inscritos
    WHERE alumno_dni_nif = ? AND evento_id = ?
");

$stmtInsert = $conn->prepare("
    INSERT INTO alumnos_inscritos (alumno_dni_nif, evento_id)
    VALUES (?, ?)
");

$inscritos = [];
$omitidos = [];

foreach ($alumnos as $dni) {
    $dni = trim($dni);
    if ($dni === '') continue;

    // Comprobar si ya está inscrito
    $stmtCheck->bind_param("si", $dni, $evento_id);
    $stmtCheck->execute();
    $resultCheck = $stmtCheck->get_result();

    if ($resultCheck->num_rows > 0) {
        $omitidos[] = $dni;
        continue;
    }

    // Insertar inscripción
    $stmtInsert->bind_param("si", $dni, $evento_id);
    if ($stmtInsert->execute()) {
        $inscritos[] = $dni;
    }
}

/* ===============================
   Respuesta final
   =============================== */
echo json_encode([
    "status" => "ok",
    "evento_id" => $evento_id,
    "alumnos_inscritos" => $inscritos,
    "alumnos_omitidos" => $omitidos
]);
