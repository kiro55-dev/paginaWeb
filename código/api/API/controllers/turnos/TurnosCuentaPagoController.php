<?php
require_once __DIR__ . "/../config/database.php";

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$correo_cuenta = trim($data['correo_cuenta'] ?? '');

if (!$correo_cuenta) {
    http_response_code(400);
    echo json_encode(["error" => "Se requiere el correo de la cuenta"]);
    exit;
}

$db = new Database();
$conn = $db->connect();

// Obtener todos los alumnos asociados a la cuenta
$stmtAlumnos = $conn->prepare("SELECT dni_nif, nombre, apellidos FROM alumno WHERE correo_cuenta = ?");
$stmtAlumnos->bind_param("s", $correo_cuenta);
$stmtAlumnos->execute();
$resultAlumnos = $stmtAlumnos->get_result();

$turnos = [];
while ($alumno = $resultAlumnos->fetch_assoc()) {
    $dni = $alumno['dni_nif'];

    // Obtener todos los turnos de este alumno
    $stmtTurnos = $conn->prepare("
        SELECT t.id_turno, t.precio, am.nombre AS tipo_arte_marcial, s.nombre AS sede, at.pagado
        FROM alumnos_turno at
        INNER JOIN turno t ON at.turno_id = t.id_turno
        LEFT JOIN arte_marcial am ON t.tipo_arte_marcial_id = am.id_arte_marcial
        LEFT JOIN sede s ON t.sede_id = s.id_sede
        WHERE at.alumno_dni_nif = ?
    ");
    $stmtTurnos->bind_param("s", $dni);
    $stmtTurnos->execute();
    $resultTurnos = $stmtTurnos->get_result();

    while ($turno = $resultTurnos->fetch_assoc()) {
        $id_turno = $turno['id_turno'];
        // Inicializar turno si no existe
        if (!isset($turnos[$id_turno])) {
            $turnos[$id_turno] = [
                "id_turno" => $id_turno,
                "tipo_arte_marcial" => $turno['tipo_arte_marcial'],
                "sede" => $turno['sede'],
                "precio" => $turno['precio'],
                "alumnos" => []
            ];
        }

        // Añadir alumno a este turno
        $turnos[$id_turno]['alumnos'][] = [
            "dni_nif" => $dni,
            "nombre" => $alumno['nombre'] . " " . $alumno['apellidos'],
            "pagado" => (bool)$turno['pagado']
        ];
    }
}

// Reindexar array para que sea numérico
$turnos = array_values($turnos);

echo json_encode([
    "status" => "ok",
    "turnos" => $turnos
]);
