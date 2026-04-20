<?php
// Nota: No es necesario el header JSON aquí porque json.php ya lo puso.
// Tampoco file_get_contents porque $data ya existe en el scope.

require_once __DIR__ . "/../api/conexion.php";

// Los datos vienen dentro de $data['data'] según el JS de arriba
$input = $data['data'] ?? [];

try {
    if (empty($input)) {
        throw new Exception("No se recibieron datos.");
    }

    // DATOS DEL ALUMNO
    $nombre_alumno    = $input['NombreAlumno']    ?? null;
    $dni_alumno       = $input['DNIAlumno']       ?? null;
    $sexo             = (isset($input['genero']) && $input['genero'] === 'hombre') ? 'H' : 'M';
    $fecha_nacimiento = $input['fechaNacimiento'] ?? null;
    
    // ATENCIÓN: En tu HTML pusiste name="teléfonoAlumno" con acento
    $telefono_alumno  = $input['teléfonoAlumno']  ?? null; 

    // DATOS DEL TUTOR
    $nombre_tutor     = $input['nombreTutor']     ?? null;
    $dni_tutor        = $input['DNITutor']        ?? null;
    $tel_tutor        = $input['TelefonoTutor']   ?? null;
    $correo_tutor     = $input['CorreoTutor']     ?? null;

    // CONDICIONES MÉDICAS
    $discapacidad     = $input['discapacidad']    ?? null;
    $enfermedad       = $input['enfermedad']      ?? null;
    $info_adicional   = $input['infoAdicional']   ?? null;
    
    // CHECKBOXES
    $whatsapp         = isset($input['aceptarWhatsapp']) ? 1 : 0;
    $fotos            = isset($input['aceptarFoto'])     ? 1 : 0;

    // EL CORREO QUE VIENE DEL JS
    $correo_cuenta    = $input['correo_cuenta_js'] ?? null;

    if (!$dni_alumno || !$dni_tutor || !$correo_cuenta) {
        throw new Exception("Faltan campos críticos (DNI o Cuenta de usuario).");
    }

    $conn->begin_transaction();

    // 2. INSERTAR/ACTUALIZAR TUTOR
    // Usamos apellidos vacíos ya que tu DB lo pide pero el form no lo tiene
    $apellidos_vacio = ""; 
    $sqlTutor = "INSERT INTO tutor (dni_nif, correo, nombre, apellidos, telefono) 
                 VALUES (?, ?, ?, ?, ?) 
                 ON DUPLICATE KEY UPDATE nombre=VALUES(nombre), telefono=VALUES(telefono), correo=VALUES(correo)";
    
    $stmtTutor = $conn->prepare($sqlTutor);
    $stmtTutor->bind_param("sssss", $dni_tutor, $correo_tutor, $nombre_tutor, $apellidos_vacio, $tel_tutor);
    $stmtTutor->execute();

    // 3. INSERTAR ALUMNO
    $sqlAlumno = "INSERT INTO alumno (
        dni_nif, correo, nombre, apellidos, sexo, fecha_nacimiento, 
        telefono, discapacidad, enfermedades, otro, 
        correo_cuenta, tutor_dni_nif, fotos, whatsapp
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmtAlumno = $conn->prepare($sqlAlumno);
    
    // Usamos el correo del tutor como correo de contacto del alumno
    $stmtAlumno->bind_param(
        "ssssssssssssii",
        $dni_alumno, $correo_tutor, $nombre_alumno, $apellidos_vacio, 
        $sexo, $fecha_nacimiento, $telefono_alumno, $discapacidad, $enfermedad, 
        $info_adicional, $correo_cuenta, $dni_tutor, $fotos, $whatsapp
    );
    $stmtAlumno->execute();

    $conn->commit();
    echo json_encode(["status" => "success", "message" => "Alumno registrado correctamente"]);

} catch (Exception $e) {
    if (isset($conn)) $conn->rollback();
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}