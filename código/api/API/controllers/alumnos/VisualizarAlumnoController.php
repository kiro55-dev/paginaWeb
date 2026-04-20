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

/* =====================================================
   1. DATOS DEL ALUMNO
===================================================== */
$stmtAlumno = $conn->prepare("
    SELECT dni_nif, nombre, sexo, fecha_nacimiento, correo_cuenta AS correo,
           telefono, cinturon, discapacidad, enfermedades, otro, tutor_dni_nif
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
unset($alumno['tutor_dni_nif']);

/* =====================================================
   2. TUTOR (SI EXISTE)
===================================================== */
$tutor = null;
if ($tutor_dni_nif) {
    $stmtTutor = $conn->prepare("
        SELECT dni_nif, nombre, telefono
        FROM tutor
        WHERE dni_nif = ?
    ");
    $stmtTutor->bind_param("s", $tutor_dni_nif);
    $stmtTutor->execute();
    $tutor = $stmtTutor->get_result()->fetch_assoc();
}

/* =====================================================
   3. SEDES
===================================================== */
$stmtSedes = $conn->prepare("
    SELECT DISTINCT s.id_sede, s.nombre
    FROM alumnos_turno at
    INNER JOIN turno t ON at.turno_id = t.id_turno
    INNER JOIN sede s ON t.sede_id = s.id_sede
    WHERE at.alumno_dni_nif = ?
");
$stmtSedes->bind_param("s", $alumno_dni_nif);
$stmtSedes->execute();

$sedes = [];
$resultSedes = $stmtSedes->get_result();
while ($row = $resultSedes->fetch_assoc()) {
    $sedes[] = $row;
}

/* =====================================================
   4. TURNOS + HORARIO (CON NOMBRES DE DÍAS)
===================================================== */
$stmtTurnos = $conn->prepare("
    SELECT 
        t.id_turno,
        t.precio,
        am.id_arte_marcial,
        am.nombre AS arte_marcial,
        s.id_sede,
        s.nombre AS sede,
        h.hora_comienzo,
        h.hora_fin,
        d1.nombre AS dia_1,
        d2.nombre AS dia_2,
        d3.nombre AS dia_3,
        at.pagado
    FROM alumnos_turno at
    INNER JOIN turno t ON at.turno_id = t.id_turno
    LEFT JOIN arte_marcial am ON t.tipo_arte_marcial_id = am.id_arte_marcial
    LEFT JOIN sede s ON t.sede_id = s.id_sede
    LEFT JOIN horario h ON t.horario_id = h.id_horario
    LEFT JOIN dia_semana d1 ON h.dia_1_semana_id = d1.id_dia_semana
    LEFT JOIN dia_semana d2 ON h.dia_2_semana_id = d2.id_dia_semana
    LEFT JOIN dia_semana d3 ON h.dia_3_semana_id = d3.id_dia_semana
    WHERE at.alumno_dni_nif = ?
");
$stmtTurnos->bind_param("s", $alumno_dni_nif);
$stmtTurnos->execute();

$turnos = [];
$arteMarciales = [];
$gimnasios = [];

$resultTurnos = $stmtTurnos->get_result();
while ($row = $resultTurnos->fetch_assoc()) {

    $dias = array_filter([$row['dia_1'], $row['dia_2'], $row['dia_3']]);

    $turnos[] = [
        "id_turno" => $row['id_turno'],
        "precio" => $row['precio'],
        "arte_marcial" => $row['arte_marcial'],
        "sede" => $row['sede'],
        "horario" => [
            "dias" => array_values($dias),
            "hora_comienzo" => $row['hora_comienzo'],
            "hora_fin" => $row['hora_fin']
        ],
        "pagado" => (bool)$row['pagado']
    ];

    $arteMarciales[$row['id_arte_marcial']] = true;
    $gimnasios[$row['id_sede']] = true;
}

/* =====================================================
   5. EVENTOS (CORREGIDO)
===================================================== */
$eventos = [];

if ($arteMarciales && $gimnasios) {

    $arteIds = implode(',', array_keys($arteMarciales));
    $gimnasioIds = implode(',', array_keys($gimnasios));

    $sqlEventos = "
        SELECT DISTINCT
            e.id_evento,
            e.titulo,
            e.lugar_celebracion,
            e.descripcion,
            e.fecha,
            e.fecha_inscripcion,
            e.edad_min,
            e.edad_max,
            e.imagen
        FROM evento e
        WHERE e.gimnasio_id_evento IN ($gimnasioIds)
          AND (
            (e.turno_taekwondo = 1 AND 1 IN ($arteIds))
            OR
            (e.turno_kickboxing = 1 AND 2 IN ($arteIds))
          )
        ORDER BY e.fecha ASC
    ";

    $resultEventos = $conn->query($sqlEventos);
    while ($row = $resultEventos->fetch_assoc()) {
        $eventos[] = $row;
    }
}

/* =====================================================
   6. LOGROS
===================================================== */
$stmtLogros = $conn->prepare("
    SELECT la.tipo_logro, tl.descripcion, la.fecha_obtencion
    FROM logro_alumno la
    INNER JOIN tipo_logro tl ON la.tipo_logro = tl.id_tipo_logro
    WHERE la.alumno_dni_nif = ?
    ORDER BY la.fecha_obtencion DESC
");
$stmtLogros->bind_param("s", $alumno_dni_nif);
$stmtLogros->execute();

$logros = [];
$resultLogros = $stmtLogros->get_result();
while ($row = $resultLogros->fetch_assoc()) {
    $logros[] = [
        "id_logro" => $row['tipo_logro'],
        "descripcion" => $row['descripcion'],
        "fecha_obtencion" => $row['fecha_obtencion']
    ];
}

/* =====================================================
   RESPUESTA FINAL
===================================================== */
echo json_encode([
    "status" => "ok",
    "alumno" => $alumno,
    "tutor" => $tutor,
    "sedes" => $sedes,
    "turnos" => $turnos,
    "eventos" => $eventos,
    "logros" => $logros
]);
