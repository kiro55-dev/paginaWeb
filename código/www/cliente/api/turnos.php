<?php

// 2. Importar conexión
// Asegúrate de que en este archivo se crea la variable $conn = new mysqli(...)
require_once __DIR__ . "/../api/conexion.php"; 

// Verificación extra: comprobar si la conexión existe
if (!isset($conn) || $conn->connect_error) {
    throw new Exception("Error de conexión a la base de datos.");
}

// 3. Leer el cuerpo de la petición (POST JSON)
$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, true);

// Si no es una petición de turnos, salir
if (!isset($input['route']) || $input['route'] !== 'turnos') {
    echo json_encode(["error" => "Ruta no permitida"]);
    exit;
}

// 4. Consulta SQL
$query = "SELECT 
            t.id_turno, 
            t.precio, 
            am.nombre AS arte_nombre,
            h.dia_1_semana_id, 
            h.dia_2_semana_id, 
            h.dia_3_semana_id,
            h.edad_min, 
            h.edad_max, 
            h.hora_comienzo, 
            h.hora_fin
            FROM turno t
            INNER JOIN arte_marcial am ON t.tipo_arte_marcial_id = am.id_arte_marcial
            INNER JOIN horario h ON t.horario_id = h.id_horario";

// --- CAMBIO A MYSQLI ---

// Preparar la consulta usando $conn
$stmt = $conn->prepare($query);

// Verificar si hubo error en la sintaxis SQL
if (!$stmt) {
    throw new Exception("Error preparando la consulta: " . $conn->error);
}

// Ejecutar
if (!$stmt->execute()) {
    throw new Exception("Error ejecutando la consulta: " . $stmt->error);
}

// Obtener el objeto de resultado (necesario en mysqli para hacer fetch)
$result = $stmt->get_result();

// Obtener todas las filas como array asociativo
$resultados = $result->fetch_all(MYSQLI_ASSOC);

// Cerrar el statement
$stmt->close();

// -----------------------

$planes = [];
$contador = 1;

$nombresDias = [
    1 => "Lunes", 2 => "Martes", 3 => "Miércoles", 
    4 => "Jueves", 5 => "Viernes", 6 => "Sábado", 7 => "Domingo"
];

foreach ($resultados as $row) {
    // Lógica de Audiencia
    $audiencia = "Público General";
    // Aseguramos que sean números para comparar correctamente
    $edadMax = (int)$row['edad_max'];
    $edadMin = (int)$row['edad_min'];

    if ($edadMax <= 12) $audiencia = "Niños";
    else if ($edadMin >= 13 && $edadMax <= 18) $audiencia = "Adolescentes";
    else if ($edadMin >= 18) $audiencia = "Adultos";

    // Lógica de Horario
    $inicio = substr($row['hora_comienzo'], 0, 5); // Cortar a HH:mm
    $fin = substr($row['hora_fin'], 0, 5);
    $horarioStr = "$inicio a $fin para {$row['edad_min']}-{$row['edad_max']} años";

    // Lógica de Días
    $diasArr = [];
    if($row['dia_1_semana_id']) $diasArr[] = $nombresDias[$row['dia_1_semana_id']];
    if($row['dia_2_semana_id']) $diasArr[] = $nombresDias[$row['dia_2_semana_id']];
    if($row['dia_3_semana_id']) $diasArr[] = $nombresDias[$row['dia_3_semana_id']];
    $diasStr = implode(", ", $diasArr);

    $planes[] = [
        "id" => $row['id_turno'],
        "titulo" => "PLAN " . $contador++ . " - " . $row['arte_nombre'],
        "audiencia" => $audiencia,
        "horarios" => $horarioStr,
        "dias" => $diasStr,
        "precio" => $row['precio'] . "€"
    ];
}

// Enviar JSON
echo json_encode($planes);

?>