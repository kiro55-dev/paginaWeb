<?php
header('Content-Type: application/json');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


// 1. Leemos el cuerpo de la petición
$jsonInput = file_get_contents('php://input');
$data = json_decode($jsonInput, true);

// 2. Buscamos el parámetro 'route'
$ruta = $data['route'] ?? $_GET['route'] ?? null;

/**
 * Función para cargar controladores usando la ruta absoluta del servidor.
 */
function cargarControlador($nombreArchivo) {
    // __DIR__ es la carpeta donde está json.php (cliente/paginas/)
    // Subimos dos niveles (../..) para llegar a la raíz y luego entrar en api/API/
    $rutaBase = realpath(__DIR__ . '/../../../api/API/controllers/') . '/';
    $archivo = $rutaBase . $nombreArchivo;

    if (file_exists($archivo)) {
        require_once $archivo;
    } else {
        http_response_code(500);
        echo json_encode([
            "error" => "No se encuentra el controlador",
            "ruta_buscada" => $archivo // Esto te dirá dónde está intentando buscar
        ]);
        exit;
    }
}

    // Rutas
    switch($ruta){
        case '/api/login':
        cargarControlador('auth/LoginController.php');
        break;

    case '/api/register':
        cargarControlador('auth/RegisterController.php');
        break;

    case '/api/configuracion-cuenta':
        cargarControlador('cuenta/CuentaConfiguracionController.php');
        break;

    case '/api/cambiar-correo':
        cargarControlador('cuenta/CambiarCorreoController.php');
        break;

    case '/api/cambiar-contrasena':
        cargarControlador('cuenta/CambiarContrasenaController.php');
        break;

    case '/api/google-calendar-sync':
        cargarControlador('cuenta/GoogleCalendarSyncController.php');
        break;

    case '/api/privacidad-fotos':
        cargarControlador('cuenta/PrivacidadFotosController.php');
        break;

    case '/api/notificaciones':
        cargarControlador('cuenta/NotificacionesController.php');
        break;

    case '/api/darse-baja':
        cargarControlador('cuenta/DarseBajaController.php');
        break;

    case '/api/visualizar-cuenta':
        cargarControlador('cuenta/VisualizarCuentaController.php');
        break;


    /* =========================
    ALUMNOS / PERFILES
    ========================= */
    case '/api/formulario':
        cargarControlador('alumnos/FormularioController.php');
        break;

    case '/api/verificar-telefono':
        cargarControlador('alumnos/VerifyPhoneController.php');
        break;

    case '/api/perfiles':
        cargarControlador('alumnos/PerfilController.php');
        break;

    case '/api/eliminar-perfil':
        cargarControlador('alumnos/EliminarPerfilController.php');
        break;

    case '/api/visualizar-alumno':
        require_once '../api/VisualizarAlumnoController.php';
        break;

    case '/api/logros-alumno':
        cargarControlador('alumnos/LogrosAlumnoController.php');
        break;


    /* =========================
    PROFESORES
    ========================= */
    case '/api/profesor-turnos':
        cargarControlador('profesores/TurnosProfesorListaController.php');
        break;

    case '/api/examenes-activos-turno':
        cargarControlador('profesores/ExamenesActivosTurnoController.php');
        break;

    case '/api/alumno-eliminar-turno':
        cargarControlador('profesores/EliminarAlumnoTurnoController.php');
        break;

    case '/api/profesores/turno-detalle':
        cargarControlador('TurnosHorarioController.php');
        break;

    case '/api/profesores/visualizar-profesor':
        cargarControlador('VisualizarProfesorController.php');
        break;

    case '/api/profesores/alumno-eliminar-evento':
        cargarControlador('turnos/ExamenAlumnoController.php');
        break;

    case '/api/profesores/alumno-anadir-evento':
        cargarControlador('turnos/InscribirAlumnosEventoController.php');
        break;

    case '/api/profesores/alumno-anadir-turno':
        cargarControlador('turnos/InscribirAlumnosTurnoController.php');
        break;

    case '/api/profesores/profesor-lista-evento':
        cargarControlador('turnos/ListaProfesoresEventoController.php');
        break;


    /* =========================
    TURNOS
    ========================= */
    case '/api/horarios-turno':
        cargarControlador('turnos/ElegirHorarioController.php');
        break;

    case '/api/turnos-alumno':
        cargarControlador('turnos/TurnosAlumnoController.php');
        break;

    case '/api/turnos-cuenta':
        cargarControlador('turnos/TurnosCuentaPagoController.php');
        break;

    case '/api/dar-baja-turno':
        cargarControlador('turnos/DarBajaTurnoController.php');
        break;

    case '/api/turnos-a-pagar':
        cargarControlador('turnos/PagoPendienteController.php');
        break;

    case '/api/profesores-turnos-alumno':
        cargarControlador('turnos/ProfesoresTurnoAlumnoController.php');
        break;

    case '/api/examenes-alumno-turno':
        cargarControlador('turnos/ExamenAlumnoController.php');
        break;


    /* =========================
    EVENTOS
    ========================= */
    case '/api/eventos-proximos':
        cargarControlador('eventos/EventosController.php');
        break;

    case '/api/eventos-gimnasio':
        cargarControlador('eventos/EventosGimnasioController.php');
        break;

    case '/api/inscribir-evento':
        cargarControlador('eventos/InscribirEventoController.php');
        break;


    /* =========================
    PAGOS / FACTURACIÓN
    ========================= */
    case '/api/formulario-facturacion':
        cargarControlador('pagos/FormularioFacturacionController.php');
        break;

    case '/api/paises':
        cargarControlador('pagos/PaisesController.php');
        break;

    case '/api/confirmar-pago':
        cargarControlador('pagos/ConfirmarPagoController.php');
        break;

    case '/api/pagar':
        cargarControlador('pagos/PagarController.php');
        break;


    /* =========================
    RANKING
    ========================= */
    case '/api/ranking-filtros':
        cargarControlador('ranking/RankingController.php');
        break;


    /* =========================
    FILTROS
    ========================= */
    case '/api/filtros-sede':
        cargarControlador('filtros/SedesController.php');
        break;

    case '/api/filtros-turno':
        cargarControlador('filtros/TurnosController.php');
        break;

    case '/api/filtros-rango':
        cargarControlador('filtros/RangosController.php');
        break;

    case '/api/lista-alumnos':
        cargarControlador('filtros/ListaAlumnosController.php');
        break;


    /* =========================
    GENERAL
    ========================= */
    case '/api/temarios':
        cargarControlador('TemariosController.php');
        break;


    case 'datosFacturacion':
        require_once '../api/datosFacturacion.php';
        break;

    case '/api/pagar1':
        require_once '../api/pagar.php';
        break;
    
    case 'datosPagar':
        require_once '../api/datosPagar.php';
        break;

    case 'turnosPagar':
        require_once '../api/turnosPagar.php';
        break;

    case 'turnos':
        require_once '../api/turnos.php';
        break;

    case 'registrarTurno':
        require_once '../api/registrarTurno.php';
        break;

    case 'ingresarAlumno':
        require_once '../api/ingresarAlumno.php';
        break;

    case 'eliminarCuenta':
        require_once '../api/eliminar_cuenta.php';
        break;
        
    default:
        http_response_code(404);
        echo json_encode(["error" => "Endpoint no encontrado"]);
        break;
}
?>