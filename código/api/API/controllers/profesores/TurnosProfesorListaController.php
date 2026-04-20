<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

$profesorDni = $_GET['profesor_dni'] ?? null;
$turnoId = $_GET['turno_id'] ?? null;

if (!$profesorDni || !$turnoId) {
    http_response_code(400);
    echo json_encode(['error' => 'Falta profesor_dni o turno_id']);
    exit;
}

try {
    $db = getDB();

    $sql = "
        SELECT
            -- alumnos
            a.dni_nif AS alumno_dni,
            a.nombre AS alumno_nombre,
            a.apellidos AS alumno_apellidos,
            at.pagado,
            at.baja_pendiente,

            -- profesores
            p.dni_nif AS profesor_dni,
            p.nombre AS profesor_nombre,
            p.apellidos AS profesor_apellidos

        FROM profesores_turno pt
        INNER JOIN turno t ON t.id_turno = pt.turno_id
        LEFT JOIN alumnos_turno at ON at.turno_id = t.id_turno
        LEFT JOIN alumno a ON a.dni_nif = at.alumno_dni_nif
        LEFT JOIN profesores_turno pt2 ON pt2.turno_id = t.id_turno
        LEFT JOIN profesor p ON p.dni_nif = pt2.profesor_dni
        WHERE pt.profesor_dni = ? AND t.id_turno = ?
    ";

    $stmt = $db->prepare($sql);
    $stmt->execute([$profesorDni, $turnoId]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $resultado = [
        'alumnos' => [],
        'profesores' => []
    ];

    foreach ($rows as $row) {
        if ($row['alumno_dni']) {
            $alumnoKey = $row['alumno_dni'];
            if (!isset($resultado['alumnos'][$alumnoKey])) {
                $resultado['alumnos'][$alumnoKey] = [
                    'dni' => $row['alumno_dni'],
                    'nombre' => $row['alumno_nombre'],
                    'apellidos' => $row['alumno_apellidos'],
                    'pagado' => (bool)$row['pagado'],
                    'baja_pendiente' => (bool)$row['baja_pendiente']
                ];
            }
        }

        if ($row['profesor_dni']) {
            $profKey = $row['profesor_dni'];
            if (!isset($resultado['profesores'][$profKey])) {
                $resultado['profesores'][$profKey] = [
                    'dni' => $row['profesor_dni'],
                    'nombre' => $row['profesor_nombre'],
                    'apellidos' => $row['profesor_apellidos']
                ];
            }
        }
    }

    // limpiar claves internas
    $resultado['alumnos'] = array_values($resultado['alumnos']);
    $resultado['profesores'] = array_values($resultado['profesores']);

    echo json_encode($resultado);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error al obtener datos del turno']);
}
