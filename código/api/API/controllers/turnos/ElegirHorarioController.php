<?php
require_once __DIR__ . "/../config/database.php";

$data = json_decode(file_get_contents("php://input"), true);
$turno_id = $data['turno_id'] ?? null;
if (!$turno_id) {
    http_response_code(400);
    echo json_encode(["error"=>"Debe indicar el turno"]);
    exit;
}

$db = new Database();
$conn = $db->connect();

$stmt = $conn->prepare("SELECT h.id_horario, h.hora_comienzo, h.hora_fin 
    FROM horario h 
    JOIN turno t ON t.horario_id = h.id_horario
    WHERE t.id_turno = ?");
$stmt->bind_param("i", $turno_id);
$stmt->execute();
$result = $stmt->get_result();
$horarios = [];
while($row = $result->fetch_assoc()){
    $horarios[] = $row;
}

echo json_encode(["status"=>"ok","horarios"=>$horarios]);
