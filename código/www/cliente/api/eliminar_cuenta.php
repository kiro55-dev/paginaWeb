<?php
// 1. Configuración de cabeceras y reporte de errores estricto
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// 2. Incluir conexión
require_once __DIR__ . "/../api/conexion.php"; 

// 3. Obtener datos del JS
$input = file_get_contents("php://input");
$data = json_decode($input, true);
$correo = $data['correo'] ?? null;

if (!$correo) {
    echo json_encode(['status' => 'error', 'message' => 'No se proporcionó un correo']);
    exit;
}

session_start();

try {
    $conn->begin_transaction();

    // --- A. LIMPIEZA DE "NIETOS" (Tablas que dependen de otras que dependen de la cuenta) ---
    
    // 1. Borrar turnos pagados (dependen de historico_pago, que depende de cuenta)
    $conn->query("DELETE FROM turno_pagado WHERE historico_pago IN (SELECT id_historico_pago FROM historico_pago WHERE cuenta_correo = '$correo')");

    // 2. Borrar historico_pago (depende de datos_facturacion y cuenta)
    $conn->query("DELETE FROM historico_pago WHERE cuenta_correo = '$correo'");

    // 3. Borrar datos de facturación
    $conn->query("DELETE FROM datos_facturacion WHERE correo = '$correo'");

    // --- B. LIMPIEZA DE HIJOS DE ALUMNO ---
    // Obtenemos todos los DNI asociados (por si hubiera más de uno)
    $stmt = $conn->prepare("SELECT dni_nif FROM alumno WHERE correo_cuenta = ?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $result = $stmt->get_result();
    $dnisAlumnos = [];
    while ($row = $result->fetch_assoc()) { $dnisAlumnos[] = $row['dni_nif']; }

    foreach ($dnisAlumnos as $dni) {
        $conn->query("DELETE FROM alumnos_examen WHERE alumno_dni_nif = '$dni'");
        $conn->query("DELETE FROM alumnos_inscritos WHERE alumno_dni_nif = '$dni'");
        $conn->query("DELETE FROM alumnos_ranking WHERE alumno_dni_nif = '$dni'");
        $conn->query("DELETE FROM alumnos_turno WHERE alumno_dni_nif = '$dni'");
        $conn->query("DELETE FROM logro_alumno WHERE alumno_dni_nif = '$dni'");
        $conn->query("DELETE FROM pago_pendiente WHERE alumno_dni_nif = '$dni'");
        $conn->query("DELETE FROM historico_alumnos_examen WHERE alumno_dni_nif = '$dni'");
        $conn->query("DELETE FROM historico_alumnos_ranking WHERE alumno_dni_nif = '$dni'");
        $conn->query("DELETE FROM alumno WHERE dni_nif = '$dni'");
    }

    // --- C. LIMPIEZA DE HIJOS DE PROFESOR ---
    $stmt = $conn->prepare("SELECT dni_nif FROM profesor WHERE id_cuenta = ?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $result = $stmt->get_result();
    $dnisProfesores = [];
    while ($row = $result->fetch_assoc()) { $dnisProfesores[] = $row['dni_nif']; }

    foreach ($dnisProfesores as $dni) {
        $conn->query("DELETE FROM lista_profesores_evento WHERE profesor_id = '$dni'");
        $conn->query("DELETE FROM profesores_turno WHERE profesor_dni = '$dni'");
        $conn->query("DELETE FROM profesor WHERE dni_nif = '$dni'");
    }

    // --- D. LIMPIEZA FINAL (Tablas que apuntan directo a cuenta) ---
    
    // Borrar pagos pendientes que queden por correo
    $conn->query("DELETE FROM pago_pendiente WHERE correo = '$correo'");

    // FINALMENTE: Borrar la cuenta
    $stmt = $conn->prepare("DELETE FROM cuenta WHERE correo = ?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();

    $conn->commit();

    if (isset($_SESSION['correo']) && $_SESSION['correo'] === $correo) {
        session_destroy();
    }

    echo json_encode(['status' => 'success']);

} catch (mysqli_sql_exception $e) {
    $conn->rollback();
    echo json_encode(['status' => 'error', 'message' => "Error SQL: " . $e->getMessage()]);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();
?>