<?php
// datosFacturacion.php

require_once __DIR__ . "/../api/conexion.php";

if (!isset($conn)) {
    echo json_encode(['success' => false, 'message' => 'Error de servidor: Conexión no disponible.']);
    exit;
}
// Si $data no llegó (por si acaso), lo intentamos leer, pero json.php ya debería tenerlo
if (!$data) {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
}

// Validación de ruta (redundante si el router ya filtró, pero buena práctica)
if (isset($data['route']) && $data['route'] === 'datosFacturacion') {

    // 1. Limpieza y validación de datos
    $correo = isset($data['email']) ? trim($data['email']) : ''; 
    $nombre = $data['nombre'] ?? '';
    $apellidos = $data['apellidos'] ?? '';
    $direccion = $data['direccion'] ?? '';
    $pais_region = intval($data['pais']);
    $localidad = $data['localidad'] ?? '';
    $codigo_postal = intval($data['codigoPostal']);
    // Filtramos teléfono para asegurarnos que es INT
    $telefono = filter_var($data['telefono'], FILTER_SANITIZE_NUMBER_INT);
    $info_adicional = $data['infoAdicional'] ?? '';
    $recordad = intval($data['recordad']);

    // 2. Verificación de Seguridad: ¿Existe la cuenta?
    $stmtCheckCuenta = $conn->prepare("SELECT correo FROM cuenta WHERE correo = ?");
    $stmtCheckCuenta->bind_param("s", $correo);
    $stmtCheckCuenta->execute();
    $stmtCheckCuenta->store_result();
    
    if ($stmtCheckCuenta->num_rows === 0) {
        // Aquí devolvemos error si el correo no existe en 'cuenta'
        echo json_encode(['success' => false, 'message' => 'El correo indicado no existe en la base de datos de cuentas.']);
        exit;
    }
    $stmtCheckCuenta->close();

    // 3. Verificar si ya existen datos de facturación (UPDATE vs INSERT)
    $sqlCheck = "SELECT id_datos_facturacion FROM datos_facturacion WHERE correo = ? LIMIT 1";
    $stmtCheck = $conn->prepare($sqlCheck);
    $stmtCheck->bind_param("s", $correo);
    $stmtCheck->execute();
    $resultCheck = $stmtCheck->get_result();
    
    if ($row = $resultCheck->fetch_assoc()) {
        // --- ACTUALIZAR (UPDATE) ---
        $id_existente = $row['id_datos_facturacion'];
        
        $sqlUpdate = "UPDATE datos_facturacion SET nombre=?, apellidos=?, direccion=?, pais_region=?, localidad=?, codigo_postal=?, telefono=?, informacion_adicional=?, recordad=? WHERE id_datos_facturacion=?";
        
        $stmtUpdate = $conn->prepare($sqlUpdate);
        // Tipos: sssisiisii (El orden es correcto para update)
        $stmtUpdate->bind_param("sssisiisii", $nombre, $apellidos, $direccion, $pais_region, $localidad, $codigo_postal, $telefono, $info_adicional, $recordad, $id_existente);

        if ($stmtUpdate->execute()) {
            echo json_encode(['success' => true, 'message' => 'Datos actualizados correctamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error SQL Update: ' . $stmtUpdate->error]);
        }
        $stmtUpdate->close();

    } else {
        // --- INSERTAR (INSERT) ---
        $conn->begin_transaction();
        
        try {
            // Calcular ID manual (si no usas auto_increment)
            $sqlMax = "SELECT MAX(id_datos_facturacion) as max_id FROM datos_facturacion FOR UPDATE";
            $resMax = $conn->query($sqlMax);
            $rowMax = $resMax->fetch_assoc();
            $nuevo_id = ($rowMax['max_id'] !== null) ? $rowMax['max_id'] + 1 : 1;

            $sqlInsert = "INSERT INTO datos_facturacion (id_datos_facturacion, nombre, apellidos, direccion, pais_region, localidad, codigo_postal, correo, telefono, informacion_adicional, recordad) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmtInsert = $conn->prepare($sqlInsert);

            // --- AQUÍ ESTABA EL ERROR ---
            // Tienes 11 variables. El orden es:
            // 1. id (int)
            // 2. nombre (string)
            // 3. apellidos (string)
            // 4. direccion (string)
            // 5. pais (int)
            // 6. localidad (string)
            // 7. cp (int)
            // 8. CORREO (string) <--- IMPORTANTE 's'
            // 9. telefono (int)
            // 10. info (string)
            // 11. recordad (int)
            
            // Cadena correcta: "isssisisisi"
            $stmtInsert->bind_param("isssisisisi", 
                $nuevo_id, 
                $nombre, 
                $apellidos, 
                $direccion, 
                $pais_region, 
                $localidad, 
                $codigo_postal, 
                $correo,      // Ahora se tratará como STRING
                $telefono, 
                $info_adicional, 
                $recordad
            );

            if ($stmtInsert->execute()) {
                $conn->commit();
                echo json_encode(['success' => true, 'message' => 'Datos guardados correctamente']);
            } else {
                throw new Exception($stmtInsert->error);
            }
            $stmtInsert->close();

        } catch (Exception $e) {
            $conn->rollback();
            echo json_encode(['success' => false, 'message' => 'Error SQL Insert: ' . $e->getMessage()]);
        }
    }
    $stmtCheck->close();

} else {
    // Si se accede directamente al archivo sin pasar por el router o sin route
    echo json_encode(['success' => false, 'message' => 'Acceso directo no permitido o ruta incorrecta']);
}
?>