<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

// =======================
// Filtros comunes
// =======================
$sedes = $data['sedes'] ?? [];
$turnos = $data['turnos'] ?? [];
$rango_arbitro = $data['rango_arbitro'] ?? [];
$sexo = $data['sexo'] ?? [];
$pagado = isset($data['pagado']) ? (bool)$data['pagado'] : null;
$edad_min = $data['edad_min'] ?? null;
$edad_max = $data['edad_max'] ?? null;

$db = new Database();
$conn = $db->connect();

// =======================
// Consulta base
// =======================
$query = "
    SELECT DISTINCT
        a.dni_nif,
        a.nombre,
        a.apellidos,
        a.sexo,
        a.fecha_nacimiento,
        a.cinturon,
        at.pagado,
        t.id_turno,
        s.id_sede,
        s.nombre AS nombre_sede
    FROM alumno a
    INNER JOIN alumnos_turno at ON at.alumno_dni_nif = a.dni_nif
    INNER JOIN turno t ON t.id_turno = at.turno_id
    INNER JOIN sede s ON s.id_sede = t.sede_id
    WHERE 1=1
";

$types = '';
$params = [];

// =======================
// Aplicación de filtros
// =======================

// sedes
if (!empty($sedes)) {
    $placeholders = implode(',', array_fill(0, count($sedes), '?'));
    $query .= " AND s.id_sede IN ($placeholders)";
    foreach ($sedes as $id) {
        $types .= 'i';
        $params[] = $id;
    }
}

// turnos
if (!empty($turnos)) {
    $placeholders = implode(',', array_fill(0, count($turnos), '?'));
    $query .= " AND t.id_turno IN ($placeholders)";
    foreach ($turnos as $id) {
        $types .= 'i';
        $params[] = $id;
    }
}

// rango árbitro
if (!empty($rango_arbitro)) {
    $placeholders = implode(',', array_fill(0, count($rango_arbitro), '?'));
    $query .= " AND a.rango_arbitro_id IN ($placeholders)";
    foreach ($rango_arbitro as $r) {
        $types .= 's';
        $params[] = $r;
    }
}

// sexo
if (!empty($sexo)) {
    $placeholders = implode(',', array_fill(0, count($sexo), '?'));
    $query .= " AND a.sexo IN ($placeholders)";
    foreach ($sexo as $s) {
        $types .= 's';
        $params[] = $s;
    }
}

// pagado
if ($pagado !== null) {
    $query .= " AND at.pagado = ?";
    $types .= 'i';
    $params[] = $pagado ? 1 : 0;
}

// edad mínima
if ($edad_min !== null) {
    $query .= " AND TIMESTAMPDIFF(YEAR, a.fecha_nacimiento, CURDATE()) >= ?";
    $types .= 'i';
    $params[] = $edad_min;
}

// edad máxima
if ($edad_max !== null) {
    $query .= " AND TIMESTAMPDIFF(YEAR, a.fecha_nacimiento, CURDATE()) <= ?";
    $types .= 'i';
    $params[] = $edad_max;
}

$query .= " ORDER BY a.apellidos, a.nombre";

$stmt = $conn->prepare($query);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

$alumnos = [];

while ($row = $result->fetch_assoc()) {
    $edad = (new DateTime($row['fecha_nacimiento']))->diff(new DateTime())->y;

    $alumnos[] = [
        "dni" => $row['dni_nif'],
        "nombre" => $row['nombre'],
        "apellidos" => $row['apellidos'],
        "sexo" => $row['sexo'],
        "edad" => $edad,
        "cinturon" => $row['cinturon'],
        "pagado" => (bool)$row['pagado'],
        "sede" => [
            "id" => $row['id_sede'],
            "nombre" => $row['nombre_sede']
        ]
    ];
}

echo json_encode([
    "status" => "ok",
    "alumnos" => $alumnos
]);
