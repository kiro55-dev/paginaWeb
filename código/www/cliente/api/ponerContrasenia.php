<?php
// fix_password.php

// 1. Asegúrate de que esta ruta apunta correctamente a tu configuración
require_once __DIR__ . "/database.php";

// ==========================================
// CONFIGURACIÓN: DATOS QUE QUIERES PONER
// ==========================================
$correoUsuario = "josemanuel2002.jmhm@gmail.com";
$contrasenaNueva = "pass1234";
// ==========================================

echo "<h2>Herramienta de actualización de contraseña</h2>";

try {
    // Conexión
    $db = new Database();
    $conn = $db->connect();

    // Generar el hash seguro
    $hashSeguro = password_hash($contrasenaNueva, PASSWORD_DEFAULT);

    echo "Intentando actualizar el usuario: <b>" . $correoUsuario . "</b><br>";
    echo "Contraseña plana: <b>" . $contrasenaNueva . "</b><br>";
    echo "Hash generado: <b>" . $hashSeguro . "</b><br><br>";

    // Preparar la actualización
    $stmt = $conn->prepare("UPDATE cuenta SET contrasena = ? WHERE correo = ?");
    
    if (!$stmt) {
        throw new Exception("Error preparando la consulta: " . $conn->error);
    }

    $stmt->bind_param("ss", $hashSeguro, $correoUsuario);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "<h3 style='color:green'>¡ÉXITO! La contraseña ha sido actualizada en la base de datos.</h3>";
        echo "Ahora ya puedes borrar este archivo e intentar loguearte.";
    } else {
        echo "<h3 style='color:orange'>ATENCIÓN: No se hicieron cambios.</h3>";
        echo "Posibles causas:<br>";
        echo "1. El correo <b>$correoUsuario</b> no existe en la tabla 'cuenta'.<br>";
        echo "2. La contraseña ya era exactamente esa (el hash coincidía).<br>";
    }

} catch (Exception $e) {
    echo "<h3 style='color:red'>ERROR:</h3> " . $e->getMessage();
}
?>