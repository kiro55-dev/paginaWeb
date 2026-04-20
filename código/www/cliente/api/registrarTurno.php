<?php
require_once __DIR__ . "/../api/conexion.php"; 

if (!isset($conn) || $conn->connect_error) {
    echo json_encode(["success" => false, "error" => "Error de conexión"]);
    exit;
}

// Leer datos del JS
$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, true);

$dni = $input['dni_nif'] ?? null;
$turno_id = $input['turno_id'] ?? null;
$correo = $input['correo'] ?? null;

if (!$dni || !$turno_id || !$correo) {
    echo json_encode(["success" => false, "error" => "Datos incompletos"]);
    exit;
}

// Iniciar transacción
$conn->begin_transaction();

try {
    // 1. Insertar en alumnos_turno
    $sql1 = "INSERT INTO alumnos_turno (alumno_dni_nif, turno_id, pagado, baja_pendiente) 
             VALUES (?, ?, 0, 0)";
    $stmt1 = $conn->prepare($sql1);
    $stmt1->bind_param("si", $dni, $turno_id);
    
    if (!$stmt1->execute()) {
        throw new Exception("El alumno ya está inscrito en este turno o los datos son inválidos.");
    }

    // 2. Insertar en pago_pendiente
    // Nota: Se asume que id_pago_pendiente es AUTO_INCREMENT. 
    // Si no lo es, deberás generar un ID único aquí.
    $sql2 = "INSERT INTO pago_pendiente (fecha_recibo, fecha_limite, alumno_dni_nif, turno_id, correo) 
             VALUES (CURDATE(), DATE_ADD(CURDATE(), INTERVAL 1 MONTH), ?, ?, ?)";
    
    $stmt2 = $conn->prepare($sql2);
    $stmt2->bind_param("sis", $dni, $turno_id, $correo);

    if (!$stmt2->execute()) {
        throw new Exception("Error al crear el registro de pago pendiente.");
    }

    // Si todo salió bien, confirmamos los cambios
    $conn->commit();
    echo json_encode(["success" => true]);

} catch (Exception $e) {
    // Si algo falla, revertimos todo
    $conn->rollback();
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}

$conn->close();
?>