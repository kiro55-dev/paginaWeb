<?php
// api_simulada.php
header('Content-Type: application/json');

// Simulación de los datos
$datos = [
    [
        "DNI_NIF" => "2342344F",
        "Nombre" => "Iván",
        "Apellidos" => "Montes",
        "Imagen" => "../imagenes/fotoAlumnos/ivan.png",
        "Turno" => [
            [
                "id" => 1,
                "Hora_comienzo" => "18:00:00",
                "Hora_fin" => "19:00:00",
                "Edad_min" => 8,
                "Edad_max" => 9,
                "Nombre" => "Taekwondo"
            ]
        ]
    ],
    [
        "DNI_NIF" => "11223344H",
        "Nombre" => "Juan",
        "Apellidos" => "López Pérez",
        "Imagen" => null,
        "Turno" => [
            [
                "id" => 1,
                "Hora_comienzo" => "18:00:00",
                "Hora_fin" => "19:00:00",
                "Edad_min" => 8,
                "Edad_max" => 9,
                "Nombre" => "Taekwondo"
            ],
            [
                "id" => 2,
                "Hora_comienzo" => "19:00:00",
                "Hora_fin" => "20:00:00",
                "Edad_min" => 10,
                "Edad_max" => 12,
                "Nombre" => "Kickboxing"
            ]
        ]
    ]
];


if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $datos = array_filter($datos, fn($a) => $a['id'] === $id);
    echo json_encode(['datos' => array_values($datos)]);
} else {
    echo json_encode(['datos' => $datos]);
}
