<?php
require_once __DIR__ . "/../config/database.php";

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

$evento_id = $data['evento_id'] ?? null;

if (!$evento_id) {
    http_response_code(400);
    echo json_encode(["error" => "Se requiere el ID del evento"]);
    exit;
}

$db = new Database();
$conn = $db->connect();

/* ===============================
   Comprobar que el evento existe
   =============================== */
$stmtEvento = $conn->prepare("
    SELECT id_evento, titulo 
    FROM evento 
    WHERE id_evento = ?
");
$stmtEvento->bind_param("i", $evento_id);
$stmtEvento->execute();
$resultEvento = $stmtEvento->get_result();

if ($resultEvento->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["error" => "El evento no existe"]);
    exit;
}

/* ===============================
   Obtener profesores asociados
   =============================== */
$stmtProfesores = $conn->prepare("
    SELECT p.dni_nif, p.nombre, p.apellidos, p.correo, p.foto_perfil_url_profesor
    FROM lista_profesores_evento lpe
    JOIN profesor p ON lpe.profesor_id = p.dni_nif
    WHERE lpe.evento_id = ?
");
$stmtProfesores->bind_param("i", $evento_id);
$stmtProfesores->execute();
$resultProfesores = $stmtProfesores->get_result();

$profesores = [];

while ($row = $resultProfesores->fetch_assoc()) {
    $profesores[] = $row;
}

/* ===============================
   Respuesta
   =============================== */
echo json_encode([
    "status" => "ok",
    "evento_id" => $evento_id,
    "profesores" => $profesores
]);
