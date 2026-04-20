<?php
require_once __DIR__ . "/../config/database.php";

$data = json_decode(file_get_contents("php://input"), true);
$telefono = trim($data['telefono'] ?? '');
if (!$telefono) {
    http_response_code(400);
    echo json_encode(["error" => "Debe proporcionar un número de teléfono"]);
    exit;
}

$db = new Database();
$conn = $db->connect();

// Alumno
$stmt = $conn->prepare("SELECT dni_nif, nombre FROM alumno WHERE telefono = ?");
$stmt->bind_param("i", $telefono);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    echo json_encode(["status"=>"ok","tipo"=>"alumno","usuario"=>$result->fetch_assoc()]);
    exit;
}

// Tutor
$stmt = $conn->prepare("SELECT dni_nif, nombre FROM tutor WHERE telefono = ?");
$stmt->bind_param("i", $telefono);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    echo json_encode(["status"=>"ok","tipo"=>"tutor","usuario"=>$result->fetch_assoc()]);
    exit;
}

http_response_code(404);
echo json_encode(["error"=>"Número no encontrado"]);
