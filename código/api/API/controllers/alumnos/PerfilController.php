<?php
require_once __DIR__ . "/../config/database.php";

$data = json_decode(file_get_contents("php://input"), true);
$correo_cuenta = trim($data['correo'] ?? '');

if (!$correo_cuenta) {
    http_response_code(400);
    echo json_encode(["error" => "Debe proporcionar el correo de la cuenta"]);
    exit;
}

$db = new Database();
$conn = $db->connect();

$perfiles = [];

// Obtener alumnos asociados
$stmtAlumno = $conn->prepare("SELECT dni_nif, nombre, apellidos, foto_perfil_url_alumno FROM alumno WHERE correo_cuenta = ?");
$stmtAlumno->bind_param("s", $correo_cuenta);
$stmtAlumno->execute();
$resultAlumno = $stmtAlumno->get_result();

while ($row = $resultAlumno->fetch_assoc()) {
    $perfiles[] = [
        "id" => $row['dni_nif'],
        "nombre" => $row['nombre'] . " " . $row['apellidos'],
        "foto" => $row['foto_perfil_url_alumno'], // URL de la foto corregido
        "tipo" => "alumno"
    ];
}

// Obtener profesores asociados
$stmtProfesor = $conn->prepare("SELECT dni_nif, nombre, apellidos, foto_perfil_url_profesor FROM profesor WHERE id_cuenta = ?");
$stmtProfesor->bind_param("s", $correo_cuenta);
$stmtProfesor->execute();
$resultProfesor = $stmtProfesor->get_result();

while ($row = $resultProfesor->fetch_assoc()) {
    $perfiles[] = [
        "id" => $row['dni_nif'],
        "nombre" => $row['nombre'] . " " . $row['apellidos'],
        "foto" => $row['foto_perfil_url_profesor'], // URL de la foto corregido
        "tipo" => "profesor"
    ];
}

echo json_encode(["status" => "ok", "perfiles" => $perfiles]);
