<?php
// api_basedatos.php
header('Content-Type: application/json; charset=utf-8');

/* 
 * SIMULACIÓN DE DATOS BASADA EN EL ESQUEMA 'MYDB'
 * He intentado mantener la estructura de tus tablas y relaciones (FK).
 */

$datos = [
    [
        // TABLA: Alumno
        // PK: DNI/NIF
        "DNI/NIF" => "2342344F", 
        "Nombre" => "Iván",
        "Apellidos" => "Montes Apellido2",
        "Sexo" => "M", // En tu DB es VARCHAR(1)
        "Fecha_nacimiento" => "2006-08-02", // DATE
        "Telefono" => 600123456, // INT
        "Correo" => "mariagarcia@gmail.com", // Columna 'Correo' en tabla Alumno
        
        // Relación: Alumno.Correo_Cuenta -> Cuenta.Correo (FK)
        // La imagen no está en la tabla Alumno, asumimos que viene de una ruta externa o lógica de negocio
        "Imagen" => "../imagenes/fotoAlumnos/ivan.png", 

        // TABLA: Tutor
        // Relación: Alumno.`Tutor_DNI/NIF` -> Tutor.`DNI/NIF`
        "Tutor" => [
            "DNI/NIF" => "87654321Z",
            "Nombre" => "José",
            "Apellidos" => "García",
            "Telefono" => 699887766,
            "Correo" => "padre@gmail.com"
        ],

        // TABLA: Alumno (Columnas de salud)
        "Salud" => [
            "Discapacidad" => null,
            "Enfermedades" => "Ninguna",
            "Otro" => "Alergia a los frutos secos"
        ],

        // TABLA: Sede (A través de Alumnos_Turno -> Turno -> Sede)
        // Muestra los gimnasios donde asiste
        "Sedes" => [
            [
                "id_Sede" => 1,
                "Nombre" => "Roquetas"
            ],
            [
                "id_Sede" => 2,
                "Nombre" => "Vícar"
            ]
        ],

        // TABLA: Turno + Horario + Arte_Marcial
        // Relación: Alumnos_Turno -> Turno -> Horario
        "Turnos" => [
            [
                "id_Turno" => 101,
                // Relación: Turno.Tipo_Arte_Marcial_id -> Arte_Marcial
                "Arte_Marcial" => "Taekwondo", 
                // Relación: Turno.Horario_id -> Horario
                "Horario" => [
                    "Edad_min" => 8,
                    "Edad_max" => 9,
                    "Hora_comienzo" => "18:00:00", // DATE/TIME en tu DB
                    "Hora_fin" => "19:00:00"
                ]
            ],
            [
                "id_Turno" => 102,
                "Arte_Marcial" => "Taekwondo",
                "Horario" => [
                    "Edad_min" => 8,
                    "Edad_max" => 9,
                    "Hora_comienzo" => "20:00:00",
                    "Hora_fin" => "21:00:00"
                ]
            ]
        ],

        // TABLA: Alumnos_Inscritos -> Evento
        "Eventos_Inscritos" => [
            [
                "id_Evento" => 501,
                "Titulo" => "Competición de Taekwondo Roquetas",
                "Fecha" => "2026-06-02"
            ]
        ],

        // TABLA: Cinturon + Histórico_Alumnos_Examen
        // Relación: Alumno.Cinturon (FK) -> Cinturon
        "Cinturon_Actual" => [
            "id_Cinturon" => 5,
            "Color" => 1, // En tu DB es INT. Asumimos 1 = Negro para el ejemplo
            "Nombre_Color" => "Negro", // Campo calculado (no está en DB, pero necesario para frontend)
            "Fecha_obtencion" => "2025-09-04" // Vendría de 'Histórico_Alumnos_Examen' order by DESC
        ],

        // TABLA: Logro_Alumno -> Tipo_Logro
        "Logros" => [
            [
                "id_Tipo_Logro" => 1,
                "Descripcion" => "Curso de arbitraje - Rango B",
                "Fecha_obtencion" => "2025-09-04"
            ],
            [
                "id_Tipo_Logro" => 2,
                "Descripcion" => "Oro del torneo Roquetas 2023",
                "Fecha_obtencion" => "2025-09-04"
            ]
        ]
    ],
    
    // SEGUNDO USUARIO (Ejemplo rápido)
    [
        "DNI/NIF" => "11223344H",
        "Nombre" => "Juan",
        "Apellidos" => "López Pérez",
        "Sexo" => "H",
        "Fecha_nacimiento" => "2008-01-15",
        "Telefono" => 612345678,
        "Correo" => "pedro@hotmail.com",
        "Imagen" => null,

        "Tutor" => [
            "DNI/NIF" => "99887766X",
            "Nombre" => "Ana",
            "Apellidos" => "Ramírez",
            "Telefono" => 611223344,
            "Correo" => "madre@hotmail.com"
        ],
        "Salud" => [
            "Discapacidad" => null,
            "Enfermedades" => null,
            "Otro" => null
        ],
        "Sedes" => [
            ["id_Sede" => 3, "Nombre" => "Almería Centro"]
        ],
        "Turnos" => [
            [
                "id_Turno" => 103,
                "Arte_Marcial" => "Kickboxing",
                "Horario" => [
                    "Edad_min" => 10,
                    "Edad_max" => 12,
                    "Hora_comienzo" => "17:00:00",
                    "Hora_fin" => "18:30:00"
                ]
            ]
        ],
        "Eventos_Inscritos" => [],
        "Cinturon_Actual" => [
            "id_Cinturon" => 3,
            "Color" => 2, // Asumimos 2 = Azul
            "Nombre_Color" => "Azul",
            "Fecha_obtencion" => "2024-05-10"
        ],
        "Logros" => []
    ]
];

// Lógica de filtrado por DNI (Primary Key de Alumno)
// Nota: En la URL usarías ?dni=2342344F en lugar de id
if (isset($_GET['dni'])) {
    $dni = $_GET['dni'];
    $resultado = array_filter($datos, fn($a) => $a['DNI/NIF'] === $dni);
    echo json_encode(['datos' => array_values($resultado)]);
} else {
    echo json_encode(['datos' => $datos]);
}
?>