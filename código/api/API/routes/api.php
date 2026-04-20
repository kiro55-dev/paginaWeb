<?php
header('Content-Type: application/json');

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Rutas
switch ($uri) {

    /* =========================
       AUTH / CUENTA
    ========================= */
    case '/api/login':
        require_once __DIR__ . '/controllers/auth/LoginController.php';
        break;

    case '/api/register':
        require_once __DIR__ . '/controllers/auth/RegisterController.php';
        break;

    case '/api/configuracion-cuenta':
        require_once __DIR__ . '/controllers/cuenta/CuentaConfiguracionController.php';
        break;

    case '/api/cambiar-correo':
        require_once __DIR__ . '/controllers/cuenta/CambiarCorreoController.php';
        break;

    case '/api/cambiar-contrasena':
        require_once __DIR__ . '/controllers/cuenta/CambiarContrasenaController.php';
        break;

    case '/api/google-calendar-sync':
        require_once __DIR__ . '/controllers/cuenta/GoogleCalendarSyncController.php';
        break;

    case '/api/privacidad-fotos':
        require_once __DIR__ . '/controllers/cuenta/PrivacidadFotosController.php';
        break;

    case '/api/notificaciones':
        require_once __DIR__ . '/controllers/cuenta/NotificacionesController.php';
        break;

    case '/api/darse-baja':
        require_once __DIR__ . '/controllers/cuenta/DarseBajaController.php';
        break;
        
    case '/api/visualizar-cuenta':
        require_once __DIR__ . '/controllers/cuenta/VisualizarCuentaController.php';
        break;


    /* =========================
       ALUMNOS / PERFILES
    ========================= */
    case '/api/formulario':
        require_once __DIR__ . '/controllers/alumnos/FormularioController.php';
        break;

    case '/api/verificar-telefono':
        require_once __DIR__ . '/controllers/alumnos/VerifyPhoneController.php';
        break;

    case '/api/perfiles':
        require_once __DIR__ . '/controllers/alumnos/PerfilController.php';
        break;

    case '/api/eliminar-perfil':
        require_once __DIR__ . '/controllers/alumnos/EliminarPerfilController.php';
        break;

    case '/api/visualizar-alumno':
        require_once __DIR__ . '/controllers/alumnos/VisualizarAlumnoController.php';
        break;

    case '/api/logros-alumno':
        require_once __DIR__ . '/controllers/alumnos/LogrosAlumnoController.php';
        break;

    /* =========================
       PROFESORES
    ========================= */
    case '/api/profesor-turnos':
        require_once __DIR__.'/controllers/profesores/TurnosProfesorListaController.php';
        break;

    case '/api/examenes-activos-turno':
        require_once __DIR__.'/controllers/profesores/ExamenesActivosTurnoController.php';
        break;

    case '/api/alumno-eliminar-turno':
        require_once __DIR__ . '/controllers/profesores/EliminarAlumnoTurnoController.php';
        break;
    
    case '/api/profesores/turno-detalle':
        require_once __DIR__.'/controllers/TurnosHorarioController.php';
        break;

    case '/api/profesores/visualizar-profesor':
        require_once __DIR__.'/controllers/VisualizarProfesorController.php';
        break;
      
    case '/api/profesores/alumno-eliminar-evento':
        require_once __DIR__ . '/controllers/turnos/ExamenAlumnoController.php';
        break;
  
    case '/api/profesores/alumno-anadir-evento':
        require_once __DIR__ . '/controllers/turnos/InscribirAlumnosEventoController.php';
        break;
    
    case '/api/profesores/alumno-anadir-turno':
        require_once __DIR__ . '/controllers/turnos/InscribirAlumnosTurnoController.php';
        break;
    
    case '/api/profesores/profesor-lista-evento':
        require_once __DIR__ . '/controllers/turnos/ListaProfesoresEventoController.php';    
 
    /* =========================
       TURNOS
    ========================= */
    case '/api/horarios-turno':
        require_once __DIR__ . '/controllers/turnos/ElegirHorarioController.php';
        break;

    case '/api/turnos-alumno':
        require_once __DIR__ . '/controllers/turnos/TurnosAlumnoController.php';
        break;

    case '/api/turnos-cuenta':
        require_once __DIR__ . '/controllers/turnos/TurnosCuentaPagoController.php';
        break;

    case '/api/dar-baja-turno':
        require_once __DIR__ . '/controllers/turnos/DarBajaTurnoController.php';
        break;

    case '/api/turnos-a-pagar':
        require_once __DIR__ . '/controllers/turnos/PagoPendienteController.php';
        break;

    case '/api/profesores-turnos-alumno':
        require_once __DIR__ . '/controllers/turnos/ProfesoresTurnoAlumnoController.php';
        break;

    case '/api/examenes-alumno-turno':
        require_once __DIR__ . '/controllers/turnos/ExamenAlumnoController.php';
        break;


    /* =========================
       EVENTOS
    ========================= */
    case '/api/eventos-proximos':
        require_once __DIR__ . '/controllers/eventos/EventosController.php';
        break;

    case '/api/eventos-gimnasio':
        require_once __DIR__ . '/controllers/eventos/EventosGimnasioController.php';
        break;

    case '/api/inscribir-evento':
        require_once __DIR__ . '/controllers/eventos/InscribirEventoController.php';
        break;


    /* =========================
       PAGOS / FACTURACIÓN
    ========================= */
    case '/api/formulario-facturacion':
        require_once __DIR__ . '/controllers/pagos/FormularioFacturacionController.php';
        break;
    case '/api/paises':
        require_once __DIR__ . '/controllers/pagos/PaisesController.php';
        break;
    case '/api/confirmar-pago':
        require_once __DIR__ . '/controllers/pagos/ConfirmarPagoController.php';
        break;
    case '/api/pagar':
        require_once __DIR__ . '/controllers/pagos/PagarController.php';
        break;


    /* =========================
       RANKING
    ========================= */
    case '/api/ranking-filtros':
        require_once __DIR__ . '/controllers/ranking/RankingController.php';
        break;

    /* =========================
        FILTROS
    ========================= */    
    case '/api/filtros-sede':
        require_once __DIR__ . '/controllers/filtros/SedesController.php';
        break;   

    case '/api/filtros-turno':
        require_once __DIR__ . '/controllers/filtros/TurnosController.php';
        break;         
    
    case '/api/filtros-rango':
        require_once __DIR__ . '/controllers/filtros/RangosController.php';
        break;   
    
    case '/api/lista-alumnos':
        require_once __DIR__ . '/controllers/filtros/ListaAlumnosController.php';
        break;    
    
  /* =========================
       GENERAL
    ========================= */    
    case '/api/temarios':
        require_once __DIR__ . '/controllers/TemariosController.php';
        break;


    /* =========================
       DEFAULT
    ========================= */
    default:
        http_response_code(404);
        echo json_encode(["error" => "Endpoint no encontrado"]);
        break;
}
