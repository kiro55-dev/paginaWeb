<?php
// api/guardar_alumno.php

// 1. INCLUIR DB Y SESIÓN
if (file_exists('db.php')) {
    require 'db.php';
} elseif (file_exists('../db.php')) {
    require '../db.php';
} else {
    die("Error crítico: No se encuentra la conexión a la base de datos.");
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. SEGURIDAD
if (!isset($_SESSION['user_id'])) {
    die("Error: No has iniciado sesión.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    try {
        // --- RECOGER DATOS ---
        
        // Datos Tutor
        $nombre_tutor    = $_POST['nombre_tutor'] ?? '';
        $apellidos_tutor = $_POST['apellidos_tutor'] ?? ''; 
        $dni_tutor       = $_POST['dni_tutor'] ?? '';       
        $tel_tutor       = $_POST['telefono_tutor'] ?? '';
        $email_tutor     = $_POST['correo_tutor'] ?? '';

        // Datos Alumno
        $nombre_alum     = $_POST['nombre_alumno'] ?? '';
        $apellidos_alum  = $_POST['apellidos_alumno'] ?? ''; 
        $dni_alumno      = $_POST['dni_alumno'] ?? '';       
        $sexo            = $_POST['sexo'] ?? '';
        $tel_alumno      = !empty($_POST['telefono_alumno']) ? $_POST['telefono_alumno'] : null;
        $discapacidad    = $_POST['discapacidad'] ?? '';
        $enfermedades    = $_POST['enfermedades'] ?? '';
        
        // Info adicional
        $gimnasio        = $_POST['gimnasio'] ?? '';
        $info_extra      = $_POST['otro'] ?? '';
        $otro_final      = "Gimnasio: $gimnasio. " . $info_extra;

        $whatsapp        = isset($_POST['whatsapp']) ? 1 : 0;
        $fotos           = isset($_POST['fotos']) ? 1 : 0;

        // --- CLAVE DEL LOGIN ---
        $correo_cuenta   = $_SESSION['user_id']; 

        // --- TRATAMIENTO DE FECHA ---
        $fecha_nac_raw = $_POST['fecha_nacimiento'] ?? '';
        $fecha_nac = null;
        if (!empty($fecha_nac_raw)) {
            $dateObj = DateTime::createFromFormat('d/m/Y', $fecha_nac_raw);
            if (!$dateObj) {
                $dateObj = DateTime::createFromFormat('Y-m-d', $fecha_nac_raw);
            }
            if ($dateObj) {
                $fecha_nac = $dateObj->format('Y-m-d'); 
            }
        }

        // --- TRANSACCIÓN SQL ---
        $pdo->beginTransaction();

        // 1. INSERTAR TUTOR
        $sqlTutor = "INSERT INTO tutor (dni_nif, correo, nombre, apellidos, telefono) 
                     VALUES (?, ?, ?, ?, ?)
                     ON DUPLICATE KEY UPDATE 
                     correo = VALUES(correo), 
                     nombre = VALUES(nombre), 
                     apellidos = VALUES(apellidos), 
                     telefono = VALUES(telefono)";
        
        $stmtTutor = $pdo->prepare($sqlTutor);
        $stmtTutor->execute([
            $dni_tutor, 
            $email_tutor, 
            $nombre_tutor, 
            $apellidos_tutor, 
            $tel_tutor
        ]);

        // 2. INSERTAR ALUMNO (SOLUCIÓN DEFINITIVA)
        // Insertamos TANTO 'correo' COMO 'correo_cuenta' para satisfacer a la BD
        $sqlAlumno = "INSERT INTO alumno (
                        dni_nif, nombre, apellidos, sexo, fecha_nacimiento, 
                        telefono, discapacidad, enfermedades, otro, 
                        correo, correo_cuenta, tutor_dni_nif, fotos, whatsapp
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmtAlumno = $pdo->prepare($sqlAlumno);
        $stmtAlumno->execute([
            $dni_alumno,
            $nombre_alum,
            $apellidos_alum,
            $sexo,
            $fecha_nac,
            $tel_alumno,
            $discapacidad,
            $enfermedades,
            $otro_final,
            $email_tutor,   // Ponemos el email del tutor en el campo 'correo' (Contacto)
            $correo_cuenta, // Ponemos el email de sesión en 'correo_cuenta' (Login/FK)
            $dni_tutor,
            $fotos,
            $whatsapp
        ]);

        $pdo->commit();

        // Éxito
        header("Location: ../../cliente/paginas/turno.html?registro=exito");
        exit();

    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        die("Error SQL: " . $e->getMessage());
    }
}
?>