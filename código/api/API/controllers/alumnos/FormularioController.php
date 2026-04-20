<?php
// FormularioController.php
require_once __DIR__ . "/../config/database.php";

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

// Datos del alumno
$nombre_alumno = trim($data['nombre_alumno'] ?? '');
$apellidos_alumno = trim($data['apellidos_alumno'] ?? '');
$dni_nif_alumno = trim($data['dni_nif_alumno'] ?? '');
$sexo = $data['sexo'] ?? '';
$fecha_nacimiento = $data['fecha_nacimiento'] ?? '';
$telefono_alumno = $data['telefono_alumno'] ?? null;

// Datos del tutor
$nombre_tutor = trim($data['nombre_tutor'] ?? '');
$apellidos_tutor = trim($data['apellidos_tutor'] ?? '');
$dni_nif_tutor = trim($data['dni_nif_tutor'] ?? '');
$telefono_tutor = $data['telefono_tutor'] ?? '';
$correo_tutor = trim($data['correo_tutor'] ?? '');

// Cuenta asociada
$correo_cuenta = trim($data['correo_cuenta'] ?? '');

// Otros campos
$discapacidad = $data['discapacidad'] ?? null;
$enfermedades = $data['enfermedades'] ?? null;
$otro = $data['otro'] ?? null;
$whatsapp = !empty($data['whatsapp']) ? 1 : 0;
$fotos = !empty($data['fotos']) ? 1 : 0;
$terminos = !empty($data['terminos']) ? true : false;

// Validaciones
if (!$nombre_alumno || !$apellidos_alumno || !$dni_nif_alumno || !$sexo || !$fecha_nacimiento || 
    !$nombre_tutor || !$apellidos_tutor || !$dni_nif_tutor || !$telefono_tutor || !$correo_tutor || !$correo_cuenta) {
    http_response_code(400);
    echo json_encode(["error" => "Faltan campos obligatorios"]);
    exit;
}

if (!$terminos) {
    http_response_code(400);
    echo json_encode(["error" => "Debe aceptar los términos y condiciones"]);
    exit;
}

// Validar fecha de nacimiento
$fecha_nac_obj = DateTime::createFromFormat('d/m/Y', $fecha_nacimiento);
if (!$fecha_nac_obj) {
    http_response_code(400);
    echo json_encode(["error" => "Formato de fecha inválido, usar dd/MM/aaaa"]);
    exit;
}

// Conexión a la base de datos
$db = new Database();
$conn = $db->connect();

// Insertar tutor si no existe
$stmtTutor = $conn->prepare("INSERT IGNORE INTO tutor (dni_nif, correo, nombre, apellidos, telefono) VALUES (?, ?, ?, ?, ?)");
$stmtTutor->bind_param("ssssi", $dni_nif_tutor, $correo_tutor, $nombre_tutor, $apellidos_tutor, $telefono_tutor);
$stmtTutor->execute();

// Insertar alumno
$stmtAlumno = $conn->prepare("INSERT INTO alumno 
    (dni_nif, correo, nombre, apellidos, sexo, fecha_nacimiento, telefono, discapacidad, enfermedades, otro, correo_cuenta, tutor_dni_nif, fotos, whatsapp) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmtAlumno->bind_param(
    "ssssssissssii",
    $dni_nif_alumno,
    $correo_cuenta, // correo del alumno
    $nombre_alumno,
    $apellidos_alumno,
    $sexo,
    $fecha_nac_obj->format('Y-m-d'),
    $telefono_alumno,
    $discapacidad,
    $enfermedades,
    $otro,
    $correo_cuenta, // cuenta asociada
    $dni_nif_tutor,
    $fotos,
    $whatsapp
);

if ($stmtAlumno->execute()) {
    echo json_encode(["status" => "ok", "message" => "Formulario completado correctamente"]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Error al guardar datos del alumno"]);
}
