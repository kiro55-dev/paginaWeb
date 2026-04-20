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
    SELECT
        a.dni_nif,
        a.nombre,
        a.apellidos,
        a.sexo,
        a.fecha_nacimiento,
        ar.puntos,
        ar.oro,
        ar.plata,
        ar.bronce,
        s.id_sede
    FROM alumnos_ranking ar
    INNER JOIN alumno a ON a.dni_nif = ar.alumno_dni_nif
    INNER JOIN ranking r ON r.id_ranking = ar.ranking_id
    LEFT JOIN alumnos_turno at ON at.alumno_dni_nif = a.dni_nif
    LEFT JOIN turno t ON t.id_turno = at.turno_id
    LEFT JOIN sede s ON s.id_sede = t.sede_id
    WHERE r.visibilidad = 1
";

$types = '';
$params = [];

// =======================
// Filtros
// =======================

if (!empty($sedes)) {
    $placeholders = implode(',', array_fill(0, count($sedes), '?'));
    $query .= " AND s.id_sede IN ($placeholders)";
    foreach ($sedes as $id) {
        $types .= 'i';
        $params[] = $id;
    }
}

if (!empty($turnos)) {
    $placeholders = implode(',', array_fill(0, count($turnos), '?'));
    $query .= " AND t.id_turno IN ($placeholders)";
    foreach ($turnos as $id) {
        $types .= 'i';
        $params[] = $id;
    }
}

if (!empty($rango_arbitro)) {
    $placeholders = implode(',', array_fill(0, count($rango_arbitro), '?'));
    $query .= " AND a.rango_arbitro_id IN ($placeholders)";
    foreach ($rango_arbitro as $r) {
        $types .= 's';
        $params[] = $r;
    }
}

if (!empty($sexo)) {
    $placeholders = implode(',', array_fill(0, count($sexo), '?'));
    $query .= " AND a.sexo IN ($placeholders)";
    foreach ($sexo as $s) {
        $types .= 's';
        $params[] = $s;
    }
}

if ($pagado !== null) {
    $query .= " AND at.pagado = ?";
    $types .= 'i';
    $params[] = $pagado ? 1 : 0;
}

if ($edad_min !== null) {
    $query .= " AND TIMESTAMPDIFF(YEAR, a.fecha_nacimiento, CURDATE()) >= ?";
    $types .= 'i';
    $params[] = $edad_min;
}

if ($edad_max !== null) {
    $query .= " AND TIMESTAMPDIFF(YEAR, a.fecha_nacimiento, CURDATE()) <= ?";
    $types .= 'i';
    $params[] = $edad_max;
}

$query .= " ORDER BY ar.puntos DESC";

$stmt = $conn->prepare($query);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

$ranking = [];

while ($row = $result->fetch_assoc()) {
    $edad = (new DateTime($row['fecha_nacimiento']))->diff(new DateTime())->y;

    $ranking[] = [
        "dni" => $row['dni_nif'],
        "nombre" => $row['nombre'] . ' ' . $row['apellidos'],
        "sexo" => $row['sexo'],
        "edad" => $edad,
        "puntos" => $row['puntos'],
        "medallas" => [
            "oro" => $row['oro'],
            "plata" => $row['plata'],
            "bronce" => $row['bronce']
        ]
    ];
}

echo json_encode([
    "status" => "ok",
    "ranking" => $ranking
]);
