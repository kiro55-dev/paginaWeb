<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$correo = trim($data['correo'] ?? '');

if (!$correo) {
    http_response_code(400);
    echo json_encode(["error" => "Se requiere el correo de la cuenta"]);
    exit;
}

$db = new Database();
$conn = $db->connect();

/* =====================
   1️⃣ Intentar recuperar datos recordados
===================== */
$stmt = $conn->prepare("
    SELECT *
    FROM datos_facturacion
    WHERE correo = ? AND recordad = 1
    LIMIT 1
");
$stmt->bind_param("s", $correo);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Hay datos recordados, devolverlos
    $facturacion = $result->fetch_assoc();
    echo json_encode([
        "status" => "ok",
        "message" => "Datos de facturación recordados",
        "facturacion" => $facturacion,
        "datos_facturacion_id" => $facturacion['id_datos_facturacion']
    ]);
    $stmt->close();
    $conn->close();
    exit;
}
$stmt->close();

/* =====================
   2️⃣ No hay datos recordados, guardar nuevos
===================== */
$nombre        = trim($data['nombre'] ?? '');
$apellidos     = trim($data['apellidos'] ?? '');
$direccion     = trim($data['direccion'] ?? '');
$pais_region   = intval($data['pais_region'] ?? 0);
$localidad     = trim($data['localidad'] ?? '');
$codigo_postal = trim($data['codigo_postal'] ?? '');
$telefono      = trim($data['telefono'] ?? '');
$informacion_adicional = trim($data['informacion_adicional'] ?? '');
$recordad = !empty($data['recordad']) ? 1 : 0;

/* =====================
   Validaciones
===================== */
if (
    !$nombre || !$apellidos || !$direccion ||
    !$pais_region || !$localidad || !$codigo_postal ||
    !$correo || !$telefono
) {
    http_response_code(400);
    echo json_encode(["error" => "Faltan campos obligatorios"]);
    $conn->close();
    exit;
}

$conn->begin_transaction();

try {
    // Si se marca como recordado, desmarcar anteriores
    if ($recordad === 1) {
        $stmtReset = $conn->prepare("
            UPDATE datos_facturacion
            SET recordad = 0
            WHERE correo = ?
        ");
        $stmtReset->bind_param("s", $correo);
        $stmtReset->execute();
        $stmtReset->close();
    }

    // Insertar nuevos datos
    $stmt = $conn->prepare("
        INSERT INTO datos_facturacion (
            nombre,
            apellidos,
            direccion,
            pais_region,
            localidad,
            codigo_postal,
            correo,
            telefono,
            informacion_adicional,
            recordad
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
        "sssisssssi",
        $nombre,
        $apellidos,
        $direccion,
        $pais_region,
        $localidad,
        $codigo_postal,
        $correo,
        $telefono,
        $informacion_adicional,
        $recordad
    );
    $stmt->execute();
    $datos_facturacion_id = $conn->insert_id;
    $stmt->close();

    $conn->commit();

    echo json_encode([
        "status" => "ok",
        "message" => "Datos de facturación guardados correctamente",
        "datos_facturacion_id" => $datos_facturacion_id
    ]);

} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500);
    echo json_encode([
        "error" => "Error al guardar los datos de facturación"
    ]);
}

$conn->close();
exit;
