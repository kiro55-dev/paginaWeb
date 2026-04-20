<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

$profesorDni = $_GET['profesor_dni'] ?? null;

if (!$profesorDni) {
    http_response_code(400);
    echo json_encode(['error' => 'Falta profesor_dni']);
    exit;
}

// Map de días por ID (puedes ajustarlo según tu lógica real)
$diasSemana = [
    1 => 'Lunes',
    2 => 'Martes',
    3 => 'Miércoles',
    4 => 'Jueves',
    5 => 'Viernes',
    6 => 'Sábado',
    7 => 'Domingo'
];

try {
    $db = getDB();

    $sql = "
        SELECT t.id_turno, t.precio,
               h.dia_1_semana_id, h.dia_2_semana_id, h.dia_3_semana_id,
               h.edad_min, h.edad_max, h.hora_comienzo, h.hora_fin
        FROM profesores_turno pt
        INNER JOIN turno t ON t.id_turno = pt.turno_id
        LEFT JOIN horario h ON t.horario_id = h.id_horario
        WHERE pt.profesor_dni = ?
    ";

    $stmt = $db->prepare($sql);
    $stmt->execute([$profesorDni]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $resultado = [];

    foreach ($rows as $row) {
        $resultado[] = [
            'id_turno' => $row['id_turno'],
            'precio' => $row['precio'],
            'horario' => [
                'dias' => array_filter([
                    $diasSemana[$row['dia_1_semana_id']] ?? null,
                    $diasSemana[$row['dia_2_semana_id']] ?? null,
                    $diasSemana[$row['dia_3_semana_id']] ?? null
                ]),
                'edad_min' => $row['edad_min'],
                'edad_max' => $row['edad_max'],
                'hora_comienzo' => $row['hora_comienzo'],
                'hora_fin' => $row['hora_fin']
            ]
        ];
    }

    echo json_encode($resultado);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error al obtener horarios del profesor']);
}
