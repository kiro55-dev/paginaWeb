<?php
header('Content-Type: application/json');

$eventos = [
    [
        "id" => 1, 
        "Titulo" => "Curso de arbitraje",
        "Fecha" => "2025-03-15"
    ],
    [
        "id" => 2, 
        "Titulo" => "Campeonato Taekwondo",
        "Fecha" => "2025-06-01"
    ],
    [
        "id" => 3, 
        "Titulo" => "Examen de cinturon",
        "Fecha" => "2025-10-20"
    ]
];

echo json_encode([
    "datos" => $eventos
]);