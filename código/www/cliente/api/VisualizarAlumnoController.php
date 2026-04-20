<?php
require_once __DIR__ . '/../api/conexion.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$alumno_dni_nif = trim($data['alumno_dni_nif'] ?? '');

if (!$alumno_dni_nif) {
    http_response_code(400);
    echo json_encode(["error" => "Se requiere el DNI/NIF del alumno"]);
    exit;
}

// 1. Datos básicos del alumno
$stmtAlumno = $conn->prepare("
    SELECT dni_nif, nombre, sexo, fecha_nacimiento, correo_cuenta AS correo, telefono, cinturon, discapacidad, enfermedades, otro, tutor_dni_nif
    FROM alumno
    WHERE dni_nif = ?
");
$stmtAlumno->bind_param("s", $alumno_dni_nif);
$stmtAlumno->execute();
$resultAlumno = $stmtAlumno->get_result();

if ($resultAlumno->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["error" => "Alumno no encontrado"]);
    exit;
}

$alumno = $resultAlumno->fetch_assoc();
$tutor_dni_nif = $alumno['tutor_dni_nif'];
unset($alumno['tutor_dni_nif']); // lo eliminamos para no enviarlo al frontend

// 2. Datos del tutor
$stmtTutor = $conn->prepare("
    SELECT dni_nif, nombre, telefono
    FROM tutor
    WHERE dni_nif = ?
");
$stmtTutor->bind_param("s", $tutor_dni_nif);
$stmtTutor->execute();
$resultTutor = $stmtTutor->get_result();
$tutor = $resultTutor->fetch_assoc() ?: null;

// 3. Sedes en las que está cursando algún turno
$stmtSedes = $conn->prepare("
    SELECT DISTINCT s.id_sede, s.nombre
    FROM alumnos_turno at
    INNER JOIN turno t ON at.turno_id = t.id_turno
    INNER JOIN sede s ON t.sede_id = s.id_sede
    WHERE at.alumno_dni_nif = ?
");
$stmtSedes->bind_param("s", $alumno_dni_nif);
$stmtSedes->execute();
$resultSedes = $stmtSedes->get_result();
$sedes = [];
while ($row = $resultSedes->fetch_assoc()) {
    $sedes[] = $row;
}

// 4. Turnos en los que está apuntado
$stmtTurnos = $conn->prepare("
    SELECT 
        t.id_turno,
        t.precio,
        t.tipo_arte_marcial_id,
        am.nombre AS tipo_arte_marcial,
        t.sede_id,
        s.nombre AS sede,
        t.horario_id,
        h.dia_1_semana_id, h.dia_2_semana_id, h.dia_3_semana_id,
        h.hora_comienzo, h.hora_fin,
        at.pagado
    FROM alumnos_turno at
    INNER JOIN turno t ON at.turno_id = t.id_turno
    LEFT JOIN arte_marcial am ON t.tipo_arte_marcial_id = am.id_arte_marcial
    LEFT JOIN sede s ON t.sede_id = s.id_sede
    LEFT JOIN horario h ON t.horario_id = h.id_horario
    WHERE at.alumno_dni_nif = ?
");
$stmtTurnos->bind_param("s", $alumno_dni_nif);
$stmtTurnos->execute();
$resultTurnos = $stmtTurnos->get_result();
$turnos = [];
while ($row = $resultTurnos->fetch_assoc()) {
    $turnos[] = [
        "id_turno" => $row['id_turno'],
        "precio" => $row['precio'],
        "tipo_arte_marcial_id" => $row['tipo_arte_marcial_id'],
        "tipo_arte_marcial" => $row['tipo_arte_marcial'],
        "sede_id" => $row['sede_id'],
        "sede" => $row['sede'],
        "horario_id" => $row['horario_id'],
        "dias_semana" => [
            $row['dia_1_semana_id'],
            $row['dia_2_semana_id'],
            $row['dia_3_semana_id']
        ],
        "hora_comienzo" => $row['hora_comienzo'],
        "hora_fin" => $row['hora_fin'],
        "pagado" => (bool)$row['pagado']
    ];
}

// 5. Eventos a los que está apuntado
$stmtEventos = $conn->prepare("
    SELECT e.id_evento, e.titulo, e.lugar_celebracion, e.descripcion, e.fecha, e.fecha_inscripcion,
           e.edad_min, e.edad_max, e.imagen, e.turno_kickboxing, e.turno_taekwondo
    FROM alumnos_turno at
    INNER JOIN turno t ON at.turno_id = t.id_turno
    INNER JOIN evento e ON ( (t.tipo_arte_marcial_id = 1 AND e.turno_taekwondo = 1) 
                          OR (t.tipo_arte_marcial_id = 2 AND e.turno_kickboxing = 1) )
    WHERE at.alumno_dni_nif = ?
    ORDER BY e.fecha ASC
");
$stmtEventos->bind_param("s", $alumno_dni_nif);
$stmtEventos->execute();
$resultEventos = $stmtEventos->get_result();
$eventos = [];
while ($row = $resultEventos->fetch_assoc()) {
    $eventos[] = [
        "id_evento" => $row['id_evento'],
        "titulo" => $row['titulo'],
        "lugar_celebracion" => $row['lugar_celebracion'],
        "descripcion" => $row['descripcion'],
        "fecha" => $row['fecha'],
        "fecha_inscripcion" => $row['fecha_inscripcion'],
        "edad_min" => $row['edad_min'],
        "edad_max" => $row['edad_max'],
        "imagen" => $row['imagen'],
        "turno_kickboxing" => (bool)$row['turno_kickboxing'],
        "turno_taekwondo" => (bool)$row['turno_taekwondo']
    ];
}

// 6. Logros obtenidos
$stmtLogros = $conn->prepare("
    SELECT la.tipo_logro, tl.descripcion, la.fecha_obtencion
    FROM logro_alumno la
    INNER JOIN tipo_logro tl ON la.tipo_logro = tl.id_tipo_logro
    WHERE la.alumno_dni_nif = ?
    ORDER BY la.fecha_obtencion DESC
");
$stmtLogros->bind_param("s", $alumno_dni_nif);
$stmtLogros->execute();
$resultLogros = $stmtLogros->get_result();
$logros = [];
while ($row = $resultLogros->fetch_assoc()) {
    $logros[] = [
        "id_logro" => $row['tipo_logro'],
        "descripcion" => $row['descripcion'],
        "fecha_obtencion" => $row['fecha_obtencion']
    ];
}

// Resultado final
echo json_encode([
    "status" => "ok",
    "alumno" => $alumno,
    "tutor" => $tutor,
    "sedes" => $sedes,
    "turnos" => $turnos,
    "eventos" => $eventos,
    "logros" => $logros
]);
