<!-- ACTUALIZAR -->
<?php
// actualizar_configuracion.php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    die(json_encode(['status' => 'error', 'msg' => 'Sesión no iniciada']));
}

$id_usuario = $_SESSION['id_usuario'];

// Recibimos los datos (Funciona tanto para FormData como JSON raw)
$accion = $_POST['accion'] ?? ''; 
$valor  = $_POST['valor'] ?? '';

// Array de respuesta por defecto
$response = ['status' => 'error', 'msg' => 'Acción no válida'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    switch ($accion) {
        
        // 1. Switch de Google Calendar
        case 'sincronizar_calendar':
            // Convertimos el valor a 1 o 0 (booleano para SQL)
            // Si viene "true" o "on" desde JS, será 1, sino 0
            $valor_db = ($valor === 'true' || $valor === '1') ? 1 : 0;
            
            $stmt = $conexion->prepare("UPDATE configuraciones SET google_calendar = ? WHERE id_usuario = ?");
            $stmt->bind_param("ii", $valor_db, $id_usuario);
            
            if ($stmt->execute()) {
                $response = ['status' => 'success', 'msg' => 'Sincronización actualizada'];
            }
            break;

        // 2. Select de Privacidad
        case 'privacidad':
            // Aseguramos que sea un valor esperado (ej: 'publico', 'privado', 'amigos')
            $opciones_validas = ['publico', 'privado', 'solo_amigos'];
            
            if (in_array($valor, $opciones_validas)) {
                $stmt = $conexion->prepare("UPDATE configuraciones SET privacidad = ? WHERE id_usuario = ?");
                $stmt->bind_param("si", $valor, $id_usuario); // "s" porque es string
                
                if ($stmt->execute()) {
                    $response = ['status' => 'success', 'msg' => 'Privacidad actualizada'];
                }
            }
            break;

        // 3. Select de Notificaciones
        case 'notificaciones':
            // Validamos que sea un valor numérico o un string esperado
            $stmt = $conexion->prepare("UPDATE configuraciones SET notificaciones = ? WHERE id_usuario = ?");
            $stmt->bind_param("s", $valor, $id_usuario);
            
            if ($stmt->execute()) {
                $response = ['status' => 'success', 'msg' => 'Preferencias de notificación guardadas'];
            }
            break;
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?>


<!-- SEGUIRIDAD -->
<?php
// seguridad_usuario.php
session_start();
require_once 'conexion.php'; // Tu archivo de conexión a la BD

// 1. Verificar seguridad
if (!isset($_SESSION['id_usuario'])) {
    die(json_encode(['exito' => false, 'mensaje' => 'No hay sesión activa']));
}

$id_usuario = $_SESSION['id_usuario'];
$respuesta = ['exito' => false, 'mensaje' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $accion = $_POST['accion'] ?? ''; // 'cambiar_correo' o 'cambiar_pass'

    // --- CASO 1: CAMBIAR CORREO ---
    if ($accion === 'cambiar_correo') {
        $nuevo_correo = filter_var($_POST['nuevo_correo'], FILTER_SANITIZE_EMAIL);

        if (!filter_var($nuevo_correo, FILTER_VALIDATE_EMAIL)) {
            $respuesta['mensaje'] = 'El formato del correo no es válido';
        } else {
            // Verificar que el correo no esté usado por otro usuario
            $check = $conexion->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
            $check->bind_param("si", $nuevo_correo, $id_usuario);
            $check->execute();
            $check->store_result();

            if ($check->num_rows > 0) {
                $respuesta['mensaje'] = 'Este correo ya está registrado por otro usuario';
            } else {
                // Actualizar
                $stmt = $conexion->prepare("UPDATE usuarios SET email = ? WHERE id = ?");
                $stmt->bind_param("si", $nuevo_correo, $id_usuario);
                
                if ($stmt->execute()) {
                    $respuesta['exito'] = true;
                    $respuesta['mensaje'] = 'Correo actualizado correctamente';
                } else {
                    $respuesta['mensaje'] = 'Error al actualizar en BD';
                }
            }
        }
    }

    // --- CASO 2: CAMBIAR CONTRASEÑA ---
    elseif ($accion === 'cambiar_pass') {
        $pass_actual = $_POST['pass_actual'];
        $pass_nueva  = $_POST['pass_nueva'];

        // Primero verificamos que la contraseña actual sea correcta
        $stmt = $conexion->prepare("SELECT password FROM usuarios WHERE id = ?");
        $stmt->bind_param("i", $id_usuario);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $usuario = $resultado->fetch_assoc();

        if ($usuario && password_verify($pass_actual, $usuario['password'])) {
            // La actual es correcta, procedemos a cambiarla
            $hash_nueva = password_hash($pass_nueva, PASSWORD_DEFAULT);
            
            $update = $conexion->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
            $update->bind_param("si", $hash_nueva, $id_usuario);
            
            if ($update->execute()) {
                $respuesta['exito'] = true;
                $respuesta['mensaje'] = 'Contraseña cambiada con éxito';
            }
        } else {
            $respuesta['mensaje'] = 'La contraseña actual es incorrecta';
        }
    }
}

// Devolvemos respuesta en formato JSON para que JS la lea
header('Content-Type: application/json');
echo json_encode($respuesta);
?>
