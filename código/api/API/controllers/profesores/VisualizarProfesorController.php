<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$profesor_dni = trim($data['profesor_dni_nif'] ?? '');

if (!$profesor_dni) {
    http_response_code(400);
    echo json_encode(["error" => "Se requiere el DNI/NIF del profesor"]);
    exit;
}

$db = new Database();
$conn = $db->connect();

/* =====================================================
   1. DATOS DEL PROFESOR
===================================================== */
$stmtProfesor = $conn->prepare("
    SELECT 
        dni_nif,
        correo,
        nombre,
        apellidos,
        sexo,
        fecha_nacimiento,
        telefono,
        discapacidad,
        enfermedades,
        otro
    FROM profesor
    WHERE dni_nif = ?
");
$stmtProfesor->bind_param("s", $profesor_dni);
$stmtProfesor->execute();
$resultProfesor = $stmtProfesor->get_result();

if ($resultProfesor->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["error" => "Profesor no encontrado"]);
    exit;
}

$profesor = $resultProfesor->fetch_assoc();

/* =====================================================
   2. SEDES DONDE IMPARTE CLASE
===================================================== */
$stmtSedes = $conn->prepare("
    SELECT DISTINCT s.id_sede, s.nombre
    FROM profesores_turno pt
    INNER JOIN turno t ON pt.turno_id = t.id_turno
    INNER JOIN sede s ON t.sede_id = s.id_sede
    WHERE pt.profesor_dni = ?
");
$stmtSedes->bind_param("s", $profesor_dni);
$stmtSedes->execute();

$sedes = [];
$resultSedes = $stmtSedes->get_result();
while ($row = $resultSedes->fetch_assoc()) {
    $sedes[] = $row;
}

/* =====================================================
   3. EVENTOS EN LOS QUE PARTICIPA
===================================================== */
$stmtEventos = $conn->prepare("
    SELECT 
        e.id_evento,
        e.titulo,
        e.lugar_celebracion,
        e.descripcion,
        e.fecha,
        e.fecha_inscripcion,
        e.edad_min,
        e.edad_max,
        e.imagen
    FROM lista_profesores_evento lpe
    INNER JOIN evento e ON lpe.evento_id = e.id_evento
    WHERE lpe.profesor_id = ?
    ORDER BY e.fecha ASC
");
$stmtEventos->bind_param("s", $profesor_dni);
$stmtEventos->execute();

$eventos = [];
$resultEventos = $stmtEventos->get_result();
while ($row = $resultEventos->fetch_assoc()) {
    $eventos[] = $row;
}

/* =====================================================
   RESPUESTA FINAL
===================================================== */
echo json_encode([
    "status" => "ok",
    "profesor" => [
        "dni_nif" => $profesor['dni_nif'],
        "correo" => $profesor['correo'],
        "nombre" => $profesor['nombre'],
        "apellidos" => $profesor['apellidos'],
        "sexo" => $profesor['sexo'],
        "fecha_nacimiento" => $profesor['fecha_nacimiento'],
        "telefono" => $profesor['telefono'],
        "discapacidad" => $profesor['discapacidad'],
        "enfermedades" => $profesor['enfermedades'],
        "otro" => $profesor['otro'],
        "cinturon" => null
    ],
    "sedes" => $sedes,
    "eventos" => $eventos
]);
