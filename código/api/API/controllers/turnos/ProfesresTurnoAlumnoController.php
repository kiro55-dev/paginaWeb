<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$alumno_dni_nif = trim($data['alumno_dni_nif'] ?? '');

if (!$alumno_dni_nif) {
    http_response_code(400);
    echo json_encode(["error" => "Se requiere el DNI/NIF del alumno"]);
    exit;
}

$db = new Database();
$conn = $db->connect();

$stmt = $conn->prepare("
    SELECT DISTINCT
        p.dni_nif,
        p.nombre,
        p.apellidos,
        p.sexo,
        p.telefono,
        p.foto_perfil_url_profesor
    FROM alumnos_turno at
    INNER JOIN profesores_turno pt 
        ON at.turno_id = pt.turno_id
    INNER JOIN profesor p 
        ON pt.profesor_dni = p.dni_nif
    WHERE at.alumno_dni_nif = ?
");

$stmt->bind_param("s", $alumno_dni_nif);
$stmt->execute();
$result = $stmt->get_result();

$profesores = [];

while ($row = $result->fetch_assoc()) {
    $profesores[] = [
        "dni_nif"    => $row['dni_nif'],
        "nombre"     => $row['nombre'],
        "apellidos"  => $row['apellidos'],
        "sexo"       => $row['sexo'],
        "telefono"   => $row['telefono'],
        "foto_url"   => $row['foto_perfil_url_profesor']
    ];
}

echo json_encode([
    "status" => "ok",
    "profesores" => $profesores
]);
