<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

try {
    $db = getDB();

    // Filtro opcional por cinturones
    $cinturones = $_GET['cinturones'] ?? [];

    $params = [];
    $where = '';

    if (!empty($cinturones)) {
        $placeholders = implode(',', array_fill(0, count($cinturones), '?'));
        $where = "WHERE t.cinturon_id IN ($placeholders)";
        $params = $cinturones;
    }

    $sql = "
        SELECT 
            t.id_teoria,
            t.titulo,
            t.cinturon_id,
            c.color AS color_cinturon,
            am.nombre AS arte_marcial,
            con.id_contenido,
            con.url
        FROM teoria t
        INNER JOIN cinturon c ON c.id_cinturon = t.cinturon_id
        LEFT JOIN arte_marcial am ON am.id_arte_marcial = t.arte_marcial_id_teoria
        LEFT JOIN contenido con ON con.teoria_id = t.id_teoria
        $where
        ORDER BY t.cinturon_id, t.id_teoria
    ";

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Agrupar contenidos por teoría
    $resultado = [];

    foreach ($rows as $row) {
        $id = $row['id_teoria'];

        if (!isset($resultado[$id])) {
            $resultado[$id] = [
                'id_teoria' => $row['id_teoria'],
                'titulo' => $row['titulo'],
                'cinturon' => [
                    'id' => $row['cinturon_id'],
                    'color' => $row['color_cinturon']
                ],
                'arte_marcial' => $row['arte_marcial'],
                'contenidos' => []
            ];
        }

        if ($row['id_contenido']) {
            $resultado[$id]['contenidos'][] = [
                'id_contenido' => $row['id_contenido'],
                'url' => $row['url']
            ];
        }
    }

    echo json_encode(array_values($resultado));

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error al obtener el temario']);
}
