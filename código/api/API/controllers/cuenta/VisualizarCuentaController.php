<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

$correo = $_GET['correo'] ?? null;

if (!$correo) {
    http_response_code(400);
    echo json_encode(["error" => "Falta el correo de la cuenta"]);
    exit;
}

$db = new Database();
$conn = $db->connect();

/*
  Obtenemos:
  - datos de la cuenta
  - tipo de notificación (texto)
*/
$stmt = $conn->prepare("
    SELECT 
        c.correo,
        c.google_calendar,
        c.fotos,
        c.notificaciones,
        c.foto_perfil_url_cuenta,
        tn.texto AS tipo_notificacion_texto
    FROM cuenta c
    LEFT JOIN tipo_notificacion tn 
        ON tn.id_tipo_notificacion = c.notificaciones
    WHERE c.correo = ?
");
$stmt->bind_param("s", $correo);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["error" => "Cuenta no encontrada"]);
    exit;
}

$row = $result->fetch_assoc();

echo json_encode([
    "status" => "ok",
    "cuenta" => [
        "correo" => $row['correo'],
        "tiene_contrasena" => true, // nunca se devuelve la contraseña
        "google_calendar" => (bool)$row['google_calendar'],
        "privacidad_fotos" => (bool)$row['fotos'],
        "notificaciones" => [
            "id" => $row['notificaciones'],
            "descripcion" => $row['tipo_notificacion_texto']
        ],
        "foto_perfil" => $row['foto_perfil_url_cuenta']
    ]
]);
