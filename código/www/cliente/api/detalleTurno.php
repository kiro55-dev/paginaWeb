<?php
// api_simulada.php
header('Content-Type: application/json');

// Simulación de los datos
$turno = [
    //Esta parte corresponde con la tabla del horario
    "Turno" => [
        "id_Turno" => 1,
        "Horario" => [
            // 1 2 3 4 5 representan lunes martes miercoles jueves y viernes
            "Dia_1_semana_id" => 1,
            "Dia_2_semana_id" => 3,
            "Dia_3_semana_id" => 5,
            "Hora_comienzo" => "18:00:00",
            "Hora_fin" => "19:00:00",
        ],
        //Este con el recuadro de Fecha de exámenes (si no hay nada poner en el js "Sin examenes");
        //Quiero que se monte de la siguiente manera: "Prueba de nivel: $(Fecha), gimnasio $(Nombre)"
        "Fecha" => "15/12/2025",
        "Nombre" => "Roquetas de Mar",
    ],

    //Parte correspondiente con eventos de Taekwondo
    //Quiero que si queda menos de una semana esté activos y si es en más de una semana en Próximos
    "Eventos" => [
        [
            "id_Evento" => 1,
            "Descripción" => "Campeaonato en Roquetas",
            "Fecha" => "15/12/2025"
        ],
        [
            "id_Evento" => 2,
            "Descripción" => "Curso de Taekwondo",
            "Fecha" => "15/12/2025"
        ],
        [
            "id_Evento" => 3,
            "Descripción" => "Campeaonato en Roquetas",
            "Fecha" => "15/12/2026"
        ]
    ],
    "Profesores" => [
        [
            "id_profesor" => 1,
            "Nombre" => "Pedro Javier",
            "Correo" => "pedroJavier@gmail.com"
        ],
        [
            "id_profesor" => 2,
            "Nombre" => "Ledesma",
            "Correo" => "ledesma@gmail.com"
        ]
    ],
    "Logro" => [
        "Descripcion" => "¡Medalla de oro obtenida!"
    ]
];



    echo json_encode(['datos' => $turno]);

